<?php
/**
 * Plugin Name:       GPageSpeed
 * Plugin URI:        https://github.com/arramuse-lab/GPageSpeed
 * Description:       Search Engine Optimizations Assistant - Lightweight Your Website WordPress speed optimization plugin for Core Web Vitals, Google PageSpeed Insights, frontend minification, media optimization, and database hygiene , zero caching conflicts, for better rangking and make your website first page at Search Engine.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Komara
 * Author URI:        https://github.com/arramuse-lab/GPageSpeed
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gpagespeed
 * Domain Path:       /languages
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

define( 'GPAGESPEED_VERSION', '1.0.0' );
define( 'GPAGESPEED_FILE', __FILE__ );
define( 'GPAGESPEED_DIR', plugin_dir_path( __FILE__ ) );
define( 'GPAGESPEED_URL', plugin_dir_url( __FILE__ ) );
define( 'GPAGESPEED_BASENAME', plugin_basename( __FILE__ ) );
define( 'GPAGESPEED_OPTION_KEY', 'gpagespeed_options' );
define( 'GPAGESPEED_HISTORY_KEY', 'gpagespeed_pagespeed_history' );
define( 'GPAGESPEED_ALERTS_KEY', 'gpagespeed_alert_log' );

/**
 * PSR-4 style autoloader for GPageSpeed\ classes inside includes/.
 */
spl_autoload_register(
	static function ( $class_name ) {
		if ( ! is_string( $class_name ) ) {
			return;
		}

		$prefix = 'GPageSpeed\\';

		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$relative = substr( $class_name, strlen( $prefix ) );
		$slug     = strtolower( str_replace( array( '\\', '_' ), array( '/', '-' ), $relative ) );
		$file     = GPAGESPEED_DIR . 'includes/class-' . $slug . '.php';

		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

/**
 * Activation routine: seed defaults without overwriting existing settings.
 */
function activate() {
	if ( false === get_option( GPAGESPEED_OPTION_KEY, false ) ) {
		add_option( GPAGESPEED_OPTION_KEY, Options::defaults(), '', 'no' );
	}

	Assets_Store::ensure_dir();
}

/**
 * Deactivation routine: unschedule plugin cron hooks.
 */
function deactivate() {
	wp_clear_scheduled_hook( 'gpagespeed_db_maintenance_cron' );
	wp_clear_scheduled_hook( 'gpagespeed_assets_gc_cron' );
	wp_clear_scheduled_hook( 'gpagespeed_monitor_cron' );
	wp_clear_scheduled_hook( 'gpagespeed_weekly_digest_cron' );
}

register_activation_hook( __FILE__, __NAMESPACE__ . '\\activate' );
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\deactivate' );

/**
 * Load translations at the proper WordPress `init` lifecycle hook (WP 6.7+ compliant).
 */
function load_textdomain() {
	load_plugin_textdomain( 'gpagespeed', false, dirname( GPAGESPEED_BASENAME ) . '/languages' );
}

add_action( 'init', __NAMESPACE__ . '\\load_textdomain' );

/**
 * Boot the plugin once WordPress plugins are loaded.
 */
function boot() {
	Plugin::instance()->init();
}

add_action( 'plugins_loaded', __NAMESPACE__ . '\\boot' );
