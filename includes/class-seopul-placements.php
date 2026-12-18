<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Placements {

	public static function render_links( $links, $placement = '' ) {
		if ( empty( $links ) || ! is_array( $links ) || '' === $placement || empty( $links[ $placement ] ) ) {
			return '';
		}

		$raw_html = (string) $links[ $placement ];

		$class = 'seopul-links';
		if ( $placement ) {
			$class .= ' seopul-links--' . sanitize_html_class( $placement );
		}

		$allowed_tags = array(
			'a'   => array(
				'href'   => true,
				'title'  => true,
				'target' => true,
				'rel'        => true,
				'id'         => true,
				'class'      => true,
				'dp-id'      => true,
				'data-dp-id' => true,
				'dp_id'      => true,
			),
			'span' => array(
				'class' => true,
			),
			'br'   => array(),
		);

		$html  = '<div class="' . esc_attr( $class ) . '">';
		$html .= wp_kses( $raw_html, $allowed_tags );
		$html .= '</div>';

		return $html;
	}

	private static function map_api_data_to_placements( $data, $aliases = array() ) {
		if ( ! is_array( $data ) ) {
			return array();
		}

		$get_value = function( $standard_key ) use ( $data, $aliases ) {

			if ( isset( $aliases[ $standard_key ] ) && isset( $data[ $aliases[ $standard_key ] ] ) ) {
				return (string) $data[ $aliases[ $standard_key ] ];
			}

			if ( isset( $data[ $standard_key ] ) ) {
				return (string) $data[ $standard_key ];
			}
			return '';
		};

		return array(
			'top'        => $get_value( 'text_header' ),
			'footer'     => $get_value( 'text_footer' ),
			'body'       => $get_value( 'text_body' ),
			'breadcrumb' => $get_value( 'text_breadcrumb' ),
			'sidebar'    => $get_value( 'text_sidebar' ),
		);
	}

	public static function get_link_by_raw_key( $key, $use_cache = true ) {
		$key = sanitize_key( $key );
		if ( '' === $key ) {
			return '';
		}
		$result = Seopul_Api::get_textlinks( null, $use_cache );
		if ( ! $result['success'] || empty( $result['data'] ) || ! is_array( $result['data'] ) ) {
			return '';
		}
		if ( ! isset( $result['data'][ $key ] ) || '' === (string) $result['data'][ $key ] ) {
			return '';
		}
		return self::render_links( array( $key => (string) $result['data'][ $key ] ), $key );
	}

	public static function get_links( $use_cache = true, $domain_key = null ) {
		$result = Seopul_Api::get_textlinks( $domain_key, $use_cache );
		if ( ! $result['success'] || empty( $result['data'] ) ) {
			return array();
		}

		$aliases = isset( $result['aliases'] ) && is_array( $result['aliases'] ) ? $result['aliases'] : array();
		return self::map_api_data_to_placements( $result['data'], $aliases );
	}
}
