<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Guestpost_Remote {

	const CACHE_VERSION_OPTION = 'seopul_guestpost_cache_version';

	private static $cache = null;

	public static function bump_cache_version() {
		update_option( self::CACHE_VERSION_OPTION, self::get_cache_version() + 1, false );
	}

	private static function get_cache_version() {
		$v = get_option( self::CACHE_VERSION_OPTION, 1 );
		return is_numeric( $v ) ? max( 1, (int) $v ) : 1;
	}

	private static function cache() {
		if ( null === self::$cache ) {
			self::$cache = new Seopul_Cache( 'seopul_guestpost', 0, 30 );
		}
		return self::$cache;
	}

	private static function is_cache_logging_enabled() {
		$settings = class_exists( 'Seopul_Settings' ) ? Seopul_Settings::get_settings() : array();
		$default  = (bool) apply_filters( 'seopul_plugin_debug_logging_enabled', ! empty( $settings['enable_debug_logging'] ) );

		return (bool) apply_filters( 'seopul_guestpost_cache_logging_enabled', $default );
	}

	private static function cache_log_context( $api_url ) {
		return array(
			'url_md5'       => md5( (string) $api_url ),
			'cache_version' => self::get_cache_version(),
			'ttl_seconds'   => Seopul_Settings::get_guestpost_cache_ttl(),
		);
	}

	private static function log_cache( $message, $api_url, array $extra = array() ) {
		if ( ! self::is_cache_logging_enabled() || ! class_exists( 'Seopul_Logger' ) ) {
			return;
		}

		$context = array_merge( self::cache_log_context( $api_url ), $extra );
		Seopul_Logger::log( '[Guest post cache] ' . (string) $message, 'info', $context );
	}

	private static function list_has_items( array $data ) {
		if ( ! empty( $data['related'] ) && is_array( $data['related'] ) ) {
			return count( $data['related'] ) > 0;
		}
		if ( ! empty( $data['items'] ) && is_array( $data['items'] ) ) {
			return count( $data['items'] ) > 0;
		}
		return false;
	}

	private static function is_response_cacheable( array $data ) {
		$mode = isset( $data['mode'] ) ? strtolower( trim( (string) $data['mode'] ) ) : 'detail';

		if ( 'list' === $mode ) {
			return self::list_has_items( $data );
		}

		if ( 'detail' === $mode || 'sample' === $mode ) {
			return isset( $data['content'] ) && is_array( $data['content'] );
		}

		if ( self::list_has_items( $data ) ) {
			return true;
		}

		return isset( $data['content'] ) && is_array( $data['content'] );
	}

	private static function request_headers( $base_url ) {
		$base_url = rtrim( (string) $base_url, '/' );
		$host     = wp_parse_url( $base_url, PHP_URL_HOST );

		return array(
			'X-Forwarded-For'   => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
			'X-Forwarded-Proto' => is_ssl() ? 'https' : 'http',
			'Host'              => $host ? $host : '',
		);
	}

	private static function http_get_json( $api_url, $base_url ) {
		$response = wp_remote_get(
			(string) $api_url,
			array(
				'timeout'   => 20,
				'headers'   => self::request_headers( $base_url ),
				'sslverify' => true,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );

		if ( 404 === $code ) {
			return new WP_Error(
				'seopul_gp_404',
				'Guestpost API returned 404.',
				array(
					'status_code' => $code,
					'body'        => $body,
				)
			);
		}

		if ( 200 !== $code || '' === $body ) {
			return new WP_Error(
				'seopul_gp_invalid',
				'Invalid guestpost API response.',
				array(
					'status_code' => $code,
					'body'        => $body,
				)
			);
		}

		$data = json_decode( $body, true );
		if ( ! is_array( $data ) ) {
			return new WP_Error(
				'seopul_gp_json',
				'Guestpost JSON decode failed.',
				array( 'body' => $body )
			);
		}

		return $data;
	}

	public static function fetch_json_cached( $api_url, $base_url ) {
		$api_url = (string) $api_url;

		if ( Seopul_Settings::is_guestpost_cache_disabled() ) {
			return self::http_get_json( $api_url, $base_url );
		}

		$cache   = self::cache();
		$key     = self::get_cache_version() . '_' . md5( $api_url );
		$ttl     = Seopul_Settings::get_guestpost_cache_ttl();
		$cached  = $cache->read( $key );
		$stale   = $cached['data'];

		if ( Seopul_Cache::STATUS_FRESH === $cached['status'] && is_array( $cached['data'] ) ) {
			return $cached['data'];
		}

		if ( ! $cached['needs_refresh'] ) {
			if ( is_array( $stale ) ) {
				return $stale;
			}
			self::log_cache(
				'Wait: refresh in progress and no transient payload yet for this key.',
				$api_url,
				array( 'source' => 'refresh_wait' )
			);
			return new WP_Error(
				'seopul_gp_refreshing',
				'Guest post data is being refreshed.',
				array()
			);
		}

		$result = self::http_get_json( $api_url, $base_url );

		if ( ! is_wp_error( $result ) && self::is_response_cacheable( $result ) ) {
			$cache->write( $key, $result, $ttl );
		} elseif ( ! is_wp_error( $result ) ) {
			self::log_cache(
				'Not stored: API OK but payload is not cacheable (e.g. empty list or missing content).',
				$api_url,
				array( 'source' => 'skip_not_cacheable' )
			);
		}
		$cache->unlock( $key );

		if ( is_wp_error( $result ) && is_array( $stale ) ) {
			self::log_cache(
				'Fallback: API error; serving last transient payload for this key.',
				$api_url,
				array(
					'source'    => 'transient_stale_fallback',
					'api_error' => $result->get_error_code(),
				)
			);
			return $stale;
		}

		if ( is_wp_error( $result ) ) {
			self::log_cache(
				'API error with no transient fallback.',
				$api_url,
				array(
					'source'    => 'api_error',
					'api_error' => $result->get_error_code(),
				)
			);
		}

		return $result;
	}
}
