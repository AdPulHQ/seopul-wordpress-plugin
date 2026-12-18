<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Settings {

	public static function get_placement_options() {
		return array(
			'top'        => __( 'Header', 'seopul' ),
			'footer'     => __( 'Footer', 'seopul' ),
			'body'       => __( 'Body', 'seopul' ),
			'breadcrumb' => __( 'Breadcrumb', 'seopul' ),
			'sidebar'    => __( 'Sidebar', 'seopul' ),
		);
	}

	public static function get_domain_keys() {
		$settings = self::get_settings();
		$raw_keys = isset( $settings['domain_key'] ) ? $settings['domain_key'] : '';
		$raw_keys = str_replace( array( "\r\n", "\n", "\r", ' ' ), ',', $raw_keys );
		$keys     = array_filter( array_map( 'trim', explode( ',', $raw_keys ) ) );
		return array_values( array_unique( $keys ) );
	}

	public static function get_settings() {
		$defaults = array(
			'domain_key'            => '',
			'placements'            => array(),
			'disable_cache'         => false,
			'cache_ttl'             => '15m',
			'top_position'          => 'below_header',
			'guestpost_prefix'      => '',
			'guestpost_list_page_id'   => 0,
			'guestpost_cache_ttl'   => '15m',
			'guestpost_disable_cache' => false,

			'webhook_gp_callback'      => '',

			'webhook_textlink_callback' => '',
		);

		foreach ( array_keys( self::get_placement_options() ) as $slug ) {
			$defaults['placements'][ $slug ] = false;
		}

		$saved = get_option( SEOPUL_PLUGIN_OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		if ( isset( $saved['placements'] ) && is_array( $saved['placements'] ) ) {
			$defaults['placements'] = array_merge( $defaults['placements'], $saved['placements'] );
		}
		unset( $saved['placements'] );

		$settings = array_merge( $defaults, $saved );

		return $settings;
	}

	public static function get_cache_ttl() {
		$settings = self::get_settings();
		$code     = isset( $settings['cache_ttl'] ) ? $settings['cache_ttl'] : '15m';

		switch ( $code ) {
			case '5m':
				$seconds = 5 * MINUTE_IN_SECONDS;
				break;
			case '15m':
				$seconds = 15 * MINUTE_IN_SECONDS;
				break;
			case '30m':
				$seconds = 30 * MINUTE_IN_SECONDS;
				break;
			case '1h':
			default:
				$seconds = HOUR_IN_SECONDS;
				break;
		}

		return (int) apply_filters( 'seopul_plugin_cache_ttl', $seconds, $code );
	}

	public static function is_guestpost_cache_disabled() {
		$settings = self::get_settings();
		return ! empty( $settings['guestpost_disable_cache'] );
	}

	public static function get_guestpost_cache_ttl() {
		$settings = self::get_settings();
		$code     = isset( $settings['guestpost_cache_ttl'] ) ? $settings['guestpost_cache_ttl'] : '15m';

		switch ( $code ) {
			case '5m':
				$seconds = 5 * MINUTE_IN_SECONDS;
				break;
			case '15m':
				$seconds = 15 * MINUTE_IN_SECONDS;
				break;
			case '30m':
				$seconds = 30 * MINUTE_IN_SECONDS;
				break;
			case '1h':
			default:
				$seconds = HOUR_IN_SECONDS;
				break;
		}

		return (int) apply_filters( 'seopul_guestpost_cache_ttl', $seconds, $code );
	}

	public static function get_api_base_url() {
		$base_url = (string) SEOPUL_TEXTLINK_API_BASE_URL;
		$base_url = rtrim( $base_url, '/' );
		$base_url = apply_filters( 'seopul_plugin_api_base_url', $base_url );
		return $base_url;
	}

	public static function is_placement_enabled( $placement ) {
		$settings = self::get_settings();
		return ! empty( $settings['placements'][ $placement ] );
	}

	public static function get_top_position() {
		$settings = self::get_settings();
		$position = isset( $settings['top_position'] ) ? $settings['top_position'] : 'below_header';
		return in_array( $position, array( 'above_header', 'below_header' ), true ) ? $position : 'below_header';
	}
}
