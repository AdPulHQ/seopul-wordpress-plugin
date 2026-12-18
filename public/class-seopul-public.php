<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Public {

	private static $top_injected = false;

	private static $body_home_rendered = false;

	public static function register_shortcode() {
		add_shortcode( 'seopul_textlink', array( __CLASS__, 'shortcode_textlink' ) );
	}

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );

		if ( Seopul_Settings::is_placement_enabled( 'top' ) ) {
			$top_position = Seopul_Settings::get_top_position();
			if ( 'above_header' === $top_position ) {

				add_action( 'wp_body_open', array( __CLASS__, 'render_menu_top_above_header' ) );
			} else {

				add_filter( 'wp_nav_menu', array( __CLASS__, 'inject_menu_top' ), 10, 2 );

				add_filter( 'wp_page_menu', array( __CLASS__, 'inject_page_menu_top' ), 10, 2 );

				add_filter( 'render_block', array( __CLASS__, 'inject_menu_top_block' ), 10, 2 );

				add_action( 'wp_footer', array( __CLASS__, 'render_menu_top_fallback' ), 5 );
			}
		}
		if ( Seopul_Settings::is_placement_enabled( 'footer' ) ) {
			add_action( 'wp_footer', array( __CLASS__, 'render_footer' ), 20 );
		}
		if ( Seopul_Settings::is_placement_enabled( 'body' ) ) {
			add_action( 'template_redirect', array( __CLASS__, 'body_home_hook' ), 1 );
		}
	}

	public static function enqueue_assets() {
		wp_enqueue_style(
			'seopul-public',
			SEOPUL_PLUGIN_URL . 'assets/css/public.css',
			array(),
			seopul_plugin_asset_version()
		);
		wp_enqueue_script(
			'seopul-public-script',
			SEOPUL_PLUGIN_URL . 'assets/js/public.js',
			array(),
			seopul_plugin_asset_version(),
			true
		);
	}

	public static function shortcode_textlink( $atts ) {
		$atts = shortcode_atts(
			array(
				'position'  => '',
				'placement' => '',
			),
			$atts,
			'seopul_textlink'
		);

		$position = ! empty( $atts['position'] ) ? $atts['position'] : $atts['placement'];
		$position = strtolower( sanitize_key( $position ) );
		if ( '' === $position ) {
			return '';
		}

		$allowed = array_keys( Seopul_Settings::get_placement_options() );
		if ( ! in_array( $position, $allowed, true ) ) {

			return Seopul_Placements::get_link_by_raw_key( $position );
		}

		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return '';
		}

		$rendered = Seopul_Placements::render_links( $links, $position );
		if ( '' === $rendered ) {
			return '';
		}

		return $rendered;
	}

	public static function inject_menu_top( $nav_menu, $args ) {
		if ( self::$top_injected ) {
			return $nav_menu;
		}
		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return $nav_menu;
		}
		$block = Seopul_Placements::render_links( $links, 'top' );
		if ( '' === $block ) {
			return $nav_menu;
		}
		self::$top_injected = true;
		return $nav_menu . $block;
	}

	public static function inject_page_menu_top( $menu, $args ) {
		if ( self::$top_injected ) {
			return $menu;
		}
		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return $menu;
		}
		$block = Seopul_Placements::render_links( $links, 'top' );
		if ( '' === $block ) {
			return $menu;
		}
		self::$top_injected = true;
		return $menu . $block;
	}

	public static function inject_menu_top_block( $block_content, $block ) {
		if ( empty( $block_content ) || ! is_array( $block ) ) {
			return $block_content;
		}
		if ( empty( $block['blockName'] ) || 'core/navigation' !== $block['blockName'] ) {
			return $block_content;
		}
		if ( ! Seopul_Settings::is_placement_enabled( 'top' ) ) {
			return $block_content;
		}
		if ( self::$top_injected ) {
			return $block_content;
		}
		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return $block_content;
		}
		$block_html = Seopul_Placements::render_links( $links, 'top' );
		if ( '' === $block_html ) {
			return $block_content;
		}
		self::$top_injected = true;

		if ( false !== stripos( $block_content, '</nav>' ) ) {
			return preg_replace( '#</nav>#i', $block_html . '</nav>', $block_content, 1 );
		}
		return $block_content . $block_html;
	}

	public static function render_menu_top_fallback() {
		if ( self::$top_injected ) {
			return;
		}
		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return;
		}
		$html = Seopul_Placements::render_links( $links, 'top' );
		if ( '' === $html ) {
			return;
		}
		self::$top_injected = true;
		echo '<div id="seopul-top-fallback" style="display:none">' . $html . '</div>';
	}

	public static function render_footer() {
		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return;
		}
		echo Seopul_Placements::render_links( $links, 'footer' );
	}

	public static function body_home_hook() {
		if ( self::should_skip_home_placement_request() ) {
			return;
		}

		$is_front       = is_front_page();
		$is_blog        = is_home();
		$is_block_theme = function_exists( 'wp_is_block_theme' ) && wp_is_block_theme();

		if ( $is_front && $is_blog ) {
			if ( $is_block_theme ) {
				add_filter( 'render_block', array( __CLASS__, 'inject_body_home_query_block' ), 10, 2 );
			} else {
				add_action( 'loop_end', array( __CLASS__, 'render_body_home_after_loop' ) );
			}
			return;
		}

		if ( $is_front ) {
			add_filter( 'the_content', array( __CLASS__, 'inject_body_home_content' ) );
		}

		if ( $is_blog ) {
			if ( $is_block_theme ) {
				add_filter( 'render_block', array( __CLASS__, 'inject_body_home_query_block' ), 10, 2 );
			} else {
				add_action( 'loop_end', array( __CLASS__, 'render_body_home_after_loop' ) );
			}
		}
	}

	private static function should_skip_home_placement_request() {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_feed() ) {
			return true;
		}
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return true;
		}
		if ( function_exists( 'wp_is_json_request' ) && wp_is_json_request() ) {
			return true;
		}

		$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
		$path = wp_parse_url( $uri, PHP_URL_PATH );
		if ( ! is_string( $path ) || '' === $path ) {
			return false;
		}

		$path = strtolower( $path );
		if ( false !== strpos( $path, 'favicon.ico' ) ) {
			return true;
		}
		if ( preg_match( '#(^|/)robots\\.txt$#', $path ) ) {
			return true;
		}
		if ( preg_match( '#(^|/)sitemap.*\\.xml$#', $path ) ) {
			return true;
		}
		if ( preg_match( '#\\.(css|js|mjs|map|ico|png|jpe?g|gif|webp|svg|avif|woff2?|ttf|eot|otf)(\\?|$)#i', $path ) ) {
			return true;
		}

		return false;
	}

	private static function should_show_body_home_on_this_request() {
		if ( ! Seopul_Settings::is_placement_enabled( 'body' ) ) {
			return false;
		}
		$is_front = is_front_page();
		$is_blog  = is_home();
		if ( $is_front && $is_blog ) {
			return true;
		}
		if ( $is_front && ! $is_blog ) {
			return true;
		}
		if ( ! $is_front && $is_blog ) {
			return true;
		}
		return false;
	}

	public static function inject_body_home_content( $content ) {

		if ( is_admin() || is_feed() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		static $injected = false;
		if ( $injected ) {
			return $content;
		}

		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return $content;
		}

		$rendered = Seopul_Placements::render_links( $links, 'body' );
		if ( '' === $rendered ) {
			return $content;
		}

		$html  = '<div class="seopul-body-home-wrapper">';
		$html .= $rendered;
		$html .= '</div>';

		$injected = true;
		self::$body_home_rendered = true;

		return $content . $html;
	}

	public static function inject_body_home_query_block( $block_content, $block ) {
		if ( empty( $block_content ) || ! is_array( $block ) ) {
			return $block_content;
		}

		if ( empty( $block['blockName'] ) || 'core/query' !== $block['blockName'] ) {
			return $block_content;
		}

		if ( ! is_front_page() && ! is_home() ) {
			return $block_content;
		}

		if ( ! Seopul_Settings::is_placement_enabled( 'body' ) ) {
			return $block_content;
		}

		static $injected = false;
		if ( $injected ) {
			return $block_content;
		}

		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return $block_content;
		}

		$rendered = Seopul_Placements::render_links( $links, 'body' );
		if ( '' === $rendered ) {
			return $block_content;
		}

		$html  = '<div class="seopul-body-home-wrapper">';
		$html .= $rendered;
		$html .= '</div>';

		$injected = true;
		self::$body_home_rendered = true;

		return $block_content . $html;
	}

	public static function render_body_home_after_loop( $query ) {
		if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() ) {
			return;
		}

		if ( ! is_front_page() && ! is_home() ) {
			return;
		}

		static $printed = false;
		if ( $printed ) {
			return;
		}

		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return;
		}

		$rendered = Seopul_Placements::render_links( $links, 'body' );
		if ( '' === $rendered ) {
			return;
		}

		echo '<div class="seopul-body-home-wrapper">';
		echo $rendered;
		echo '</div>';

		$printed = true;
		self::$body_home_rendered = true;
	}

	public static function render_menu_top_above_header() {
		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return;
		}
		echo Seopul_Placements::render_links( $links, 'top' );
	}
}
