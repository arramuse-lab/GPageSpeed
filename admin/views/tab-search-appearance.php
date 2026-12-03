<?php
/**
 * Search Appearance tab template (Title/Description templates, Robots, Open Graph, Knowledge Graph Schema).
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gps_opts
 */

defined( 'ABSPATH' ) || exit;

$gps_external_seo = \GPageSpeed\Search_Appearance::detect_external_seo_plugin();
$gps_is_yielding  = '' !== $gps_external_seo && ! empty( $gps_opts['seo_auto_yield'] );
$gps_separators   = array( '-', '|', '•', '»', '—', '/' );
$gps_site_name    = (string) get_bloginfo( 'name' );
$gps_tagline      = (string) get_bloginfo( 'description' );
$gps_sep          = (string) $gps_opts['seo_separator'];
$gps_serp_title   = strtr(
	(string) $gps_opts['seo_home_title'],
	array(
		'{site_title}' => $gps_site_name,
		'{tagline}'    => $gps_tagline,
		'{separator}'  => $gps_sep,
	)
);
$gps_serp_desc    = strtr(
	(string) $gps_opts['seo_home_description'],
	array(
		'{site_title}' => $gps_site_name,
		'{tagline}'    => $gps_tagline,
		'{separator}'  => $gps_sep,
	)
);
?>

<form method="post" action="options.php" class="gps-form">
	<?php settings_fields( 'gpagespeed_settings_group' ); ?>
	<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="search-appearance">

	<div class="gps-section-header">
		<h2><?php esc_html_e( 'Search Appearance', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Control how your titles, meta descriptions, robots directives, Knowledge Graph Schema.org JSON-LD, and social cards appear in Google Search.', 'gpagespeed' ); ?></p>
	</div>

	<?php if ( $gps_is_yielding ) : ?>
		<div class="gps-inline-alert gps-inline-alert--info">
			<?php
			printf(
				/* translators: %s: active external SEO plugin name */
				esc_html__( 'Auto-Yield active: %s is currently active, so GPageSpeed is pausing duplicate meta/schema output automatically. Disable Auto-Yield below only if you intend to use GPageSpeed exclusively.', 'gpagespeed' ),
				esc_html( $gps_external_seo )
			);
			?>
		</div>
	<?php endif; ?>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Global Search Appearance & Title Separator', 'gpagespeed' ); ?></h3>
			<span class="gps-badge <?php echo \GPageSpeed\Search_Appearance::is_active() ? 'gps-badge--ok' : 'gps-badge--neutral'; ?>">
				<?php echo \GPageSpeed\Search_Appearance::is_active() ? esc_html__( 'Active', 'gpagespeed' ) : esc_html__( 'Inactive / Yielding', 'gpagespeed' ); ?>
			</span>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_seo_enabled"><?php esc_html_e( 'Enable Search Appearance & Technical SEO', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Manages document titles, meta descriptions, canonical URLs, robots directives, Open Graph, and Schema.org @graph JSON-LD.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_seo_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_enabled]" value="1" <?php checked( ! empty( $gps_opts['seo_enabled'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_seo_auto_yield"><?php esc_html_e( 'Auto-Yield to Dedicated SEO Plugins', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Automatically pauses head meta & JSON-LD if Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework is active to prevent duplicate tags.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_seo_auto_yield" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_auto_yield]" value="1" <?php checked( ! empty( $gps_opts['seo_auto_yield'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-field gps-mt-12">
			<label><?php esc_html_e( 'Title Separator Character', 'gpagespeed' ); ?></label>
			<div class="gps-sep-group">
				<?php foreach ( $gps_separators as $gps_s ) : ?>
					<label class="gps-sep-option">
						<input type="radio" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_separator]" value="<?php echo esc_attr( $gps_s ); ?>" <?php checked( $gps_sep, $gps_s ); ?>>
						<span><?php echo esc_html( $gps_s ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Homepage Snippet & Content Type Templates', 'gpagespeed' ); ?></h3>
		</div>

		<div
			class="gps-serp-preview gps-mb-16"
			id="gps-home-serp-preview"
			data-site-name="<?php echo esc_attr( html_entity_decode( $gps_site_name, ENT_QUOTES, 'UTF-8' ) ); ?>"
			data-tagline="<?php echo esc_attr( html_entity_decode( $gps_tagline, ENT_QUOTES, 'UTF-8' ) ); ?>"
		>
			<div class="gps-serp-eyebrow"><?php esc_html_e( 'Homepage Google Search Preview', 'gpagespeed' ); ?></div>
			<div class="gps-serp-url"><?php echo esc_html( trailingslashit( home_url( '/' ) ) ); ?></div>
			<div class="gps-serp-title" id="gps-home-serp-title"><?php echo esc_html( html_entity_decode( trim( $gps_serp_title ) ?: $gps_site_name, ENT_QUOTES, 'UTF-8' ) ); ?></div>
			<div class="gps-serp-desc" id="gps-home-serp-desc"><?php echo esc_html( html_entity_decode( trim( $gps_serp_desc ) ?: __( 'Set a clear homepage meta description below to control how your site appears in Google.', 'gpagespeed' ), ENT_QUOTES, 'UTF-8' ) ); ?></div>
		</div>

		<p class="gps-muted gps-mb-12">
			<?php esc_html_e( 'Smart tags:', 'gpagespeed' ); ?>
			<code>{site_title}</code> <code>{tagline}</code> <code>{separator}</code> <code>{title}</code> <code>{excerpt}</code> <code>{category}</code> <code>{author}</code> <code>{year}</code> <code>{archive_title}</code> <code>{archive_description}</code>
		</p>

		<div class="gps-grid-2">
			<div class="gps-field">
				<label for="gps_seo_home_title"><?php esc_html_e( 'Homepage Title Format', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_home_title" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_home_title]" value="<?php echo esc_attr( (string) $gps_opts['seo_home_title'] ); ?>" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_seo_home_description"><?php esc_html_e( 'Homepage Meta Description', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_home_description" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_home_description]" value="<?php echo esc_attr( (string) $gps_opts['seo_home_description'] ); ?>" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_seo_post_title"><?php esc_html_e( 'Single Post Title Format', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_post_title" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_post_title]" value="<?php echo esc_attr( (string) $gps_opts['seo_post_title'] ); ?>" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_seo_post_description"><?php esc_html_e( 'Single Post Description Format', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_post_description" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_post_description]" value="<?php echo esc_attr( (string) $gps_opts['seo_post_description'] ); ?>" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_seo_page_title"><?php esc_html_e( 'Page Title Format', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_page_title" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_page_title]" value="<?php echo esc_attr( (string) $gps_opts['seo_page_title'] ); ?>" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_seo_page_description"><?php esc_html_e( 'Page Description Format', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_page_description" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_page_description]" value="<?php echo esc_attr( (string) $gps_opts['seo_page_description'] ); ?>" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_seo_archive_title"><?php esc_html_e( 'Archive & Taxonomy Title Format', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_archive_title" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_archive_title]" value="<?php echo esc_attr( (string) $gps_opts['seo_archive_title'] ); ?>" class="gps-input">
			</div>
			<div class="gps-field">
				<label for="gps_seo_archive_description"><?php esc_html_e( 'Archive Description Format', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_archive_description" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_archive_description]" value="<?php echo esc_attr( (string) $gps_opts['seo_archive_description'] ); ?>" class="gps-input">
			</div>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Knowledge Graph, Schema.org @graph & Social Cards', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_seo_schema_enabled"><?php esc_html_e( 'Output Connected Schema.org @graph JSON-LD', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Outputs Organization/Person, WebSite (with SearchAction), WebPage, BlogPosting, and BreadcrumbList structured data.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_seo_schema_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_schema_enabled]" value="1" <?php checked( ! empty( $gps_opts['seo_schema_enabled'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-grid-3 gps-mt-12 gps-mb-16">
			<div class="gps-field">
				<label for="gps_seo_kg_type"><?php esc_html_e( 'Entity Type', 'gpagespeed' ); ?></label>
				<select id="gps_seo_kg_type" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_kg_type]" class="gps-select">
					<option value="Organization" <?php selected( (string) $gps_opts['seo_kg_type'], 'Organization' ); ?>><?php esc_html_e( 'Organization', 'gpagespeed' ); ?></option>
					<option value="Person" <?php selected( (string) $gps_opts['seo_kg_type'], 'Person' ); ?>><?php esc_html_e( 'Person', 'gpagespeed' ); ?></option>
				</select>
			</div>
			<div class="gps-field">
				<label for="gps_seo_kg_name"><?php esc_html_e( 'Organization / Person Name', 'gpagespeed' ); ?></label>
				<input type="text" id="gps_seo_kg_name" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_kg_name]" value="<?php echo esc_attr( (string) $gps_opts['seo_kg_name'] ); ?>" class="gps-input" placeholder="<?php echo esc_attr( $gps_site_name ); ?>">
			</div>
			<div class="gps-field">
				<label for="gps_seo_kg_logo"><?php esc_html_e( 'Logo URL (defaults to Theme Logo)', 'gpagespeed' ); ?></label>
				<input type="url" id="gps_seo_kg_logo" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_kg_logo]" value="<?php echo esc_attr( (string) $gps_opts['seo_kg_logo'] ); ?>" class="gps-input" placeholder="https://example.com/logo.png">
			</div>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_seo_open_graph"><?php esc_html_e( 'Open Graph Meta Tags (Facebook / LinkedIn / WhatsApp)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Generates og:title, og:description, og:url, og:type, og:image, and article timestamps.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_seo_open_graph" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_open_graph]" value="1" <?php checked( ! empty( $gps_opts['seo_open_graph'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_seo_twitter_cards"><?php esc_html_e( 'Twitter / X Summary Cards', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Outputs twitter:card (summary_large_image), twitter:title, twitter:description, and twitter:image.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_seo_twitter_cards" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_twitter_cards]" value="1" <?php checked( ! empty( $gps_opts['seo_twitter_cards'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-field gps-mt-12">
			<label for="gps_seo_default_social_image"><?php esc_html_e( 'Fallback Social Share Image URL (1200×630 recommended)', 'gpagespeed' ); ?></label>
			<input type="url" id="gps_seo_default_social_image" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_default_social_image]" value="<?php echo esc_attr( (string) $gps_opts['seo_default_social_image'] ); ?>" class="gps-input" placeholder="https://example.com/wp-content/uploads/social-share.jpg">
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Search Indexing Controls (Robots noindex)', 'gpagespeed' ); ?></h3>
		</div>
		<p class="gps-muted gps-mb-12"><?php esc_html_e( 'Check archive or content types you want to exclude from search engine indexing to avoid thin or duplicate content penalties.', 'gpagespeed' ); ?></p>

		<div class="gps-checklist">
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_noindex_search]" value="1" <?php checked( ! empty( $gps_opts['seo_noindex_search'] ) ); ?>>
				<span><?php esc_html_e( 'Noindex Search Results & 404 Pages (Recommended)', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_noindex_author]" value="1" <?php checked( ! empty( $gps_opts['seo_noindex_author'] ) ); ?>>
				<span><?php esc_html_e( 'Noindex Author Archives', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_noindex_date]" value="1" <?php checked( ! empty( $gps_opts['seo_noindex_date'] ) ); ?>>
				<span><?php esc_html_e( 'Noindex Date Archives', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_noindex_categories]" value="1" <?php checked( ! empty( $gps_opts['seo_noindex_categories'] ) ); ?>>
				<span><?php esc_html_e( 'Noindex Category Archives', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_noindex_tags]" value="1" <?php checked( ! empty( $gps_opts['seo_noindex_tags'] ) ); ?>>
				<span><?php esc_html_e( 'Noindex Tag Archives', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_post_noindex]" value="1" <?php checked( ! empty( $gps_opts['seo_post_noindex'] ) ); ?>>
				<span><?php esc_html_e( 'Noindex All Posts (Caution)', 'gpagespeed' ); ?></span>
			</label>
			<label class="gps-check-item">
				<input type="checkbox" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[seo_page_noindex]" value="1" <?php checked( ! empty( $gps_opts['seo_page_noindex'] ) ); ?>>
				<span><?php esc_html_e( 'Noindex All Pages (Caution)', 'gpagespeed' ); ?></span>
			</label>
		</div>
	</article>

	<div class="gps-form-footer">
		<button type="submit" class="gps-btn gps-btn-primary">
			<?php esc_html_e( 'Save Search Appearance Settings', 'gpagespeed' ); ?>
		</button>
	</div>
</form>
