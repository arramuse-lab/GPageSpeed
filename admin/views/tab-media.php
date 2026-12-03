<?php
/**
 * Media Optimization tab template.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gpagespeed_opts
 */

defined( 'ABSPATH' ) || exit;

$gpagespeed_webp_supported = \GPageSpeed\Media::supports_webp();
$gpagespeed_image_driver   = \GPageSpeed\Media::get_image_driver();
$gpagespeed_media_stats    = \GPageSpeed\Media::get_library_stats();
?>

<form method="post" action="options.php" class="gps-form">
	<?php settings_fields( 'gpagespeed_settings_group' ); ?>
	<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="media">

	<div class="gps-section-header">
		<h2><?php esc_html_e( 'Media Optimization', 'gpagespeed' ); ?></h2>
		<p class="gps-muted">
			<?php
			printf(
				/* translators: %s: detected PHP image engine */
				esc_html__( 'Native browser lazy loading with LCP protection, upload resize limits, and universal PHP (%s) compression & WebP conversion, with no external CLI binaries required.', 'gpagespeed' ),
				esc_html( $gpagespeed_image_driver )
			);
			?>
		</p>
	</div>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Native Lazy Load & LCP Hero Protection', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_lazy_load_enabled"><?php esc_html_e( 'Enable Native Lazy Loading', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Uses lightweight browser-native loading="lazy" and decoding="async" (zero external JS bundle overhead).', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_lazy_load_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_enabled]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_enabled'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-checklist gps-mt-12">
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_images]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_images'] ) ); ?>>
				<span><?php esc_html_e( 'Post & Page Content Images', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_thumbnails]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_thumbnails'] ) ); ?>>
				<span><?php esc_html_e( 'Featured Thumbnails', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_gravatars]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_gravatars'] ) ); ?>>
				<span><?php esc_html_e( 'Gravatars & Avatars', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_widgets]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_widgets'] ) ); ?>>
				<span><?php esc_html_e( 'Sidebar & Block Widgets', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_woocommerce]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_woocommerce'] ) ); ?>>
				<span><?php esc_html_e( 'WooCommerce Product Images', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_iframes]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_iframes'] ) ); ?>>
				<span><?php esc_html_e( 'Embedded Iframes (YouTube, Maps)', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_videos]" value="1" <?php checked( ! empty( $gpagespeed_opts['lazy_load_videos'] ) ); ?>>
				<span><?php esc_html_e( 'HTML5 Videos (preload="none")', 'gpagespeed' ); ?></span>
			</label>
		</div>

		<div class="gps-grid-2 gps-mt-16">
			<div class="gps-field">
				<label for="gps_lazy_load_lcp_skip"><?php esc_html_e( 'Protect Above-the-Fold LCP Images (fetchpriority="high")', 'gpagespeed' ); ?></label>
				<select id="gps_lazy_load_lcp_skip" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_lcp_skip]" class="gps-select">
					<option value="0" <?php selected( (int) $gpagespeed_opts['lazy_load_lcp_skip'], 0 ); ?>><?php esc_html_e( '0 - Lazy-load all images', 'gpagespeed' ); ?></option>
					<option value="1" <?php selected( (int) $gpagespeed_opts['lazy_load_lcp_skip'], 1 ); ?>><?php esc_html_e( '1 - Skip first image (Recommended for LCP)', 'gpagespeed' ); ?></option>
					<option value="2" <?php selected( (int) $gpagespeed_opts['lazy_load_lcp_skip'], 2 ); ?>><?php esc_html_e( '2 - Skip first 2 images', 'gpagespeed' ); ?></option>
					<option value="3" <?php selected( (int) $gpagespeed_opts['lazy_load_lcp_skip'], 3 ); ?>><?php esc_html_e( '3 - Skip first 3 images', 'gpagespeed' ); ?></option>
				</select>
			</div>

			<div class="gps-field">
				<label for="gps_lazy_load_exclude_classes"><?php esc_html_e( 'Exclude CSS Classes (one per line)', 'gpagespeed' ); ?></label>
				<textarea id="gps_lazy_load_exclude_classes" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[lazy_load_exclude_classes]" rows="2" class="gps-textarea"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['lazy_load_exclude_classes'] ) ); ?></textarea>
			</div>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Core Web Vitals Media Boost (LCP, CLS & Third-Party Facades)', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_preload_lcp_image"><?php esc_html_e( 'Preload Largest Contentful Paint (LCP) Image', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Injects <link rel="preload" as="image" fetchpriority="high"> in <head> for the primary hero image (automatically uses .webp when available).', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_preload_lcp_image" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[preload_lcp_image]" value="1" <?php checked( ! empty( $gpagespeed_opts['preload_lcp_image'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_add_image_dimensions"><?php esc_html_e( 'Add Missing Explicit Width & Height on Images (Prevent CLS)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Resolves and injects missing width and height attributes on local <img> tags to eliminate Cumulative Layout Shift (0.000 CLS).', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_add_image_dimensions" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[add_image_dimensions]" value="1" <?php checked( ! empty( $gpagespeed_opts['add_image_dimensions'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_youtube_facade"><?php esc_html_e( 'Lazy Load YouTube Embeds with Lightweight Facades', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Replaces heavy YouTube <iframe> players with a fast clickable preview thumbnail, saving up to 1 MB and 500 ms TBT until clicked.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_youtube_facade" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[youtube_facade]" value="1" <?php checked( ! empty( $gpagespeed_opts['youtube_facade'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Image Resize & Universal PHP Compression', 'gpagespeed' ); ?></h3>
			<span class="gps-badge gps-badge--neutral" id="gps-compress-counter">
				<?php echo esc_html( $gpagespeed_media_stats['compressed'] . ' / ' . $gpagespeed_media_stats['total'] . ' ' . __( 'optimized', 'gpagespeed' ) ); ?>
			</span>
		</div>

		<div class="gps-grid-2">
			<div class="gps-field">
				<label for="gps_max_image_width"><?php esc_html_e( 'Maximum Uploaded Image Width', 'gpagespeed' ); ?></label>
				<select id="gps_max_image_width" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[max_image_width]" class="gps-select">
					<option value="2560" <?php selected( (int) $gpagespeed_opts['max_image_width'], 2560 ); ?>><?php esc_html_e( '2560px (WordPress Default)', 'gpagespeed' ); ?></option>
					<option value="2048" <?php selected( (int) $gpagespeed_opts['max_image_width'], 2048 ); ?>>2048px</option>
					<option value="1920" <?php selected( (int) $gpagespeed_opts['max_image_width'], 1920 ); ?>><?php esc_html_e( '1920px (Full HD, Recommended)', 'gpagespeed' ); ?></option>
					<option value="1600" <?php selected( (int) $gpagespeed_opts['max_image_width'], 1600 ); ?>>1600px</option>
					<option value="0" <?php selected( (int) $gpagespeed_opts['max_image_width'], 0 ); ?>><?php esc_html_e( 'Disabled (Keep original dimensions)', 'gpagespeed' ); ?></option>
				</select>
			</div>

			<div class="gps-field">
				<label for="gps_image_compression_level"><?php esc_html_e( 'Image Compression Quality (GD / Imagick)', 'gpagespeed' ); ?></label>
				<select id="gps_image_compression_level" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[image_compression_level]" class="gps-select">
					<option value="0" <?php selected( (int) $gpagespeed_opts['image_compression_level'], 0 ); ?>><?php esc_html_e( 'Off', 'gpagespeed' ); ?></option>
					<option value="1" <?php selected( (int) $gpagespeed_opts['image_compression_level'], 1 ); ?>><?php esc_html_e( 'Low - 85% quality (Near lossless)', 'gpagespeed' ); ?></option>
					<option value="2" <?php selected( (int) $gpagespeed_opts['image_compression_level'], 2 ); ?>><?php esc_html_e( 'Medium - 75% quality (Balanced)', 'gpagespeed' ); ?></option>
					<option value="3" <?php selected( (int) $gpagespeed_opts['image_compression_level'], 3 ); ?>><?php esc_html_e( 'High - 60% quality (Smallest files)', 'gpagespeed' ); ?></option>
				</select>
			</div>
		</div>

		<div class="gps-batch-bar gps-mt-16">
			<button type="button" class="gps-btn gps-btn-secondary gps-batch-trigger" data-mode="compress">
				<?php esc_html_e( 'Compress Existing Media Library', 'gpagespeed' ); ?>
			</button>
			<div class="gps-progress-wrap" id="gps-progress-compress" hidden>
				<div class="gps-progress-bar"><div class="gps-progress-fill" style="width:0%"></div></div>
				<span class="gps-progress-label">0%</span>
			</div>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Next-Gen WebP Images', 'gpagespeed' ); ?></h3>
			<?php if ( $gpagespeed_webp_supported ) : ?>
				<span class="gps-badge gps-badge--ok" id="gps-webp-counter">
					<?php echo esc_html( $gpagespeed_media_stats['webp'] . ' / ' . $gpagespeed_media_stats['total'] . ' ' . __( 'WebP ready', 'gpagespeed' ) ); ?>
				</span>
			<?php else : ?>
				<span class="gps-badge gps-badge--warn"><?php esc_html_e( 'PHP WebP encoder unavailable on this host', 'gpagespeed' ); ?></span>
			<?php endif; ?>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_webp_enabled"><?php esc_html_e( 'Generate WebP Copies for Uploaded Images', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Creates smaller sidecar .webp copies via PHP GD/Imagick and automatically discards copies that are not smaller than the original.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_webp_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[webp_enabled]" value="1" <?php checked( ! empty( $gpagespeed_opts['webp_enabled'] ) ); ?> <?php disabled( ! $gpagespeed_webp_supported ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-grid-2 gps-mt-12">
			<div class="gps-field">
				<label for="gps_webp_delivery_mode"><?php esc_html_e( 'WebP Delivery Method', 'gpagespeed' ); ?></label>
				<select id="gps_webp_delivery_mode" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[webp_delivery_mode]" class="gps-select">
					<option value="picture" <?php selected( (string) $gpagespeed_opts['webp_delivery_mode'], 'picture' ); ?>><?php esc_html_e( 'HTML <picture> Tags (Works on NGINX, Apache, LiteSpeed)', 'gpagespeed' ); ?></option>
					<option value="htaccess" <?php selected( (string) $gpagespeed_opts['webp_delivery_mode'], 'htaccess' ); ?>><?php esc_html_e( '.htaccess Rewrite Rules (Apache / LiteSpeed)', 'gpagespeed' ); ?></option>
					<option value="none" <?php selected( (string) $gpagespeed_opts['webp_delivery_mode'], 'none' ); ?>><?php esc_html_e( 'Generate Only (CDN / Server handles delivery)', 'gpagespeed' ); ?></option>
				</select>
			</div>

			<div class="gps-field">
				<label for="gps_webp_quality">
					<?php esc_html_e( 'WebP Quality', 'gpagespeed' ); ?>:
					<output id="gps_webp_quality_out"><?php echo esc_html( (string) (int) $gpagespeed_opts['webp_quality'] ); ?>%</output>
				</label>
				<input
					type="range"
					id="gps_webp_quality"
					name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[webp_quality]"
					min="40"
					max="100"
					step="5"
					value="<?php echo esc_attr( (string) (int) $gpagespeed_opts['webp_quality'] ); ?>"
					class="gps-range"
				>
			</div>
		</div>

		<div class="gps-batch-bar gps-mt-16">
			<button type="button" class="gps-btn gps-btn-secondary gps-batch-trigger" data-mode="webp" <?php disabled( ! $gpagespeed_webp_supported ); ?>>
				<?php esc_html_e( 'Generate WebP for Existing Library', 'gpagespeed' ); ?>
			</button>
			<div class="gps-progress-wrap" id="gps-progress-webp" hidden>
				<div class="gps-progress-bar"><div class="gps-progress-fill" style="width:0%"></div></div>
				<span class="gps-progress-label">0%</span>
			</div>
		</div>
	</article>

	<div class="gps-form-footer">
		<button type="submit" class="gps-btn gps-btn-primary">
			<?php esc_html_e( 'Save Media Settings', 'gpagespeed' ); ?>
		</button>
	</div>
</form>
