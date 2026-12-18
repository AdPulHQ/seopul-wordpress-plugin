<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Api {

	private static $cache = null;

	private static function cache() {
		if ( null === self::$cache ) {
			self::$cache = new Seopul_Cache( 'seopul_textlink_links' );
		}
		return self::$cache;
	}

	private static function is_debug_logging_enabled() {
		$settings = class_exists( 'Seopul_Settings' ) ? Seopul_Settings::get_settings() : array();
		return (bool) apply_filters( 'seopul_plugin_debug_logging_enabled', ! empty( $settings['enable_debug_logging'] ) );
	}

	private static function is_cache_disabled() {
		$settings = Seopul_Settings::get_settings();
		return ! empty( $settings['disable_cache'] );
	}

	private static function log( $message, $level = 'info', $context = array() ) {
		if ( ! self::is_debug_logging_enabled() || ! class_exists( 'Seopul_Logger' ) ) {
			return;
		}

		Seopul_Logger::log( $message, $level, $context );
	}

	private static function resolve_key_and_base_url( $domain_key ) {
		$settings = get_option( SEOPUL_PLUGIN_OPTION_KEY, array() );
		$key      = ! empty( $domain_key ) ? $domain_key : ( isset( $settings['domain_key'] ) ? $settings['domain_key'] : '' );
		$base_url = Seopul_Settings::get_api_base_url();

		if ( empty( $key ) || empty( $base_url ) ) {
			self::log(
				'Domain key not configured.',
				'warning',
				array(
					'has_key' => ! empty( $key ),
				)
			);

			return array(
				'success' => false,
				'error'   => __( 'Domain key not configured.', 'seopul' ),
			);
		}

		return array(
			'success'  => true,
			'key'      => $key,
			'base_url' => $base_url,
		);
	}

	public static function get_textlinks( $domain_key = null, $use_cache = true ) {
		$keys = array();
		if ( ! empty( $domain_key ) ) {
			$keys = array_filter( array_map( 'trim', explode( ',', $domain_key ) ) );
		} else {
			$keys = Seopul_Settings::get_domain_keys();
		}

		$base_url = Seopul_Settings::get_api_base_url();

		if ( empty( $keys ) || empty( $base_url ) ) {
			self::log(
				'Domain key(s) or API base URL not configured.',
				'warning',
				array(
					'has_keys'     => ! empty( $keys ),
					'has_base_url' => ! empty( $base_url ),
				)
			);
			return array(
				'success' => false,
				'error'   => __( 'Domain key not configured.', 'seopul' ),
			);
		}

		$merged_data = array();
		$merged_aliases = array();
		$any_success = false;
		$last_error = '';

		foreach ( $keys as $key ) {
			$result = self::get_textlinks_for_single_key( $key, $base_url, $use_cache );
			if ( $result['success'] && ! empty( $result['data'] ) ) {
				$any_success = true;
				foreach ( $result['data'] as $pos => $html ) {
					if ( ! isset( $merged_data[ $pos ] ) ) {
						$merged_data[ $pos ] = '';
					}
					$merged_data[ $pos ] .= $html;
				}
				if ( ! empty( $result['aliases'] ) ) {
					$merged_aliases = array_merge( $merged_aliases, $result['aliases'] );
				}
			} elseif ( ! $result['success'] ) {
				$last_error = isset( $result['error'] ) ? $result['error'] : '';
			}
		}

		if ( ! $any_success && empty( $merged_data ) ) {
			return array(
				'success' => false,
				'error'   => $last_error ? $last_error : __( 'Failed to fetch textlinks.', 'seopul' ),
			);
		}

		return array(
			'success' => true,
			'data'    => $merged_data,
			'aliases' => $merged_aliases,
		);
	}

	private static function get_textlinks_for_single_key( $key, $base_url, $use_cache = true ) {
		if ( self::is_cache_disabled() ) {
			$use_cache = false;
		}

		$key_hash      = md5( $key );
		$stale_data    = null;
		$stale_aliases = array();

		if ( $use_cache ) {
			$cached = self::cache()->read( $key_hash );

			if ( Seopul_Cache::STATUS_FRESH === $cached['status'] ) {

				if ( isset( $cached['data']['data'] ) ) {
					return array( 'success' => true, 'data' => $cached['data']['data'], 'aliases' => isset( $cached['data']['aliases'] ) ? $cached['data']['aliases'] : array() );
				}
				return array( 'success' => true, 'data' => $cached['data'], 'aliases' => array() );
			}

			if ( is_array( $cached['data'] ) && isset( $cached['data']['data'] ) ) {
				$stale_data    = $cached['data']['data'];
				$stale_aliases = isset( $cached['data']['aliases'] ) && is_array( $cached['data']['aliases'] ) ? $cached['data']['aliases'] : array();
			} elseif ( is_array( $cached['data'] ) ) {
				$stale_data = $cached['data'];
			}

			if ( ! $cached['needs_refresh'] ) {
				if ( $stale_data ) {
					return array( 'success' => true, 'data' => $stale_data, 'aliases' => $stale_aliases );
				}
				self::log( 'Cache empty and another process is refreshing.', 'info' );
				return array(
					'success' => false,
					'error'   => __( 'Data is being refreshed.', 'seopul' ),
				);
			}
		}

		$result = self::fetch_from_api( $base_url, $key );

		if ( $use_cache ) {
			if ( $result['success'] ) {
				$ttl = Seopul_Settings::get_cache_ttl();

				self::cache()->write( $key_hash, array( 'data' => $result['data'], 'aliases' => isset( $result['aliases'] ) ? $result['aliases'] : array() ), $ttl );
			}
			self::cache()->unlock( $key_hash );
		}

		if ( ! $result['success'] && $stale_data ) {
			if ( isset( $result['code'] ) && 'missing_domain_key_entry' === $result['code'] ) {
				self::cache()->delete( $key_hash );
				return $result;
			}
			return array( 'success' => true, 'data' => $stale_data, 'aliases' => $stale_aliases );
		}

		return $result;
	}

	private static function fetch_from_api( $base_url, $key ) {

		$url = trailingslashit( $base_url ) . rawurlencode( $key ) . '.json';

		$response = wp_remote_get(
			$url,
			array(
				'timeout' => 15,
				'headers' => array(
					'Accept' => 'application/json',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			self::log(
				'API request WP_Error.',
				'error',
				array(
					'message' => $response->get_error_message(),
					'url'     => $url,
				)
			);

			return array(
				'success' => false,
				'error'   => $response->get_error_message(),
			);
		}

		return self::parse_api_response( $response, $url, $key );
	}

	private static function parse_api_response( $response, $url, $key ) {
		$code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( $code !== 200 ) {
			$message = isset( $data['message'] ) ? $data['message'] : __( 'API request failed.', 'seopul' );

			self::log(
				'API request non-200 response.',
				'error',
				array(
					'code'    => $code,
					'message' => $message,
				)
			);

			return array(
				'success' => false,
				'error'   => $message,
			);
		}

		if ( is_array( $data ) && empty( $data ) ) {
			self::log(
				'API returned empty payload (possibly invalid domain key).',
				'warning',
			);

			return array(
				'success' => false,
				'error'   => __( 'Domain key appears to be invalid (no data returned).', 'seopul' ),
				'code'    => 'missing_domain_key_entry',
			);
		}

		if ( ! is_array( $data ) ) {
			self::log(
				'API response body is not an array.',
				'error',
				array(
					'body' => $body,
				)
			);

			return array(
				'success' => false,
				'error'   => __( 'Unexpected API response format.', 'seopul' ),
			);
		}

		if ( isset( $data['data'] ) && is_array( $data['data'] ) ) {
			self::log(
				'API response using new format (data + aliases).',
				'info',
				array(
					'url'        => $url,
					'domain_key' => $key,
				)
			);

			return array(
				'success' => true,
				'data'    => $data['data'],
				'aliases' => isset( $data['aliases'] ) && is_array( $data['aliases'] ) ? $data['aliases'] : array(),
				'format'  => 'new',
			);
		}

		if ( ! isset( $data[ $key ] ) || ! is_array( $data[ $key ] ) ) {
			self::log(
				'API response missing domain_key entry.',
				'warning',
				array(
					'url'        => $url,
					'domain_key' => $key,
					'keys'       => array_keys( $data ),
				)
			);

			return array(
				'success' => false,
				'error'   => __( 'Domain key appears to be invalid (no matching data).', 'seopul' ),
				'code'    => 'missing_domain_key_entry',
			);
		}

		return array(
			'success' => true,
			'data'    => $data[ $key ],
			'format'  => 'legacy',
		);
	}

	public static function clear_cache( $domain_key = null ) {
		$keys = array();
		if ( ! empty( $domain_key ) ) {
			$keys = array_filter( array_map( 'trim', explode( ',', $domain_key ) ) );
		} else {
			$keys = Seopul_Settings::get_domain_keys();
		}

		foreach ( $keys as $key ) {
			self::cache()->delete( md5( $key ) );
		}
	}
}
