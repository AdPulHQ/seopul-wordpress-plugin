<?php

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'str_starts_with' ) ) {
	function str_starts_with( $haystack, $needle ) {
		return strncmp( $haystack, $needle, strlen( $needle ) ) === 0;
	}
}

class Seopul_Webhook {

	const REST_NAMESPACE = 'seopul/v1';
	const REST_ROUTE     = '/webhook';
	const MAX_BODY_BYTES = 65536;

	private static $cache_clear_actions = array(
		'create',
		'update',
		'delete',
		'renew',
		'expire',
		'schedule',
		'cancelled',
		'rejected',
		'end_time',
		'start_time',
		'rejected_gp_content',
	);

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	public static function register_routes() {
		register_rest_route(
			self::REST_NAMESPACE,
			self::REST_ROUTE,
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'handle' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	public static function process_request( $raw_body, $provided_token, $method = 'POST' ) {
		$headers = array(
			'Content-Type'  => 'application/json; charset=utf-8',
			'Cache-Control' => 'no-store',
		);

		if ( 'POST' !== strtoupper( (string) $method ) ) {
			return array(
				'status'  => 405,
				'headers' => array_merge(
					$headers,
					array( 'Allow' => 'POST' )
				),
				'body'    => array(
					'ok'      => false,
					'success' => false,
					'error'   => 'Method Not Allowed',
				),
			);
		}

		$stored_token = self::get_token();
		if ( '' === $stored_token ) {
			return array(
				'status'  => 403,
				'headers' => $headers,
				'body'    => array(
					'ok'      => false,
					'success' => false,
					'error'   => 'Webhook not configured',
				),
			);
		}

		$provided_token_str = is_scalar( $provided_token ) ? (string) $provided_token : '';
		if ( '' === $provided_token_str || ! hash_equals( $stored_token, $provided_token_str ) ) {
			return array(
				'status'  => 401,
				'headers' => $headers,
				'body'    => array(
					'ok'      => false,
					'success' => false,
					'error'   => 'Unauthorized',
				),
			);
		}

		$raw_body_str = is_scalar( $raw_body ) ? (string) $raw_body : '';
		if ( strlen( $raw_body_str ) > self::MAX_BODY_BYTES ) {
			return array(
				'status'  => 413,
				'headers' => $headers,
				'body'    => array(
					'ok'      => false,
					'success' => false,
					'error'   => 'Payload too large',
				),
			);
		}

		$decoded_obj = json_decode( $raw_body_str, false );
		if ( JSON_ERROR_NONE !== json_last_error() || ! ( $decoded_obj instanceof \stdClass ) ) {
			return array(
				'status'  => 400,
				'headers' => $headers,
				'body'    => array(
					'ok'      => false,
					'success' => false,
					'error'   => 'Invalid JSON payload',
				),
			);
		}

		$data = json_decode( $raw_body_str, true );
		if ( ! is_array( $data ) ) {
			return array(
				'status'  => 400,
				'headers' => $headers,
				'body'    => array(
					'ok'      => false,
					'success' => false,
					'error'   => 'Invalid JSON payload',
				),
			);
		}

		$type   = isset( $data['type'] ) && is_scalar( $data['type'] ) ? strtolower( trim( (string) $data['type'] ) ) : '';
		$action = isset( $data['action'] ) && is_scalar( $data['action'] ) ? strtolower( trim( (string) $data['action'] ) ) : '';

		self::log_payload( $raw_body_str, $data );
		if ( class_exists( 'Seopul_Logger' ) ) {
			Seopul_Logger::log( 'Received webhook payload with type: ' . $type . ' and action: ' . $action );
		}

		$scope       = 'none';
		$invalidated = false;

		if ( 'textlink' === $type && in_array( $action, self::$cache_clear_actions, true ) ) {
			if ( class_exists( 'Seopul_Api' ) ) {
				Seopul_Api::clear_cache();
			}
			if ( class_exists( 'Seopul_Logger' ) ) {
				Seopul_Logger::log( 'Cache cleared after webhook received.' );
			}
			$scope       = 'textlink';
			$invalidated = true;
		} elseif ( 'gp' === $type && in_array( $action, self::$cache_clear_actions, true ) ) {
			if ( class_exists( 'Seopul_Guestpost' ) ) {
				Seopul_Guestpost::bump_guestpost_cache_version();
			}
			if ( class_exists( 'Seopul_Logger' ) ) {
				Seopul_Logger::log( 'Guest post cache invalidated after GP webhook.' );
			}
			$scope       = 'gp';
			$invalidated = true;
		}

		$settings               = class_exists( 'Seopul_Settings' ) ? Seopul_Settings::get_settings() : array();
		$gp_callback_hook       = isset( $settings['webhook_gp_callback'] ) ? (string) $settings['webhook_gp_callback'] : '';
		$textlink_callback_hook = isset( $settings['webhook_textlink_callback'] ) ? (string) $settings['webhook_textlink_callback'] : '';

		if ( '' !== $gp_callback_hook && ! str_starts_with( $gp_callback_hook, 'seopul_custom_' ) ) {
			$gp_callback_hook = '';
		}
		if ( '' !== $textlink_callback_hook && ! str_starts_with( $textlink_callback_hook, 'seopul_custom_' ) ) {
			$textlink_callback_hook = '';
		}

		if ( function_exists( 'do_action' ) ) {
			try {

				do_action( 'seopul_webhook_received', $data );
				if ( 'gp' === $type ) {
					do_action( 'seopul_webhook_gp', $data );
				} elseif ( 'textlink' === $type ) {
					do_action( 'seopul_webhook_textlink', $data );
				}

				if ( 'gp' === $type && '' !== $gp_callback_hook ) {
					do_action( $gp_callback_hook, $data );
				}
				if ( 'textlink' === $type && '' !== $textlink_callback_hook ) {
					do_action( $textlink_callback_hook, $data );
				}
			} catch ( \Throwable $e ) {
				if ( class_exists( 'Seopul_Logger' ) ) {
					Seopul_Logger::log(
						'Webhook callback hook failed: ' . $e->getMessage(),
						'error',
						array(
							'type'   => $type,
							'action' => $action,
						)
					);
				}
			}
		}

		return array(
			'status'  => 200,
			'headers' => $headers,
			'body'    => array(
				'ok'          => true,
				'success'     => true,
				'type'        => $type,
				'action'      => $action,
				'scope'       => $scope,
				'invalidated' => $invalidated,
				'message'     => 'Webhook received.',
			),
		);
	}

	public static function handle( WP_REST_Request $request ) {

		$provided_token = $request->get_header( 'x_token' );
		$provided_token = is_string( $provided_token ) ? trim( $provided_token ) : '';
		if ( '' === $provided_token ) {
			$alt_token      = $request->get_header( 'x-token' );
			$provided_token = is_string( $alt_token ) ? trim( $alt_token ) : '';
		}
		if ( '' === $provided_token && isset( $_SERVER['HTTP_X_TOKEN'] ) && is_string( $_SERVER['HTTP_X_TOKEN'] ) ) {
			$provided_token = trim( (string) ( function_exists( 'wp_unslash' ) ? wp_unslash( $_SERVER['HTTP_X_TOKEN'] ) : $_SERVER['HTTP_X_TOKEN'] ) );
		}
		if ( '' === $provided_token && isset( $_SERVER['REDIRECT_HTTP_X_TOKEN'] ) && is_string( $_SERVER['REDIRECT_HTTP_X_TOKEN'] ) ) {
			$provided_token = trim( (string) ( function_exists( 'wp_unslash' ) ? wp_unslash( $_SERVER['REDIRECT_HTTP_X_TOKEN'] ) : $_SERVER['REDIRECT_HTTP_X_TOKEN'] ) );
		}
		if ( '' === $provided_token && function_exists( 'getallheaders' ) ) {
			$all_headers = getallheaders();
			if ( is_array( $all_headers ) ) {
				foreach ( $all_headers as $name => $value ) {
					if ( 0 === strcasecmp( (string) $name, 'X-Token' ) && is_string( $value ) ) {
						$val = trim( $value );
						if ( '' !== $val ) {
							$provided_token = $val;
							break;
						}
					}
				}
			}
		}

		$result = self::process_request(
			$request->get_body(),
			$provided_token,
			$request->get_method()
		);

		$response = new WP_REST_Response( $result['body'], $result['status'] );
		if ( method_exists( $response, 'header' ) ) {
			foreach ( $result['headers'] as $name => $value ) {
				$response->header( $name, $value );
			}
		}

		return $response;
	}

	public static function get_token() {
		$option_key = defined( 'SEOPUL_PLUGIN_WEBHOOK_TOKEN_OPTION' ) ? SEOPUL_PLUGIN_WEBHOOK_TOKEN_OPTION : 'seopul_plugin_webhook_token';
		return (string) get_option( $option_key, '' );
	}

	public static function save_token( $token ) {
		$option_key = defined( 'SEOPUL_PLUGIN_WEBHOOK_TOKEN_OPTION' ) ? SEOPUL_PLUGIN_WEBHOOK_TOKEN_OPTION : 'seopul_plugin_webhook_token';
		$token      = is_string( $token ) ? trim( $token ) : '';
		update_option( $option_key, $token, false );
	}

	public static function get_url() {
		return rest_url( self::REST_NAMESPACE . self::REST_ROUTE );
	}

	private static function log_payload( $raw_body, $data ) {
		if ( ! function_exists( 'update_option' ) ) {
			return;
		}
		$option_key = defined( 'SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION' ) ? SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION : 'seopul_plugin_webhook_log';
		$max_lines  = defined( 'SEOPUL_PLUGIN_WEBHOOK_LOG_MAX' ) ? (int) SEOPUL_PLUGIN_WEBHOOK_LOG_MAX : 100;
		$time       = function_exists( 'current_time' ) ? current_time( 'mysql' ) : gmdate( 'Y-m-d H:i:s' );

		$entries = get_option( $option_key, array() );
		if ( ! is_array( $entries ) ) {
			$entries = array();
		}

		$entry = array(
			'time' => $time,
			'raw'  => $raw_body,
			'data' => $data,
		);

		$entries[] = $entry;
		if ( count( $entries ) > $max_lines ) {
			$entries = array_slice( $entries, - $max_lines );
		}
		update_option( $option_key, $entries, false );
	}

	public static function get_log() {
		$option_key = defined( 'SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION' ) ? SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION : 'seopul_plugin_webhook_log';
		$entries    = get_option( $option_key, array() );
		return is_array( $entries ) ? $entries : array();
	}

	public static function clear_log() {
		$option_key = defined( 'SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION' ) ? SEOPUL_PLUGIN_WEBHOOK_LOG_OPTION : 'seopul_plugin_webhook_log';
		delete_option( $option_key );
	}
}
