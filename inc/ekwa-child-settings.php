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
	wp_enqueue_script(
		'ekwa-child-admin-js',
		get_stylesheet_directory_uri() . '/assets/js/ekwa-child-admin.js',
		array( 'jquery' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'ekwa_child_importer_enqueue' );

/**
 * Handle form submissions on admin_init.
 */
function ekwa_child_handle_importer_actions() {
	// ── ZIP Import ──────────────────────────────────────────────
	if ( isset( $_POST['ekwa_import_zip_nonce'] ) ) {
		if ( ! wp_verify_nonce( $_POST['ekwa_import_zip_nonce'], 'ekwa_import_zip' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( empty( $_FILES['ekwa_zip_file']['tmp_name'] ) ) {
			add_settings_error( 'ekwa_importer', 'no_file', __( 'Please select a ZIP file.', 'ekwa-child' ), 'error' );
			return;
		}

		$file  = $_FILES['ekwa_zip_file'];
		$ftype = wp_check_filetype( $file['name'] );

		if ( 'application/zip' !== $ftype['type'] && 'application/x-zip-compressed' !== $ftype['type'] ) {
			add_settings_error( 'ekwa_importer', 'bad_type', __( 'File must be a .zip archive.', 'ekwa-child' ), 'error' );
			return;
		}

		$batch_label = sanitize_text_field( $_POST['ekwa_batch_label'] ?? '' );

		set_time_limit( 0 ); // Large ZIPs may take a while.

		$importer = new Ekwa_Media_Importer();
		$result   = $importer->import_zip( $file['tmp_name'], $batch_label );

		if ( ! empty( $result['errors'] ) ) {
			foreach ( $result['errors'] as $err ) {
				add_settings_error( 'ekwa_importer', 'import_err', $err, 'error' );
			}
		}

		$msg = sprintf(
			__( 'Import complete: %d imported, %d skipped (duplicates).', 'ekwa-child' ),
			$result['imported'],
			$result['skipped']
		);
		add_settings_error( 'ekwa_importer', 'import_ok', $msg, 'updated' );
	}

	// ── Regenerate Manifest (imported only) ─────────────────────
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

		add_settings_error( 'ekwa_importer', 'scan_ok', __( 'Manifest regenerated with ALL media library images and videos.', 'ekwa-child' ), 'updated' );
	}
}
add_action( 'admin_init', 'ekwa_child_handle_importer_actions' );

/**
 * Render the importer admin page.
 */
function ekwa_child_render_importer_page() {
	$importer      = new Ekwa_Media_Importer();
	$manifest_path = $importer->get_manifest_path();
	$manifest_exists = file_exists( $manifest_path );
	$max_upload    = size_format( wp_max_upload_size() );
	?>
	<div class="wrap ekwa-importer-wrap">
		<h1><?php esc_html_e( 'Media Importer', 'ekwa-child' ); ?></h1>
		<?php settings_errors( 'ekwa_importer' ); ?>

		<!-- ZIP Upload -->
		<div class="ekwa-importer-section">
			<h2><?php esc_html_e( 'Import Media from ZIP', 'ekwa-child' ); ?></h2>
			<p class="description">
				<?php
				printf(
					esc_html__( 'Upload a ZIP file containing images and videos. Max upload size: %s. Supported formats: JPG, PNG, WebP, GIF, SVG, MP4, WebM.', 'ekwa-child' ),
					$max_upload
				);
				?>
			</p>
			<p class="description">
				<?php esc_html_e( 'Tip: Organize files in folders inside the ZIP (e.g., /hero/, /services/, /team/) — folder names become categories in the manifest.', 'ekwa-child' ); ?>
			</p>

			<form method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( 'ekwa_import_zip', 'ekwa_import_zip_nonce' ); ?>
				<table class="form-table">
					<tr>
						<th><label for="ekwa_zip_file"><?php esc_html_e( 'ZIP File', 'ekwa-child' ); ?></label></th>
						<td>
							<input type="file" name="ekwa_zip_file" id="ekwa_zip_file" accept=".zip" required />
						</td>
					</tr>
					<tr>
						<th><label for="ekwa_batch_label"><?php esc_html_e( 'Batch Label', 'ekwa-child' ); ?></label></th>
						<td>
							<input type="text" name="ekwa_batch_label" id="ekwa_batch_label"
								   placeholder="<?php esc_attr_e( 'e.g., Office Photos', 'ekwa-child' ); ?>"
								   class="regular-text" />
							<p class="description"><?php esc_html_e( 'Optional label to identify this batch of imports.', 'ekwa-child' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Import Media', 'ekwa-child' ), 'primary', 'submit', true ); ?>
			</form>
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
						<td><strong><?php echo (int) $total; ?></strong> items</td>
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
				<h3><?php esc_html_e( 'Preview (first 5)', 'ekwa-child' ); ?></h3>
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
						<?php foreach ( array_slice( $manifest_data['media'], 0, 5 ) as $item ) : ?>
						<tr>
							<td><?php echo (int) $item['id']; ?></td>
							<td>
								<?php if ( str_starts_with( $item['mime_type'], 'image/' ) ) : ?>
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
					<p class="description"><?php esc_html_e( 'Includes ALL images/videos in the media library, not just ZIP imports.', 'ekwa-child' ); ?></p>
				</form>
			</div>
			<?php else : ?>
				<p><?php esc_html_e( 'No manifest file exists yet. Import media to generate one.', 'ekwa-child' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
