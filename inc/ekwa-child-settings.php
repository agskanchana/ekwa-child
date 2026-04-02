<?php
/**
 * Ekwa Child Theme — Media Importer admin page.
 *
 * @package ekwa-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Media Importer page under Appearance.
 */
function ekwa_child_add_importer_page() {
	add_theme_page(
		__( 'Media Importer', 'ekwa-child' ),
		__( 'Media Importer', 'ekwa-child' ),
		'manage_options',
		'ekwa-media-importer',
		'ekwa_child_render_importer_page'
	);
}
add_action( 'admin_menu', 'ekwa_child_add_importer_page' );

/**
 * Enqueue admin assets on the importer page only.
 */
function ekwa_child_importer_enqueue( $hook ) {
	if ( 'appearance_page_ekwa-media-importer' !== $hook ) {
		return;
	}
	wp_enqueue_style(
		'ekwa-child-admin-css',
		get_stylesheet_directory_uri() . '/assets/css/ekwa-child-admin.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'admin_enqueue_scripts', 'ekwa_child_importer_enqueue' );

/**
 * Handle form submissions on admin_init.
 */
function ekwa_child_handle_importer_actions() {

	// ── Scan instructions/images/ folder ────────────────────────
	if ( isset( $_POST['ekwa_scan_images_nonce'] ) ) {
		if ( ! wp_verify_nonce( $_POST['ekwa_scan_images_nonce'], 'ekwa_scan_images' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		set_time_limit( 0 );
		$importer   = new Ekwa_Media_Importer();
		$images_dir = get_stylesheet_directory() . '/instructions/images';
		$result     = $importer->import_from_directory( $images_dir, 'images' );

		if ( ! empty( $result['errors'] ) ) {
			foreach ( $result['errors'] as $err ) {
				add_settings_error( 'ekwa_importer', 'img_err', $err, 'error' );
			}
		}

		$msg = sprintf(
			__( 'Images import: %d imported, %d skipped (duplicates).', 'ekwa-child' ),
			$result['imported'],
			$result['skipped']
		);
		add_settings_error( 'ekwa_importer', 'img_ok', $msg, 'updated' );
	}

	// ── Scan instructions/videos/ folder ────────────────────────
	if ( isset( $_POST['ekwa_scan_videos_nonce'] ) ) {
		if ( ! wp_verify_nonce( $_POST['ekwa_scan_videos_nonce'], 'ekwa_scan_videos' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		set_time_limit( 0 );
		$importer   = new Ekwa_Media_Importer();
		$videos_dir = get_stylesheet_directory() . '/instructions/videos';
		$result     = $importer->import_from_directory( $videos_dir, 'videos' );

		if ( ! empty( $result['errors'] ) ) {
			foreach ( $result['errors'] as $err ) {
				add_settings_error( 'ekwa_importer', 'vid_err', $err, 'error' );
			}
		}

		$msg = sprintf(
			__( 'Videos import: %d imported, %d skipped (duplicates).', 'ekwa-child' ),
			$result['imported'],
			$result['skipped']
		);
		add_settings_error( 'ekwa_importer', 'vid_ok', $msg, 'updated' );
	}

	// ── Scan both folders at once ───────────────────────────────
	if ( isset( $_POST['ekwa_scan_all_folders_nonce'] ) ) {
		if ( ! wp_verify_nonce( $_POST['ekwa_scan_all_folders_nonce'], 'ekwa_scan_all_folders' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		set_time_limit( 0 );
		$importer   = new Ekwa_Media_Importer();
		$base       = get_stylesheet_directory() . '/instructions';
		$total_imp  = 0;
		$total_skip = 0;
		$all_errors = array();

		foreach ( array( 'images', 'videos' ) as $folder ) {
			$dir = $base . '/' . $folder;
			if ( is_dir( $dir ) ) {
				$r = $importer->import_from_directory( $dir, $folder );
				$total_imp  += $r['imported'];
				$total_skip += $r['skipped'];
				$all_errors  = array_merge( $all_errors, $r['errors'] );
			}
		}

		foreach ( $all_errors as $err ) {
			add_settings_error( 'ekwa_importer', 'scan_err', $err, 'error' );
		}

		$msg = sprintf(
			__( 'Folder scan complete: %d imported, %d skipped (duplicates).', 'ekwa-child' ),
			$total_imp,
			$total_skip
		);
		add_settings_error( 'ekwa_importer', 'scan_ok', $msg, 'updated' );
	}

	// ── Regenerate Manifest ─────────────────────────────────────
	if ( isset( $_POST['ekwa_regenerate_nonce'] ) ) {
		if ( ! wp_verify_nonce( $_POST['ekwa_regenerate_nonce'], 'ekwa_regenerate_manifest' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$importer = new Ekwa_Media_Importer();
		$importer->generate_manifest( false );

		add_settings_error( 'ekwa_importer', 'regen_ok', __( 'Manifest regenerated (imported media only).', 'ekwa-child' ), 'updated' );
	}

	// ── Scan All Media Library ──────────────────────────────────
	if ( isset( $_POST['ekwa_scan_all_nonce'] ) ) {
		if ( ! wp_verify_nonce( $_POST['ekwa_scan_all_nonce'], 'ekwa_scan_all_media' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$importer = new Ekwa_Media_Importer();
		$importer->generate_manifest( true );

		add_settings_error( 'ekwa_importer', 'scanall_ok', __( 'Manifest regenerated with ALL media library images and videos.', 'ekwa-child' ), 'updated' );
	}
}
add_action( 'admin_init', 'ekwa_child_handle_importer_actions' );

/**
 * Count files in a directory (recursively), filtered to media types only.
 */
function ekwa_child_count_media_files( $dir ) {
	if ( ! is_dir( $dir ) ) {
		return 0;
	}
	$count = 0;
	$items = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $dir, RecursiveDirectoryIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::LEAVES_ONLY
	);
	$allowed = array( 'jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'mp4', 'webm' );
	foreach ( $items as $item ) {
		if ( $item->isFile() && in_array( strtolower( $item->getExtension() ), $allowed, true ) ) {
			$count++;
		}
	}
	return $count;
}

/**
 * List subfolders in a directory.
 */
function ekwa_child_list_subfolders( $dir ) {
	if ( ! is_dir( $dir ) ) {
		return array();
	}
	$folders = array();
	foreach ( new DirectoryIterator( $dir ) as $item ) {
		if ( $item->isDir() && ! $item->isDot() ) {
			$folders[] = $item->getFilename();
		}
	}
	sort( $folders );
	return $folders;
}

/**
 * Render the importer admin page.
 */
function ekwa_child_render_importer_page() {
	$importer        = new Ekwa_Media_Importer();
	$manifest_path   = $importer->get_manifest_path();
	$manifest_exists = file_exists( $manifest_path );
	$child_dir       = get_stylesheet_directory();
	$images_dir      = $child_dir . '/instructions/images';
	$videos_dir      = $child_dir . '/instructions/videos';
	$images_count    = ekwa_child_count_media_files( $images_dir );
	$videos_count    = ekwa_child_count_media_files( $videos_dir );
	$images_folders  = ekwa_child_list_subfolders( $images_dir );
	$videos_folders  = ekwa_child_list_subfolders( $videos_dir );
	?>
	<div class="wrap ekwa-importer-wrap">
		<h1><?php esc_html_e( 'Media Importer', 'ekwa-child' ); ?></h1>
		<?php settings_errors( 'ekwa_importer' ); ?>

		<!-- Folder Scan (primary method) -->
		<div class="ekwa-importer-section">
			<h2><?php esc_html_e( 'Import from Instructions Folders', 'ekwa-child' ); ?></h2>
			<p class="description">
				<?php esc_html_e( 'Place images and videos inside the child theme\'s instructions/ folder. Subfolders become categories in the manifest.', 'ekwa-child' ); ?>
			</p>

			<table class="form-table">
				<tr>
					<th><?php esc_html_e( 'Images Folder', 'ekwa-child' ); ?></th>
					<td>
						<code>instructions/images/</code>
						&mdash; <strong><?php echo (int) $images_count; ?></strong> <?php esc_html_e( 'media files found', 'ekwa-child' ); ?>
						<?php if ( $images_folders ) : ?>
							<br><small><?php esc_html_e( 'Subfolders:', 'ekwa-child' ); ?> <?php echo esc_html( implode( ', ', $images_folders ) ); ?></small>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Videos Folder', 'ekwa-child' ); ?></th>
					<td>
						<code>instructions/videos/</code>
						&mdash; <strong><?php echo (int) $videos_count; ?></strong> <?php esc_html_e( 'media files found', 'ekwa-child' ); ?>
						<?php if ( $videos_folders ) : ?>
							<br><small><?php esc_html_e( 'Subfolders:', 'ekwa-child' ); ?> <?php echo esc_html( implode( ', ', $videos_folders ) ); ?></small>
						<?php endif; ?>
					</td>
				</tr>
			</table>

			<div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px;">
				<form method="post">
					<?php wp_nonce_field( 'ekwa_scan_all_folders', 'ekwa_scan_all_folders_nonce' ); ?>
					<?php submit_button( __( 'Import All (Images + Videos)', 'ekwa-child' ), 'primary', 'submit', false ); ?>
				</form>
				<form method="post">
					<?php wp_nonce_field( 'ekwa_scan_images', 'ekwa_scan_images_nonce' ); ?>
					<?php submit_button( __( 'Import Images Only', 'ekwa-child' ), 'secondary', 'submit', false ); ?>
				</form>
				<form method="post">
					<?php wp_nonce_field( 'ekwa_scan_videos', 'ekwa_scan_videos_nonce' ); ?>
					<?php submit_button( __( 'Import Videos Only', 'ekwa-child' ), 'secondary', 'submit', false ); ?>
				</form>
			</div>

			<p class="description" style="margin-top:10px;">
				<?php esc_html_e( 'Duplicates are automatically skipped. You can add more files and click import again — only new files will be imported.', 'ekwa-child' ); ?>
			</p>
		</div>

		<!-- Manifest Info -->
		<div class="ekwa-importer-section">
			<h2><?php esc_html_e( 'Media Manifest', 'ekwa-child' ); ?></h2>
			<?php if ( $manifest_exists ) : ?>
				<?php
				$manifest_size = size_format( filesize( $manifest_path ) );
				$manifest_time = date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), filemtime( $manifest_path ) );
				$manifest_data = json_decode( file_get_contents( $manifest_path ), true );
				$total         = $manifest_data['total_count'] ?? 0;
				?>
				<table class="form-table">
					<tr>
						<th><?php esc_html_e( 'File', 'ekwa-child' ); ?></th>
						<td><code><?php echo esc_html( $manifest_path ); ?></code></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Size', 'ekwa-child' ); ?></th>
						<td><?php echo esc_html( $manifest_size ); ?></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Last Generated', 'ekwa-child' ); ?></th>
						<td><?php echo esc_html( $manifest_time ); ?></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Total Media', 'ekwa-child' ); ?></th>
						<td><strong><?php echo (int) $total; ?></strong> <?php esc_html_e( 'items', 'ekwa-child' ); ?></td>
					</tr>
					<?php if ( ! empty( $manifest_data['batches'] ) ) : ?>
					<tr>
						<th><?php esc_html_e( 'Batches', 'ekwa-child' ); ?></th>
						<td><?php echo esc_html( implode( ', ', $manifest_data['batches'] ) ); ?></td>
					</tr>
					<?php endif; ?>
					<?php if ( ! empty( $manifest_data['folders'] ) ) : ?>
					<tr>
						<th><?php esc_html_e( 'Folders', 'ekwa-child' ); ?></th>
						<td><?php echo esc_html( implode( ', ', $manifest_data['folders'] ) ); ?></td>
					</tr>
					<?php endif; ?>
				</table>

				<?php if ( ! empty( $manifest_data['media'] ) ) : ?>
				<h3><?php esc_html_e( 'Preview (first 10)', 'ekwa-child' ); ?></h3>
				<table class="widefat striped">
					<thead>
						<tr>
							<th>ID</th>
							<th><?php esc_html_e( 'Thumbnail', 'ekwa-child' ); ?></th>
							<th><?php esc_html_e( 'Filename', 'ekwa-child' ); ?></th>
							<th><?php esc_html_e( 'Folder', 'ekwa-child' ); ?></th>
							<th><?php esc_html_e( 'Dimensions', 'ekwa-child' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( array_slice( $manifest_data['media'], 0, 10 ) as $item ) : ?>
						<tr>
							<td><?php echo (int) $item['id']; ?></td>
							<td>
								<?php if ( isset( $item['mime_type'] ) && str_starts_with( $item['mime_type'], 'image/' ) ) : ?>
									<img src="<?php echo esc_url( $item['sizes']['thumbnail']['url'] ?? $item['url'] ); ?>" width="60" height="60" style="object-fit:cover;border-radius:4px;" />
								<?php else : ?>
									<span class="dashicons dashicons-video-alt3" style="font-size:32px;"></span>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( $item['filename'] ); ?></td>
							<td><?php echo esc_html( $item['folder'] ?: '—' ); ?></td>
							<td><?php echo $item['width'] ? esc_html( $item['width'] . ' x ' . $item['height'] ) : '—'; ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<?php endif; ?>

				<div style="display:flex;gap:10px;margin-top:15px;">
					<form method="post">
						<?php wp_nonce_field( 'ekwa_regenerate_manifest', 'ekwa_regenerate_nonce' ); ?>
						<?php submit_button( __( 'Regenerate Manifest (Imported Only)', 'ekwa-child' ), 'secondary', 'submit', false ); ?>
					</form>
					<form method="post">
						<?php wp_nonce_field( 'ekwa_scan_all_media', 'ekwa_scan_all_nonce' ); ?>
						<?php submit_button( __( 'Scan All Media Library', 'ekwa-child' ), 'secondary', 'submit', false ); ?>
						<p class="description"><?php esc_html_e( 'Includes ALL images/videos in the media library, not just folder imports.', 'ekwa-child' ); ?></p>
					</form>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'No manifest file exists yet. Import media to generate one.', 'ekwa-child' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
