<?php
/**
 * Uninstall routine for GPageSpeed.
 *
 * Removes plugin options, scheduled events, .htaccess markers, and generated
 * minified/combined assets when the plugin is deleted via WordPress Admin.
 *
 * @package GPageSpeed
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

define( 'GPAGESPEED_DIR', plugin_dir_path( __FILE__ ) );

require_once GPAGESPEED_DIR . 'includes/class-htaccess.php';
require_once GPAGESPEED_DIR . 'includes/class-assets-store.php';

// Remove .htaccess blocks managed by GPageSpeed.
\GPageSpeed\Htaccess::remove_all_blocks();

// Clear generated minified/combined CSS & JS files.
\GPageSpeed\Assets_Store::purge_all( true );

// Clear scheduled cron hooks.
wp_clear_scheduled_hook( 'gpagespeed_db_maintenance_cron' );
wp_clear_scheduled_hook( 'gpagespeed_assets_gc_cron' );
wp_clear_scheduled_hook( 'gpagespeed_monitor_cron' );
wp_clear_scheduled_hook( 'gpagespeed_weekly_digest_cron' );

// Delete plugin options.
delete_option( 'gpagespeed_options' );
delete_option( 'gpagespeed_pagespeed_history' );
delete_option( 'gpagespeed_alert_log' );
delete_option( 'gpagespeed_last_db_cleanup' );
delete_option( 'gpagespeed_gsc_tokens' );
delete_option( 'gpagespeed_gsc_stats_cache' );

// Clean up attachment & post SEO meta keys.
delete_metadata( 'post', 0, '_gpagespeed_optimized', '', true );
delete_metadata( 'post', 0, '_gpagespeed_webp_generated', '', true );
delete_metadata( 'post', 0, '_gpagespeed_seo_title', '', true );
delete_metadata( 'post', 0, '_gpagespeed_seo_desc', '', true );
delete_metadata( 'post', 0, '_gpagespeed_seo_canonical', '', true );
delete_metadata( 'post', 0, '_gpagespeed_seo_noindex', '', true );
delete_metadata( 'post', 0, '_gpagespeed_seo_nofollow', '', true );
