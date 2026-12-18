<?php

declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/../' );
define( 'SEOPUL_PLUGIN_VERSION', '1.2.0' );
define( 'SEOPUL_PLUGIN_OPTION_KEY', 'seopul_plugin_settings' );
define( 'SEOPUL_PLUGIN_WEBHOOK_TOKEN_OPTION', 'seopul_plugin_webhook_token' );
define( 'SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION', 'seopul_plugin_webhook_log' );
define( 'SEOPUL_PLUGIN_WEBHOOK_LOG_MAX', 100 );
define( 'SEOPUL_TEXTLINK_API_BASE_URL', 'https://api.example.test' );
define( 'SEOPUL_GUESTPOST_API_BASE_URL', 'https://gp-api.example.test' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );

$GLOBALS['__wp_options']        = array();
$GLOBALS['__wp_transients']     = array();
$GLOBALS['__wp_remote_handler'] = null;
$GLOBALS['__wp_actions']        = array();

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

if ( ! class_exists( 'WP_REST_Server' ) ) {
	class WP_REST_Server {
		const CREATABLE = 'POST';
	}
}

if ( ! class_exists( 'WP_REST_Request' ) ) {
	class WP_REST_Request {
		private $method;
		private $body;
		private $headers;

		public function __construct( $method = 'POST', $body = '', array $headers = array() ) {
			$this->method  = strtoupper( (string) $method );
			$this->body    = (string) $body;
			$this->headers = array();
			foreach ( $headers as $key => $val ) {
				$this->headers[ strtolower( (string) $key ) ] = (string) $val;
			}
		}

		public function get_method() {
			return $this->method;
		}

		public function get_body() {
			return $this->body;
		}

		public function get_header( $key ) {
			$normalized = strtolower( (string) $key );
			if ( isset( $this->headers[ $normalized ] ) ) {
				return $this->headers[ $normalized ];
			}
			$alt = str_replace( '_', '-', $normalized );
			if ( isset( $this->headers[ $alt ] ) ) {
				return $this->headers[ $alt ];
			}
			return null;
		}
	}
}

if ( ! class_exists( 'WP_REST_Response' ) ) {
	class WP_REST_Response {
		private $data;
		private $status;
		private $headers = array();

		public function __construct( $data = null, $status = 200, array $headers = array() ) {
			$this->data    = $data;
			$this->status  = (int) $status;
			$this->headers = $headers;
		}

		public function header( $key, $value ) {
			$this->headers[ (string) $key ] = (string) $value;
		}

		public function get_data() {
			return $this->data;
		}

		public function get_status() {
			return $this->status;
		}

		public function get_headers() {
			return $this->headers;
		}
	}
}

function get_option( $option, $default = false ) {
	return array_key_exists( $option, $GLOBALS['__wp_options'] ) ? $GLOBALS['__wp_options'][ $option ] : $default;
}

function update_option( $option, $value, $autoload = null ) {
	$GLOBALS['__wp_options'][ $option ] = $value;
	return true;
}

function delete_option( $option ) {
	unset( $GLOBALS['__wp_options'][ $option ] );
	return true;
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

function add_action( $hook_name, $callback, $priority = 10, $accepted_args = 1 ) {
	if ( ! isset( $GLOBALS['__wp_actions'][ $hook_name ] ) ) {
		$GLOBALS['__wp_actions'][ $hook_name ] = array();
	}
	$GLOBALS['__wp_actions'][ $hook_name ][] = $callback;
	return true;
}

function do_action( $hook_name, ...$args ) {
	if ( empty( $GLOBALS['__wp_actions'][ $hook_name ] ) ) {
		return;
	}
	foreach ( $GLOBALS['__wp_actions'][ $hook_name ] as $callback ) {
		call_user_func_array( $callback, $args );
	}
}

function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}

function home_url( $path = '' ) {
	return 'https://example.test/' . ltrim( (string) $path, '/' );
}

function rest_url( $path = '' ) {
	return 'https://example.test/wp-json/' . ltrim( (string) $path, '/' );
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

function current_time( $type, $gmt = 0 ) {
	return '2026-12-14 09:00:00';
}

require_once __DIR__ . '/../includes/class-seopul-settings.php';
require_once __DIR__ . '/../includes/class-seopul-cache.php';
require_once __DIR__ . '/../includes/class-seopul-api.php';
require_once __DIR__ . '/../includes/class-seopul-logger.php';
require_once __DIR__ . '/../includes/class-seopul-guestpost-remote.php';
require_once __DIR__ . '/../includes/class-seopul-guestpost.php';
require_once __DIR__ . '/../includes/class-seopul-webhook.php';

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

function reset_state( array $settings = array(), string $webhook_token = 'secret-webhook-token-32hex' ): void {
	$default_settings = array(
		'domain_key'       => 'domain-key-1',
		'guestpost_prefix' => 'gposts',
	);
	$GLOBALS['__wp_options'] = array(
		SEOPUL_PLUGIN_OPTION_KEY           => array_merge( $default_settings, $settings ),
		SEOPUL_PLUGIN_WEBHOOK_TOKEN_OPTION => $webhook_token,
	);
	$GLOBALS['__wp_transients']     = array();
	$GLOBALS['__wp_remote_handler'] = null;
	$GLOBALS['__wp_actions']        = array();
	unset( $_SERVER['HTTP_X_TOKEN'], $_SERVER['REDIRECT_HTTP_X_TOKEN'], $_SERVER['HTTP_X_DOMAIN_KEY'], $_SERVER['REDIRECT_HTTP_X_DOMAIN_KEY'] );
}

function seed_both_caches( string $domain_key = 'domain-key-1', int $gp_version = 1 ): array {
	$tl_hash = md5( $domain_key );
	$tl_key  = 'seopul_textlink_links_' . $tl_hash;
	$tl_lock = 'seopul_textlink_links_lock_' . $tl_hash;

	$GLOBALS['__wp_transients'][ $tl_key ]  = array(
		'__swr_expires' => time() + 600,
		'data'          => array(
			'data'    => array( 'text_footer' => '<a href="https://example.test">Link</a>' ),
			'aliases' => array(),
		),
	);
	$GLOBALS['__wp_transients'][ $tl_lock ] = time();
	$GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ] = $gp_version;

	return array( $tl_key, $tl_lock );
}

reset_state( array(), '' );
$res_405_get = Seopul_Webhook::process_request( '', '', 'GET' );
assert_same( 405, $res_405_get['status'], 'process_request: GET returns 405' );
assert_same( 'POST', $res_405_get['headers']['Allow'], '405 sets Allow: POST header' );
assert_same( 'application/json; charset=utf-8', $res_405_get['headers']['Content-Type'], '405 sets Content-Type header' );
assert_same( 'no-store', $res_405_get['headers']['Cache-Control'], '405 sets Cache-Control: no-store' );
assert_same(
	array( 'ok' => false, 'success' => false, 'error' => 'Method Not Allowed' ),
	$res_405_get['body'],
	'405 returns exact wire JSON body'
);

$res_405_put = Seopul_Webhook::process_request( '{}', 'any', 'PUT' );
assert_same( 405, $res_405_put['status'], 'process_request: PUT returns 405' );

reset_state( array(), '' );
list( $tl_key, $tl_lock ) = seed_both_caches( 'domain-key-1', 3 );
$res_403 = Seopul_Webhook::process_request( '{"type":"gp","action":"create"}', 'any-token', 'POST' );
assert_same( 403, $res_403['status'], 'Empty configured token returns 403' );
assert_same( 'application/json; charset=utf-8', $res_403['headers']['Content-Type'], '403 sets Content-Type header' );
assert_same( 'no-store', $res_403['headers']['Cache-Control'], '403 sets Cache-Control: no-store' );
assert_same(
	array( 'ok' => false, 'success' => false, 'error' => 'Webhook not configured' ),
	$res_403['body'],
	'403 returns exact wire JSON body'
);
assert_same( true, isset( $GLOBALS['__wp_transients'][ $tl_key ] ), '403 does not clear textlink cache' );
assert_same( 3, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], '403 does not bump GP cache version' );

reset_state( array(), 'super-secret-token-xyz' );
$res_401_missing = Seopul_Webhook::process_request( '{"type":"testing","action":"testing"}', '', 'POST' );
assert_same( 401, $res_401_missing['status'], 'Missing X-Token returns 401' );
assert_same( 'no-store', $res_401_missing['headers']['Cache-Control'], '401 sets Cache-Control: no-store' );
assert_same(
	array( 'ok' => false, 'success' => false, 'error' => 'Unauthorized' ),
	$res_401_missing['body'],
	'401 missing token returns exact wire JSON body'
);

$res_401_wrong = Seopul_Webhook::process_request( '{"type":"testing","action":"testing"}', 'wrong-token', 'POST' );
assert_same( 401, $res_401_wrong['status'], 'Wrong X-Token returns 401' );
assert_same( false, strpos( json_encode( $res_401_wrong ), 'super-secret-token-xyz' ), '401 does not leak stored token' );

reset_state( array(), 'tok-413' );
$oversized = str_repeat( 'a', Seopul_Webhook::MAX_BODY_BYTES + 1 );
$res_413   = Seopul_Webhook::process_request( $oversized, 'tok-413', 'POST' );
assert_same( 413, $res_413['status'], '65537-byte payload returns 413' );
assert_same( 'no-store', $res_413['headers']['Cache-Control'], '413 sets Cache-Control: no-store' );
assert_same(
	array( 'ok' => false, 'success' => false, 'error' => 'Payload too large' ),
	$res_413['body'],
	'413 returns exact wire JSON body'
);

$prefix_json   = '{"type":"testing","action":"testing","pad":"';
$suffix_json   = '"}';
$exact_padding = str_repeat( 'x', Seopul_Webhook::MAX_BODY_BYTES - strlen( $prefix_json ) - strlen( $suffix_json ) );
$exact_64k     = $prefix_json . $exact_padding . $suffix_json;
assert_same( Seopul_Webhook::MAX_BODY_BYTES, strlen( $exact_64k ), 'Exact 64 KiB fixture length is 65536 bytes' );
$res_exact_64k = Seopul_Webhook::process_request( $exact_64k, 'tok-413', 'POST' );
assert_same( 200, $res_exact_64k['status'], 'Exact 65536-byte JSON object succeeds with 200' );

reset_state( array(), 'tok-400' );
foreach ( array(
	'empty string'  => '',
	'whitespace'    => '   ',
	'malformed'     => '{broken',
	'empty array'   => '[]',
	'array'         => '[1,2,3]',
	'string'        => '"hello"',
	'number'        => '123',
	'boolean'       => 'true',
	'null literal'  => 'null',
) as $case_name => $bad_body ) {
	$res_400 = Seopul_Webhook::process_request( $bad_body, 'tok-400', 'POST' );
	assert_same( 400, $res_400['status'], "400 invalid JSON ({$case_name}) returns 400" );
	assert_same( 'no-store', $res_400['headers']['Cache-Control'], "400 ({$case_name}) sets Cache-Control: no-store" );
	assert_same(
		array( 'ok' => false, 'success' => false, 'error' => 'Invalid JSON payload' ),
		$res_400['body'],
		"400 ({$case_name}) returns exact wire JSON body"
	);
}

reset_state( array(), 'tok-200' );
$res_empty_obj = Seopul_Webhook::process_request( '{}', 'tok-200', 'POST' );
assert_same( 200, $res_empty_obj['status'], 'Empty JSON object {} returns 200' );
assert_same(
	array(
		'ok'          => true,
		'success'     => true,
		'type'        => '',
		'action'      => '',
		'scope'       => 'none',
		'invalidated' => false,
		'message'     => 'Webhook received.',
	),
	$res_empty_obj['body'],
	'Empty JSON object {} returns scope=none, invalidated=false'
);

reset_state( array(), 'tok-gp' );
list( $tl_key, $tl_lock ) = seed_both_caches( 'domain-key-1', 1 );
$fired_hooks = array();
add_action( 'seopul_webhook_received', function () use ( &$fired_hooks ) { $fired_hooks[] = 'received'; } );
add_action( 'seopul_webhook_gp', function () use ( &$fired_hooks ) { $fired_hooks[] = 'gp'; } );
add_action( 'seopul_webhook_textlink', function () use ( &$fired_hooks ) { $fired_hooks[] = 'textlink'; } );

$gp_rejected_body = json_encode(
	array(
		'domain'       => 'example.test',
		'type'         => ' GP ',
		'target_url'   => 'https://example.test/gposts/post-1',
		'order_number' => 'ORD-1',
		'action'       => ' REJECTED ',
		'timestamp'    => '2026-12-14 09:00:00',
	)
);
$res_gp = Seopul_Webhook::process_request( $gp_rejected_body, 'tok-gp', 'POST' );
assert_same( 200, $res_gp['status'], 'GP rejected webhook returns 200' );
assert_same( 'application/json; charset=utf-8', $res_gp['headers']['Content-Type'], '200 sets Content-Type header' );
assert_same( 'no-store', $res_gp['headers']['Cache-Control'], '200 sets Cache-Control: no-store' );
assert_same(
	array(
		'ok'          => true,
		'success'     => true,
		'type'        => 'gp',
		'action'      => 'rejected',
		'scope'       => 'gp',
		'invalidated' => true,
		'message'     => 'Webhook received.',
	),
	$res_gp['body'],
	'GP rejected webhook returns normalized type/action and scope=gp, invalidated=true'
);
assert_same( 2, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'GP rejected webhook bumps GP cache version' );
assert_same( true, isset( $GLOBALS['__wp_transients'][ $tl_key ] ), 'GP rejected webhook leaves Textlink transient intact' );
assert_same( true, isset( $GLOBALS['__wp_transients'][ $tl_lock ] ), 'GP rejected webhook leaves Textlink lock intact' );
assert_same( array( 'received', 'gp' ), $fired_hooks, 'GP webhook fires received and gp hooks only' );

$res_gp_legacy = Seopul_Webhook::process_request( '{"type":"gp","action":"rejected_gp_content"}', 'tok-gp', 'POST' );
assert_same( true, $res_gp_legacy['body']['invalidated'], 'Legacy rejected_gp_content action still invalidates GP cache' );
assert_same( 3, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'Legacy rejected_gp_content bumps GP cache version' );

reset_state( array(), 'tok-tl' );
list( $tl_key, $tl_lock ) = seed_both_caches( 'domain-key-1', 5 );
$fired_hooks = array();
add_action( 'seopul_webhook_received', function () use ( &$fired_hooks ) { $fired_hooks[] = 'received'; } );
add_action( 'seopul_webhook_gp', function () use ( &$fired_hooks ) { $fired_hooks[] = 'gp'; } );
add_action( 'seopul_webhook_textlink', function () use ( &$fired_hooks ) { $fired_hooks[] = 'textlink'; } );

$res_tl = Seopul_Webhook::process_request( '{"type":"textlink","action":"create"}', 'tok-tl', 'POST' );
assert_same( 200, $res_tl['status'], 'Textlink create webhook returns 200' );
assert_same(
	array(
		'ok'          => true,
		'success'     => true,
		'type'        => 'textlink',
		'action'      => 'create',
		'scope'       => 'textlink',
		'invalidated' => true,
		'message'     => 'Webhook received.',
	),
	$res_tl['body'],
	'Textlink create webhook returns scope=textlink, invalidated=true'
);
assert_same( false, isset( $GLOBALS['__wp_transients'][ $tl_key ] ), 'Textlink create webhook deletes Textlink transient' );
assert_same( false, isset( $GLOBALS['__wp_transients'][ $tl_lock ] ), 'Textlink create webhook deletes Textlink lock' );
assert_same( 5, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'Textlink webhook leaves GP cache version untouched' );
assert_same( array( 'received', 'textlink' ), $fired_hooks, 'Textlink webhook fires received and textlink hooks only' );

$canonical_actions = array( 'create', 'update', 'delete', 'renew', 'expire', 'schedule', 'cancelled', 'rejected', 'end_time', 'start_time', 'rejected_gp_content' );
foreach ( $canonical_actions as $canonical_action ) {
	$res_act = Seopul_Webhook::process_request( json_encode( array( 'type' => 'gp', 'action' => $canonical_action ) ), 'tok-tl', 'POST' );
	assert_same( true, $res_act['body']['invalidated'], "Canonical action '{$canonical_action}' invalidates GP cache" );
}

reset_state( array(), 'tok-noop' );
list( $tl_key, $tl_lock ) = seed_both_caches( 'domain-key-1', 7 );

$res_test = Seopul_Webhook::process_request( '{"type":"testing","action":"testing"}', 'tok-noop', 'POST' );
assert_same( 200, $res_test['status'], 'Testing webhook returns 200' );
assert_same(
	array(
		'ok'          => true,
		'success'     => true,
		'type'        => 'testing',
		'action'      => 'testing',
		'scope'       => 'none',
		'invalidated' => false,
		'message'     => 'Webhook received.',
	),
	$res_test['body'],
	'Testing webhook returns scope=none, invalidated=false'
);
assert_same( true, isset( $GLOBALS['__wp_transients'][ $tl_key ] ), 'Testing webhook preserves Textlink cache' );
assert_same( 7, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'Testing webhook preserves GP cache version' );

$res_gp_test = Seopul_Webhook::process_request( '{"type":"gp","action":"testing"}', 'tok-noop', 'POST' );
assert_same( false, $res_gp_test['body']['invalidated'], 'type=gp action=testing is a no-op' );
assert_same( 7, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'type=gp action=testing leaves GP version intact' );

reset_state( array(), 'tok-rest' );
seed_both_caches( 'domain-key-1', 1 );

$req_rest = new WP_REST_Request(
	'POST',
	'{"type":"gp","action":"rejected"}',
	array( 'x_token' => 'tok-rest' )
);
$resp_rest = Seopul_Webhook::handle( $req_rest );
assert_same( 200, $resp_rest->get_status(), 'WP_REST_Request handle() with x_token returns 200' );
assert_same( 'no-store', $resp_rest->get_headers()['Cache-Control'], 'WP_REST_Response includes Cache-Control: no-store' );
assert_same( 'application/json; charset=utf-8', $resp_rest->get_headers()['Content-Type'], 'WP_REST_Response includes Content-Type' );
assert_same( 'gp', $resp_rest->get_data()['scope'], 'WP_REST_Response returns unified scope=gp' );
assert_same( true, $resp_rest->get_data()['invalidated'], 'WP_REST_Response returns invalidated=true' );
assert_same( 2, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'WP_REST_Request handle() bumps GP version' );

$_SERVER['REDIRECT_HTTP_X_TOKEN'] = 'tok-rest';
$req_rest_cgi = new WP_REST_Request( 'POST', '{"type":"testing","action":"testing"}', array() );
$resp_rest_cgi = Seopul_Webhook::handle( $req_rest_cgi );
assert_same( 200, $resp_rest_cgi->get_status(), 'WP_REST_Request handle() falls back to REDIRECT_HTTP_X_TOKEN' );
unset( $_SERVER['REDIRECT_HTTP_X_TOKEN'] );

$req_rest_trimmed = new WP_REST_Request(
	'POST',
	'{"type":"testing","action":"testing"}',
	array( 'x_token' => '  tok-rest  ' )
);
$resp_rest_trimmed = Seopul_Webhook::handle( $req_rest_trimmed );
assert_same( 200, $resp_rest_trimmed->get_status(), 'WP_REST_Request handle() trims whitespace-padded x_token header' );

$resp_rest_401 = Seopul_Webhook::handle( new WP_REST_Request( 'POST', '{}', array( 'x-token' => 'bad' ) ) );
assert_same( 401, $resp_rest_401->get_status(), 'WP_REST_Request handle() returns 401 on wrong X-Token' );

reset_state(
	array(
		'domain_key'       => 'key-alpha,key-beta',
		'guestpost_prefix' => array(
			'key-alpha' => 'articles',
			'key-beta'  => '/news/',
		),
	),
	'tok-prefix'
);
seed_both_caches( 'key-alpha', 1 );

$res_prefix = Seopul_Guestpost::resolve_webhook_response(
	'/articles/_seopul/webhook',
	'tok-prefix',
	'{"type":"gp","action":"rejected"}',
	null,
	'POST'
);
assert_same( 200, $res_prefix['status'], 'Prefix route /articles/_seopul/webhook returns 200' );
assert_same( 'gp', $res_prefix['body']['scope'], 'Prefix route returns scope=gp' );
assert_same( true, $res_prefix['body']['invalidated'], 'Prefix route invalidates GP cache' );
assert_same( 2, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'Prefix route bumps GP cache version' );

$res_prefix_slash = Seopul_Guestpost::resolve_webhook_response(
	'/news/_seopul/webhook/',
	'tok-prefix',
	'{"type":"testing","action":"testing"}',
	null,
	'POST'
);
assert_same( 200, $res_prefix_slash['status'], 'Prefix trailing slash /news/_seopul/webhook/ returns 200' );

$res_subdir = Seopul_Guestpost::resolve_webhook_response(
	'/blog/articles/_seopul/webhook',
	'tok-prefix',
	'{"type":"testing","action":"testing"}',
	'https://example.test/blog/',
	'POST'
);
assert_same( 200, $res_subdir['status'], 'Subdirectory install strips home_path before matching webhook' );

$res_prefix_get = Seopul_Guestpost::resolve_webhook_response(
	'/articles/_seopul/webhook',
	'tok-prefix',
	'',
	null,
	'GET'
);
assert_same( 405, $res_prefix_get['status'], 'GET on prefix webhook path returns 405 (not null passthrough)' );
assert_same( 'POST', $res_prefix_get['headers']['Allow'], 'GET on prefix webhook path sets Allow: POST' );

$res_prefix_get_slash = Seopul_Guestpost::resolve_webhook_response(
	'/articles/_seopul/webhook/',
	'tok-prefix',
	'',
	null,
	'GET'
);
assert_same( 405, $res_prefix_get_slash['status'], 'GET on trailing-slash prefix webhook path returns 405' );

assert_same(
	null,
	Seopul_Guestpost::resolve_webhook_response( '/other/_seopul/webhook', 'tok-prefix', '{}', null, 'POST' ),
	'Unconfigured prefix returns null (passthrough)'
);
assert_same(
	null,
	Seopul_Guestpost::resolve_webhook_response( '/articles/some-post', 'tok-prefix', '{}', null, 'POST' ),
	'Regular guestpost slug returns null (passthrough)'
);
assert_same(
	null,
	Seopul_Guestpost::resolve_webhook_response( '/articles/_seopul/webhook-other', 'tok-prefix', '{}', null, 'POST' ),
	'Sibling path returns null (passthrough)'
);

$ref_token = new ReflectionMethod( 'Seopul_Guestpost', 'get_request_webhook_token' );
$ref_token->setAccessible( true );
$ref_key = new ReflectionMethod( 'Seopul_Guestpost', 'get_request_domain_key' );
$ref_key->setAccessible( true );

$_SERVER['REDIRECT_HTTP_X_TOKEN']      = ' cgi-webhook-tok ';
$_SERVER['REDIRECT_HTTP_X_DOMAIN_KEY'] = ' cgi-domain-key ';
assert_same( 'cgi-webhook-tok', $ref_token->invoke( null ), 'get_request_webhook_token falls back to REDIRECT_HTTP_X_TOKEN' );
assert_same( 'cgi-domain-key', $ref_key->invoke( null ), 'get_request_domain_key falls back to REDIRECT_HTTP_X_DOMAIN_KEY' );

$_SERVER['HTTP_X_TOKEN']      = 'direct-webhook-tok';
$_SERVER['HTTP_X_DOMAIN_KEY'] = 'direct-domain-key';
assert_same( 'direct-webhook-tok', $ref_token->invoke( null ), 'get_request_webhook_token prefers HTTP_X_TOKEN' );
assert_same( 'direct-domain-key', $ref_key->invoke( null ), 'get_request_domain_key prefers HTTP_X_DOMAIN_KEY' );
unset( $_SERVER['HTTP_X_TOKEN'], $_SERVER['REDIRECT_HTTP_X_TOKEN'], $_SERVER['HTTP_X_DOMAIN_KEY'], $_SERVER['REDIRECT_HTTP_X_DOMAIN_KEY'] );

reset_state(
	array(
		'webhook_gp_callback' => 'seopul_custom_boom',
	),
	'tok-hook'
);
seed_both_caches( 'domain-key-1', 1 );

add_action(
	'seopul_custom_boom',
	function () {
		throw new RuntimeException( 'sensitive-hook-failure-trace' );
	}
);

$res_hook_err = Seopul_Webhook::process_request( '{"type":"gp","action":"rejected"}', 'tok-hook', 'POST' );
assert_same( 200, $res_hook_err['status'], 'Throwing do_action hook still returns 200 OK' );
assert_same( true, $res_hook_err['body']['invalidated'], 'Cache invalidation completes before throwing hook' );
assert_same( 2, $GLOBALS['__wp_options'][ Seopul_Guestpost_Remote::CACHE_VERSION_OPTION ], 'GP version bumped despite throwing hook' );
assert_same( false, strpos( json_encode( $res_hook_err ), 'sensitive-hook-failure-trace' ), '200 response does not leak hook exception message' );

$logs = Seopul_Logger::get_logs();
$found_err_log = false;
foreach ( $logs as $line ) {
	if ( false !== strpos( $line, 'Webhook callback hook failed: sensitive-hook-failure-trace' ) ) {
		$found_err_log = true;
	}
}
assert_same( true, $found_err_log, 'Throwing hook is logged to Seopul_Logger' );

reset_state(
	array(
		'webhook_gp_callback' => 'wp_unsafe_hook',
	),
	'tok-hook-guard'
);
$unsafe_called = false;
add_action(
	'wp_unsafe_hook',
	function () use ( &$unsafe_called ) {
		$unsafe_called = true;
	}
);
$res_unsafe = Seopul_Webhook::process_request( '{"type":"gp","action":"update"}', 'tok-hook-guard', 'POST' );
assert_same( 200, $res_unsafe['status'], 'Webhook with non-seopul_custom_ callback completes normally' );
assert_same( false, $unsafe_called, 'Callback without seopul_custom_ prefix is never invoked' );

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit( $failed > 0 ? 1 : 0 );
