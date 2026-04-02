<?php
/**
 * Ekwa Media Importer — bulk import images/videos from ZIP into WP media library.
 *
 * @package ekwa-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ekwa_Media_Importer {

	/** @var string Absolute path to the manifest JSON file. */
	private $manifest_path;

	/** Allowed MIME types for import. */
	private const ALLOWED_TYPES = array(
		'image/jpeg',
		'image/png',
		'image/webp',
		'image/gif',
		'image/svg+xml',
		'video/mp4',
		'video/webm',
	);

	public function __construct() {
		$upload_dir          = wp_upload_dir();
		$this->manifest_path = $upload_dir['basedir'] . '/ekwa-media-manifest.json';
	}

	/**
	 * Import all media from a directory (e.g., instructions/images/).
	 *
	 * Scans the directory recursively. Top-level subfolders become the
	 * "folder" category in the manifest (hero/, services/, team/, etc.).
	 * Files are copied into the WP media library; originals are NOT deleted.
	 *
	 * @param string $dir_path    Absolute path to the directory to scan.
	 * @param string $batch_label Human-readable batch label.
	 * @return array { imported: int, skipped: int, errors: string[] }
	 */
	public function import_from_directory( $dir_path, $batch_label = '' ) {
		$result = array( 'imported' => 0, 'skipped' => 0, 'errors' => array() );

		$dir_path = rtrim( str_replace( '\\', '/', $dir_path ), '/' );

		if ( ! is_dir( $dir_path ) ) {
			$result['errors'][] = 'Directory does not exist: ' . $dir_path;
			return $result;
		}

		// Require media functions.
		if ( ! function_exists( 'media_handle_sideload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
		}

		$hashes = get_option( 'ekwa_imported_hashes', array() );
		$files  = $this->scan_directory( $dir_path );

		foreach ( $files as $file_path ) {
			$mime = wp_check_filetype( $file_path );
			if ( empty( $mime['type'] ) || ! in_array( $mime['type'], self::ALLOWED_TYPES, true ) ) {
				continue; // Skip non-media files (CSS, JS, HTML, etc.).
			}

			// Duplicate check via SHA-256.
			$hash = hash_file( 'sha256', $file_path );
			if ( isset( $hashes[ $hash ] ) ) {
				$result['skipped']++;
				continue;
			}

			// Determine folder from path relative to the scanned directory.
			$relative = str_replace( $dir_path . '/', '', str_replace( '\\', '/', $file_path ) );
			$parts    = explode( '/', $relative );
			$folder   = ( count( $parts ) > 1 ) ? sanitize_title( $parts[0] ) : '';

			$attachment_id = $this->import_single_file( $file_path, $folder, $batch_label, $hash );

			if ( is_wp_error( $attachment_id ) ) {
				$result['errors'][] = basename( $file_path ) . ': ' . $attachment_id->get_error_message();
			} else {
				$hashes[ $hash ] = $attachment_id;
				$result['imported']++;
			}
		}

		update_option( 'ekwa_imported_hashes', $hashes );

		// Regenerate manifest.
		$this->generate_manifest();

		return $result;
	}

	/**
	 * Import all media from a ZIP file.
	 *
	 * @param string $zip_path    Absolute path to the ZIP file.
	 * @param string $batch_label Human-readable batch label.
	 * @return array { imported: int, skipped: int, errors: string[] }
	 */
	public function import_zip( $zip_path, $batch_label = '' ) {
		$result = array( 'imported' => 0, 'skipped' => 0, 'errors' => array() );

		if ( ! class_exists( 'ZipArchive' ) ) {
			$result['errors'][] = 'ZipArchive PHP extension is not available. Use "Scan Folders" instead.';
			return $result;
		}

		$zip = new ZipArchive();
		if ( true !== $zip->open( $zip_path ) ) {
			$result['errors'][] = 'Could not open ZIP file.';
			return $result;
		}

		$upload_dir = wp_upload_dir();
		$tmp_dir    = $upload_dir['basedir'] . '/ekwa-tmp-' . uniqid();
		wp_mkdir_p( $tmp_dir );
		$zip->extractTo( $tmp_dir );
		$zip->close();

		$result = $this->import_from_directory( $tmp_dir, $batch_label );

		// Clean up temp directory.
		$this->remove_directory( $tmp_dir );

		return $result;
	}

	/**
	 * Import a single file into the media library.
	 *
	 * @param string $file_path   Absolute path to the file.
	 * @param string $folder      Folder category from ZIP structure.
	 * @param string $batch_label Batch label.
	 * @param string $hash        SHA-256 hash.
	 * @return int|WP_Error Attachment ID or error.
	 */
	private function import_single_file( $file_path, $folder, $batch_label, $hash ) {
		$file_array = array(
			'name'     => basename( $file_path ),
			'tmp_name' => $file_path,
		);

		// media_handle_sideload moves the file, so we need to copy it first
		// since we still need the original for cleanup.
		$tmp_copy = $file_path . '.tmp';
		copy( $file_path, $tmp_copy );
		$file_array['tmp_name'] = $tmp_copy;

		$attachment_id = media_handle_sideload( $file_array, 0 );

		if ( is_wp_error( $attachment_id ) ) {
			@unlink( $tmp_copy );
			return $attachment_id;
		}

		// Store metadata.
		update_post_meta( $attachment_id, '_ekwa_media_folder', $folder );
		update_post_meta( $attachment_id, '_ekwa_batch_label', sanitize_text_field( $batch_label ) );
		update_post_meta( $attachment_id, '_ekwa_import_hash', $hash );

		// Auto-generate alt text from filename.
		$alt = $this->filename_to_alt( basename( $file_path ) );
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );

		return $attachment_id;
	}

	/**
	 * Generate the media manifest JSON file.
	 *
	 * @param bool $include_all If true, include ALL media library images/videos,
	 *                          not just ZIP-imported ones.
	 * @return string Path to the manifest file.
	 */
	public function generate_manifest( $include_all = false ) {
		$args = array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => -1,
		);

		if ( ! $include_all ) {
			// Only ZIP-imported media.
			$args['meta_key']     = '_ekwa_import_hash';
			$args['meta_compare'] = 'EXISTS';
		} else {
			// All images and videos in the media library.
			$args['post_mime_type'] = array(
				'image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml',
				'video/mp4', 'video/webm',
			);
		}

		$attachments = get_posts( $args );
		$media       = array();
		$batches     = array();
		$folders     = array();

		foreach ( $attachments as $att ) {
			$id       = $att->ID;
			$meta     = wp_get_attachment_metadata( $id );
			$folder   = get_post_meta( $id, '_ekwa_media_folder', true );
			$batch    = get_post_meta( $id, '_ekwa_batch_label', true );
			$url      = wp_get_attachment_url( $id );
			$alt      = get_post_meta( $id, '_wp_attachment_image_alt', true );
			$filetype = wp_check_filetype( get_attached_file( $id ) );

			$width  = isset( $meta['width'] )  ? (int) $meta['width']  : null;
			$height = isset( $meta['height'] ) ? (int) $meta['height'] : null;

			// Collect sizes for images.
			$sizes = array();
			if ( ! empty( $meta['sizes'] ) ) {
				$upload_dir = wp_upload_dir();
				$base_url   = trailingslashit( $upload_dir['baseurl'] );
				$subdir     = isset( $meta['file'] ) ? trailingslashit( dirname( $meta['file'] ) ) : '';

				foreach ( $meta['sizes'] as $size_name => $size_data ) {
					$sizes[ $size_name ] = array(
						'url'    => $base_url . $subdir . $size_data['file'],
						'width'  => (int) $size_data['width'],
						'height' => (int) $size_data['height'],
					);
				}
			}
			$sizes['full'] = array( 'url' => $url, 'width' => $width, 'height' => $height );

			if ( $folder && ! in_array( $folder, $folders, true ) ) {
				$folders[] = $folder;
			}
			if ( $batch && ! in_array( $batch, $batches, true ) ) {
				$batches[] = $batch;
			}

			$media[] = array(
				'id'        => $id,
				'url'       => $url,
				'filename'  => basename( get_attached_file( $id ) ),
				'mime_type' => $filetype['type'] ?? '',
				'width'     => $width,
				'height'    => $height,
				'file_size' => filesize( get_attached_file( $id ) ) ?: null,
				'alt'       => $alt,
				'folder'    => $folder,
				'batch'     => $batch,
				'sizes'     => $sizes,
			);
		}

		$manifest = array(
			'generated'   => gmdate( 'c' ),
			'site_url'    => get_site_url(),
			'upload_url'  => wp_upload_dir()['baseurl'],
			'total_count' => count( $media ),
			'batches'     => $batches,
			'folders'     => $folders,
			'media'       => $media,
		);

		$json = wp_json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
		file_put_contents( $this->manifest_path, $json );
		update_option( 'ekwa_media_manifest_path', $this->manifest_path );

		return $this->manifest_path;
	}

	/**
	 * Get the manifest file path.
	 */
	public function get_manifest_path() {
		return $this->manifest_path;
	}

	/**
	 * Convert a filename to alt text.
	 * "hero-banner.jpg" → "Hero Banner"
	 */
	private function filename_to_alt( $filename ) {
		$name = pathinfo( $filename, PATHINFO_FILENAME );
		$name = str_replace( array( '-', '_' ), ' ', $name );
		return ucwords( $name );
	}

	/**
	 * Recursively scan a directory for files.
	 */
	private function scan_directory( $dir ) {
		$files = array();
		$items = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $dir, RecursiveDirectoryIterator::SKIP_DOTS ),
			RecursiveIteratorIterator::LEAVES_ONLY
		);
		foreach ( $items as $item ) {
			if ( $item->isFile() ) {
				$files[] = $item->getPathname();
			}
		}
		return $files;
	}

	/**
	 * Recursively remove a directory.
	 */
	private function remove_directory( $dir ) {
		if ( ! is_dir( $dir ) ) {
			return;
		}
		$items = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $dir, RecursiveDirectoryIterator::SKIP_DOTS ),
			RecursiveIteratorIterator::CHILD_FIRST
		);
		foreach ( $items as $item ) {
			if ( $item->isDir() ) {
				rmdir( $item->getPathname() );
			} else {
				unlink( $item->getPathname() );
			}
		}
		rmdir( $dir );
	}
}

/**
 * Auto-regenerate manifest when an imported attachment is deleted.
 */
add_action( 'delete_attachment', function ( $post_id ) {
	$hash = get_post_meta( $post_id, '_ekwa_import_hash', true );
	if ( $hash ) {
		$hashes = get_option( 'ekwa_imported_hashes', array() );
		unset( $hashes[ $hash ] );
		update_option( 'ekwa_imported_hashes', $hashes );

		$importer = new Ekwa_Media_Importer();
		$importer->generate_manifest();
	}
} );
