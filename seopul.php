<?php
/**
 * Plugin Name: SEOPul
 * Plugin URI: https://seopul.com
 * Description: Integrate your WordPress site with SEOPul to automatically sync and update textlinks and auto guest posts. No coding required.
 * Version: 1.2.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: SEOPul
 * Author URI: https://seopul.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: seopul
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'SEOPUL_PLUGIN_VERSION', '1.2.0' );
define( 'SEOPUL_PLUGIN_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SEOPUL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

function seopul_plugin_asset_version() {
	return substr( md5( SEOPUL_PLUGIN_VERSION ), 0, 20 );
}

define( 'SEOPUL_PLUGIN_OPTION_KEY', 'seopul_plugin_settings' );
define( 'SEOPUL_PLUGIN_WEBHOOK_TOKEN_OPTION', 'seopul_plugin_webhook_token' );
define( 'SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION', 'seopul_plugin_webhook_log' );
define( 'SEOPUL_PLUGIN_WEBHOOK_LOG_MAX', 100 );
define( 'SEOPUL_PLUGIN_CACHE_GROUP', 'seopul_textlink' );
define( 'SEOPUL_PLUGIN_CACHE_TTL', 3600 );
define( 'SEOPUL_PLUGIN_DOCS_WP_INTEGRATION_URL', 'https://docs.seopul.com/publisher/domain-integration#-wordpress-integration--seopul-plugin' );

$seopul_plugin_env_file = SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/env.php';
if ( file_exists( $seopul_plugin_env_file ) ) {
	require_once $seopul_plugin_env_file;
}
if ( ! defined( 'SEOPUL_TEXTLINK_API_BASE_URL' ) ) {
	define( 'SEOPUL_TEXTLINK_API_BASE_URL', 'https://api.seopul.com' );
}
if ( ! defined( 'SEOPUL_GUESTPOST_API_BASE_URL' ) ) {
	define( 'SEOPUL_GUESTPOST_API_BASE_URL', 'https://api.seopul.com' );
}

require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-cache.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-api.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-logger.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-settings.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-placements.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-webhook.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-guestpost-remote.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-guestpost.php';
require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'includes/class-seopul-widget.php';

add_action( 'widgets_init', function() {
	register_widget( 'Seopul_Sidebar_Widget' );
} );

add_action( 'init', function() {
	load_plugin_textdomain( 'seopul', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );

add_action( 'plugins_loaded', array( 'Seopul_Webhook', 'init' ) );

add_action( 'plugins_loaded', array( 'Seopul_Guestpost', 'init' ) );

require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'public/class-seopul-public.php';
add_action( 'plugins_loaded', array( 'Seopul_Public', 'register_shortcode' ) );

if ( is_admin() ) {
	require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/class-seopul-admin.php';
	add_action( 'plugins_loaded', array( 'Seopul_Admin', 'init' ) );
} else {
	add_action( 'plugins_loaded', array( 'Seopul_Public', 'init' ) );
}

register_activation_hook( __FILE__, 'seopul_plugin_activate' );
register_deactivation_hook( __FILE__, 'seopul_plugin_deactivate' );

function seopul_plugin_activate() {
	$defaults = array(
		'domain_key'              => '',
		'placements'              => array(
			'top'        => false,
			'footer'     => false,
			'home'       => false,
			'body'       => false,
			'breadcrumb' => false,
			'sidebar'    => false,
		),
		'disable_cache'           => false,
		'enable_debug_logging'    => false,
		'guestpost_prefix'        => '',
		'guestpost_list_page_id'  => 0,
		'guestpost_cache_ttl'     => '15m',
		'guestpost_disable_cache' => false,
	);
	if ( false === get_option( SEOPUL_PLUGIN_OPTION_KEY ) ) {
		add_option( SEOPUL_PLUGIN_OPTION_KEY, $defaults );
	}

	Seopul_Guestpost::register_rewrites();
	flush_rewrite_rules();
}

function seopul_plugin_deactivate() {
	delete_transient( 'seopul_textlink_links' );
	delete_option( 'rewrite_rules' );
}
