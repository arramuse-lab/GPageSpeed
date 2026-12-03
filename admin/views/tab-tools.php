<?php
/**
 * Tools tab template: JSON Export/Import, Reset Defaults, and WP-CLI reference.
 *
 * @package GPageSpeed
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="gps-section">
	<div class="gps-section-header">
		<h2><?php esc_html_e( 'Tools & Portability', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Export or import your GPageSpeed configuration as clean JSON, reset to defaults, or automate via WP-CLI.', 'gpagespeed' ); ?></p>
	</div>

	<div class="gps-grid-2">
		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Export Settings', 'gpagespeed' ); ?></h3>
			</div>
			<p class="gps-muted gps-mb-16"><?php esc_html_e( 'Download a portable JSON snapshot of your optimization settings (API keys are excluded automatically).', 'gpagespeed' ); ?></p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="gpagespeed_export_settings">
				<?php wp_nonce_field( 'gpagespeed_export_action', 'gpagespeed_export_nonce' ); ?>
				<button type="submit" class="gps-btn gps-btn-primary">
					<?php esc_html_e( 'Download JSON Export', 'gpagespeed' ); ?>
				</button>
			</form>
		</article>

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Reset Plugin Settings', 'gpagespeed' ); ?></h3>
			</div>
			<p class="gps-muted gps-mb-16"><?php esc_html_e( 'Restores all options to clean defaults, removes GPageSpeed .htaccess rule blocks, and clears generated CSS/JS assets.', 'gpagespeed' ); ?></p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="gps-reset-form">
				<input type="hidden" name="action" value="gpagespeed_reset_settings">
				<?php wp_nonce_field( 'gpagespeed_reset_action', 'gpagespeed_reset_nonce' ); ?>
				<button type="submit" class="gps-btn gps-btn-danger">
					<?php esc_html_e( 'Reset All Settings', 'gpagespeed' ); ?>
				</button>
			</form>
		</article>
	</div>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Import Settings (JSON)', 'gpagespeed' ); ?></h3>
		</div>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="gpagespeed_import_settings">
			<?php wp_nonce_field( 'gpagespeed_import_action', 'gpagespeed_import_nonce' ); ?>

			<div class="gps-field gps-mb-16">
				<label for="gpagespeed_import_json"><?php esc_html_e( 'Paste exported JSON payload below', 'gpagespeed' ); ?></label>
				<textarea id="gpagespeed_import_json" name="gpagespeed_import_json" rows="6" class="gps-textarea gps-code" placeholder='{ "plugin": "gpagespeed", "settings": { ... } }'></textarea>
			</div>

			<button type="submit" class="gps-btn gps-btn-secondary">
				<?php esc_html_e( 'Import Configuration', 'gpagespeed' ); ?>
			</button>
		</form>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'WP-CLI Commands', 'gpagespeed' ); ?></h3>
		</div>
		<pre class="gps-pre"><code>wp gpagespeed status
wp gpagespeed clear-assets
wp gpagespeed db-cleanup
wp gpagespeed export &gt; gpagespeed.json
wp gpagespeed import gpagespeed.json</code></pre>
	</article>
</section>
