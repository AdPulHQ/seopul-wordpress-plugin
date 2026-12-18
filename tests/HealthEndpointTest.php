<?php

declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/../' );
define( 'SEOPUL_PLUGIN_VERSION', '1.2.0' );
define( 'SEOPUL_PLUGIN_OPTION_KEY', 'seopul_plugin_settings' );
define( 'SEOPUL_TEXTLINK_API_BASE_URL', 'https://api.example.test' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );

$GLOBALS['__wp_options']        = array();
$GLOBALS['__wp_transients']     = array();
$GLOBALS['__wp_remote_handler'] = null;

if ( ! class_exists( 'WP_Error' ) ) {
	class WP_Error {
		private $code;
		private $message;
		private $data;

		public function __construct( $code = '', $message = '', $data = '' ) {
			$this->code    = $code;
			$this->message = $message;
			$this->data    = $data;
		}

		public function get_error_code() {
			return $this->code;
		}

		public function get_error_message() {
			return $this->message;
		}

		public function get_error_data() {
			return $this->data;
		}
	}
}

if ( ! class_exists( 'WP_Widget' ) ) {
	class WP_Widget {
		public function __construct( $id_base = '', $name = '', $widget_options = array() ) {}
		public function get_field_id( $field_name ) { return 'widget-' . $field_name; }
		public function get_field_name( $field_name ) { return 'widget[' . $field_name . ']'; }
	}
}

function get_option( $option, $default = false ) {
	return array_key_exists( $option, $GLOBALS['__wp_options'] ) ? $GLOBALS['__wp_options'][ $option ] : $default;
}

function get_transient( $transient ) {
	return array_key_exists( $transient, $GLOBALS['__wp_transients'] ) ? $GLOBALS['__wp_transients'][ $transient ] : false;
}

function set_transient( $transient, $value, $expiration = 0 ) {
	$GLOBALS['__wp_transients'][ $transient ] = $value;
	return true;
}

function delete_transient( $transient ) {
	unset( $GLOBALS['__wp_transients'][ $transient ] );
	return true;
}

function apply_filters( $tag, $value ) {
	return $value;
}

function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}

function home_url( $path = '' ) {
	return 'https://example.test/' . ltrim( (string) $path, '/' );
}

function wp_unslash( $value ) {
	return is_string( $value ) ? stripslashes( $value ) : $value;
}

function trailingslashit( $string ) {
	return rtrim( (string) $string, '/\\' ) . '/';
}

function __( $text, $domain = 'default' ) {
	return $text;
}

function is_wp_error( $thing ) {
	return $thing instanceof WP_Error;
}

function wp_remote_get( $url, $args = array() ) {
	if ( is_callable( $GLOBALS['__wp_remote_handler'] ) ) {
		return call_user_func( $GLOBALS['__wp_remote_handler'], $url, $args );
	}
	return new WP_Error( 'http_request_failed', 'Stubbed network failure' );
}

function wp_remote_retrieve_response_code( $response ) {
	return is_array( $response ) && isset( $response['response']['code'] ) ? (int) $response['response']['code'] : 0;
}

function wp_remote_retrieve_body( $response ) {
	return is_array( $response ) && isset( $response['body'] ) ? (string) $response['body'] : '';
}

function wp_json_encode( $data, $options = 0, $depth = 512 ) {
	return json_encode( $data, $options, $depth );
}

require_once __DIR__ . '/../includes/class-seopul-settings.php';
require_once __DIR__ . '/../includes/class-seopul-cache.php';
require_once __DIR__ . '/../includes/class-seopul-api.php';
require_once __DIR__ . '/../includes/class-seopul-guestpost.php';
require_once __DIR__ . '/../includes/class-seopul-widget.php';

$passed = 0;
$failed = 0;

function assert_same( $expected, $actual, string $label ): void {
	global $passed, $failed;
	if ( $expected === $actual ) {
		$passed++;
		echo "[PASS] {$label}\n";
		return;
	}
	$failed++;
	echo "[FAIL] {$label}\n";
	echo "  Expected: " . var_export( $expected, true ) . "\n";
	echo "  Actual:   " . var_export( $actual, true ) . "\n";
}

function reset_state( array $settings ): void {
	$GLOBALS['__wp_options']        = array( SEOPUL_PLUGIN_OPTION_KEY => $settings );
	$GLOBALS['__wp_transients']     = array();
	$GLOBALS['__wp_remote_handler'] = null;
}

reset_state(
	array(
		'domain_key'       => 'secret-key-123',
		'guestpost_prefix' => 'guest-posts',
	)
);

$res = Seopul_Guestpost::resolve_health_response( '/guest-posts/_seopul/health', 'secret-key-123' );
assert_same( 200, $res['status'], 'Legacy prefix: valid X-Domain-Key returns 200' );
assert_same( 'application/json', $res['headers']['Content-Type'], '200 response sets Content-Type: application/json' );
assert_same( 'no-store', $res['headers']['Cache-Control'], '200 response sets Cache-Control: no-store' );
assert_same(
	array(
		'status'       => 'ok',
		'plugin'       => 'wordpress',
		'version'      => '1.2.0',
		'prefix_path'  => '/guest-posts',
		'capabilities' => array( 'guest_post', 'textlink', 'webhook' ),
	),
	$res['body'],
	'200 response body matches exact schema including capabilities'
);

$res_slash = Seopul_Guestpost::resolve_health_response( '/guest-posts/_seopul/health/', 'secret-key-123' );
assert_same( 200, $res_slash['status'], 'Trailing slash returns 200 directly without redirect' );
assert_same( '/guest-posts', $res_slash['body']['prefix_path'], 'Trailing slash response normalizes prefix_path without trailing slash' );

$res_missing = Seopul_Guestpost::resolve_health_response( '/guest-posts/_seopul/health', '' );
assert_same( 401, $res_missing['status'], 'Missing X-Domain-Key returns 401' );
assert_same( 'application/json', $res_missing['headers']['Content-Type'], '401 sets Content-Type: application/json' );
assert_same( 'no-store', $res_missing['headers']['Cache-Control'], '401 sets Cache-Control: no-store' );
assert_same( array( 'error' => 'Unauthorized' ), $res_missing['body'], '401 missing key returns exact {"error":"Unauthorized"} with no leakage' );

$res_wrong = Seopul_Guestpost::resolve_health_response( '/guest-posts/_seopul/health', 'wrong-key' );
assert_same( 401, $res_wrong['status'], 'Wrong X-Domain-Key returns 401' );
assert_same( array( 'error' => 'Unauthorized' ), $res_wrong['body'], '401 wrong key returns exact {"error":"Unauthorized"}' );

reset_state(
	array(
		'domain_key'       => 'key-alpha,key-beta',
		'guestpost_prefix' => array(
			'key-alpha' => 'articles',
			'key-beta'  => '/news/',
		),
	)
);

$res_alpha = Seopul_Guestpost::resolve_health_response( '/articles/_seopul/health', 'key-alpha' );
assert_same( 200, $res_alpha['status'], 'Multi-key: matching key-alpha for /articles returns 200' );
assert_same( '/articles', $res_alpha['body']['prefix_path'], 'Multi-key: /articles prefix_path is /articles' );
assert_same( array( 'guest_post', 'textlink', 'webhook' ), $res_alpha['body']['capabilities'], 'Multi-key: capabilities include guest_post, textlink, and webhook' );

$res_cross = Seopul_Guestpost::resolve_health_response( '/articles/_seopul/health', 'key-beta' );
assert_same( 401, $res_cross['status'], 'Multi-key: mismatched key-beta on /articles returns 401' );

$res_beta = Seopul_Guestpost::resolve_health_response( '/news/_seopul/health/', 'key-beta' );
assert_same( 200, $res_beta['status'], 'Multi-key: matching key-beta for /news/ with trailing slash returns 200' );
assert_same( '/news', $res_beta['body']['prefix_path'], 'Multi-key: /news prefix_path is /news' );

$res_subdir = Seopul_Guestpost::resolve_health_response( '/blog/articles/_seopul/health', 'key-alpha', 'https://example.test/blog/' );
assert_same( 200, $res_subdir['status'], 'Subdirectory install strips home_path before matching' );
assert_same( '/articles', $res_subdir['body']['prefix_path'], 'Subdirectory install returns normalized prefix_path' );

assert_same( null, Seopul_Guestpost::resolve_health_response( '/other/_seopul/health', 'key-alpha' ), 'Unconfigured prefix returns null (passthrough)' );
assert_same( null, Seopul_Guestpost::resolve_health_response( '/articles/some-post', 'key-alpha' ), 'Regular guestpost slug returns null (passthrough)' );
assert_same( null, Seopul_Guestpost::resolve_health_response( '/articles/_seopul/health', 'key-alpha', null, 'POST' ), 'Non-GET method returns null (passthrough)' );

$domain_key = 'textlink-key-1';
$key_hash   = md5( $domain_key );
$cache_key  = 'seopul_textlink_links_' . $key_hash;
$lock_key   = 'seopul_textlink_links_lock_' . $key_hash;

$stale_payload = array(
	'__swr_expires' => time() - 30,
	'data'          => array(
		'data'    => array(
			'custom_footer_slot' => '<a href="https://seopul.com">SEOPul</a>',
		),
		'aliases' => array(
			'text_footer' => 'custom_footer_slot',
		),
	),
);

reset_state(
	array(
		'domain_key'    => $domain_key,
		'disable_cache' => false,
	)
);
$GLOBALS['__wp_transients'][ $cache_key ] = $stale_payload;
$GLOBALS['__wp_transients'][ $lock_key ]  = time();

$stale_locked = Seopul_Api::get_textlinks( $domain_key, true );
assert_same( true, $stale_locked['success'], 'Stale fallback (locked): returns success=true' );
assert_same(
	array( 'custom_footer_slot' => '<a href="https://seopul.com">SEOPul</a>' ),
	$stale_locked['data'],
	'Stale fallback (locked): returns stale data'
);
assert_same(
	array( 'text_footer' => 'custom_footer_slot' ),
	$stale_locked['aliases'],
	'Stale fallback (locked): preserves aliases key'
);

reset_state(
	array(
		'domain_key'    => $domain_key,
		'disable_cache' => false,
	)
);
$GLOBALS['__wp_transients'][ $cache_key ] = $stale_payload;
$GLOBALS['__wp_remote_handler']           = function () {
	return new WP_Error( 'http_request_failed', 'Upstream timeout' );
};

$stale_upstream_err = Seopul_Api::get_textlinks( $domain_key, true );
assert_same( true, $stale_upstream_err['success'], 'Stale fallback (upstream error): returns success=true' );
assert_same(
	array( 'custom_footer_slot' => '<a href="https://seopul.com">SEOPul</a>' ),
	$stale_upstream_err['data'],
	'Stale fallback (upstream error): returns stale data'
);
assert_same(
	array( 'text_footer' => 'custom_footer_slot' ),
	$stale_upstream_err['aliases'],
	'Stale fallback (upstream error): preserves aliases key'
);

assert_same( true, class_exists( 'Seopul_Sidebar_Widget' ), 'Seopul_Sidebar_Widget class is defined and loadable' );

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit( $failed > 0 ? 1 : 0 );
