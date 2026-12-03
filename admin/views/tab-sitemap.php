<?php
/**
 * XML Sitemap Generator tab template.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gps_opts
 */

defined( 'ABSPATH' ) || exit;

$gps_sitemap_url     = \GPageSpeed\Sitemap::get_index_url();
$gps_sitemap_entries = ! empty( $gps_opts['sitemap_enabled'] ) ? \GPageSpeed\Sitemap::get_index_entries() : array();

$gps_public_post_types = get_post_types( array( 'public' => true ), 'objects' );
unset( $gps_public_post_types['attachment'] );

$gps_public_taxonomies = get_taxonomies( array( 'public' => true ), 'objects' );
unset( $gps_public_taxonomies['post_format'] );

$gps_selected_pts  = (array) ( $gps_opts['sitemap_post_types'] ?? array( 'post', 'page' ) );
$gps_selected_taxs = (array) ( $gps_opts['sitemap_taxonomies'] ?? array( 'category', 'post_tag' ) );
?>

<form method="post" action="options.php" class="gps-form">
	<?php settings_fields( 'gpagespeed_settings_group' ); ?>
	<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="sitemap">

	<div class="gps-section-header">
		<h2><?php esc_html_e( 'XML Sitemap Generator', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Automatically generates a fast, paginated XML Sitemap Index with Image Sitemap tags, styled XSL preview, automatic robots.txt injection, and noindex exclusion.', 'gpagespeed' ); ?></p>
	</div>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'General XML Sitemap', 'gpagespeed' ); ?></h3>
			<?php if ( ! empty( $gps_opts['sitemap_enabled'] ) ) : ?>
				<span class="gps-badge gps-badge--ok"><?php esc_html_e( 'Sitemap Active', 'gpagespeed' ); ?></span>
			<?php else : ?>
				<span class="gps-badge gps-badge--neutral"><?php esc_html_e( 'Disabled', 'gpagespeed' ); ?></span>
			<?php endif; ?>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_sitemap_enabled"><?php esc_html_e( 'Enable XML Sitemap Generator', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Serves /sitemap.xml with paginated post-type and taxonomy sub-sitemaps and cleanly disables the duplicate core /wp-sitemap.xml.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_sitemap_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_enabled]" value="1" <?php checked( ! empty( $gps_opts['sitemap_enabled'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-field gps-mt-12 gps-mb-12">
			<label for="gps_sitemap_index_url"><?php esc_html_e( 'Your XML Sitemap Index URL', 'gpagespeed' ); ?></label>
			<div class="gps-copy-row">
				<input type="text" id="gps_sitemap_index_url" readonly value="<?php echo esc_attr( $gps_sitemap_url ); ?>" class="gps-input gps-code">
				<button type="button" class="gps-btn gps-btn-secondary gps-copy-btn" data-copy-target="gps_sitemap_index_url">
					<?php esc_html_e( 'Copy', 'gpagespeed' ); ?>
				</button>
				<a href="<?php echo esc_url( $gps_sitemap_url ); ?>" target="_blank" rel="noopener noreferrer" class="gps-btn gps-btn-primary">
					<?php esc_html_e( 'Open Sitemap', 'gpagespeed' ); ?> &nearr;
				</a>
			</div>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_sitemap_include_images"><?php esc_html_e( 'Include Image Sitemap Tags (xmlns:image)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Adds featured and inline post images to URL entries so Google Images indexes your visual content faster.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_sitemap_include_images" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_include_images]" value="1" <?php checked( ! empty( $gps_opts['sitemap_include_images'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_sitemap_add_to_robots"><?php esc_html_e( 'Add Sitemap URL to robots.txt', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Automatically appends Sitemap: https://yoursite/sitemap.xml to WordPress dynamic robots.txt.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_sitemap_add_to_robots" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_add_to_robots]" value="1" <?php checked( ! empty( $gps_opts['sitemap_add_to_robots'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_sitemap_include_authors"><?php esc_html_e( 'Include Author Archives Sitemap', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Includes author-sitemap.xml for authors with published posts (leave off for single-author sites).', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_sitemap_include_authors" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_include_authors]" value="1" <?php checked( ! empty( $gps_opts['sitemap_include_authors'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Content Included & Pagination', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-grid-2 gps-mb-16">
			<div>
				<p class="gps-field-title"><?php esc_html_e( 'Post Types', 'gpagespeed' ); ?></p>
				<div class="gps-checklist" style="grid-template-columns:1fr;">
					<?php foreach ( $gps_public_post_types as $gps_pt_slug => $gps_pt_obj ) : ?>
						<label class="gps-check-item">
							<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_post_types][]" value="<?php echo esc_attr( $gps_pt_slug ); ?>" <?php checked( in_array( $gps_pt_slug, $gps_selected_pts, true ) ); ?>>
							<span><?php echo esc_html( (string) $gps_pt_obj->labels->name ); ?></span>
							<span class="gps-count-pill"><?php echo esc_html( $gps_pt_slug ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>

			<div>
				<p class="gps-field-title"><?php esc_html_e( 'Taxonomies', 'gpagespeed' ); ?></p>
				<div class="gps-checklist" style="grid-template-columns:1fr;">
					<?php foreach ( $gps_public_taxonomies as $gps_tax_slug => $gps_tax_obj ) : ?>
						<label class="gps-check-item">
							<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_taxonomies][]" value="<?php echo esc_attr( $gps_tax_slug ); ?>" <?php checked( in_array( $gps_tax_slug, $gps_selected_taxs, true ) ); ?>>
							<span><?php echo esc_html( (string) $gps_tax_obj->labels->name ); ?></span>
							<span class="gps-count-pill"><?php echo esc_html( $gps_tax_slug ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="gps-grid-2">
			<div class="gps-field">
				<label for="gps_sitemap_links_per_index"><?php esc_html_e( 'Links Per Sitemap File (100-5000)', 'gpagespeed' ); ?></label>
				<input type="number" id="gps_sitemap_links_per_index" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_links_per_index]" value="<?php echo esc_attr( (string) (int) $gps_opts['sitemap_links_per_index'] ); ?>" min="100" max="5000" step="100" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_sitemap_exclude_post_ids"><?php esc_html_e( 'Exclude Post / Page IDs (comma or newline separated)', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_sitemap_exclude_post_ids" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[sitemap_exclude_post_ids]" value="<?php echo esc_attr( implode( ', ', (array) $gps_opts['sitemap_exclude_post_ids'] ) ); ?>" class="gps-input gps-code" placeholder="42, 108, 215">
			</div>
		</div>
	</article>

	<?php if ( ! empty( $gps_sitemap_entries ) ) : ?>
		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Active Sitemap Files', 'gpagespeed' ); ?></h3>
				<span class="gps-badge gps-badge--neutral"><?php echo esc_html( count( $gps_sitemap_entries ) . ' ' . __( 'file(s)', 'gpagespeed' ) ); ?></span>
			</div>
			<div class="gps-table-wrap">
				<table class="gps-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Sub-Sitemap URL', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Type', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'URLs', 'gpagespeed' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $gps_sitemap_entries as $gps_entry ) : ?>
							<tr>
								<td><a href="<?php echo esc_url( $gps_entry['loc'] ); ?>" target="_blank" rel="noopener noreferrer" class="gps-text-link"><?php echo esc_html( $gps_entry['loc'] ); ?></a></td>
								<td><code><?php echo esc_html( (string) $gps_entry['type'] ); ?></code></td>
								<td><?php echo esc_html( (string) $gps_entry['count'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</article>
	<?php endif; ?>

	<div class="gps-form-footer">
		<button type="submit" class="gps-btn gps-btn-primary">
			<?php esc_html_e( 'Save Sitemap Settings', 'gpagespeed' ); ?>
		</button>
	</div>
</form>
