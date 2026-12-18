<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Guestpost {

	private static $document_title_override = '';

	private static $meta_description_override = '';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_handle_probe' ), 0 );
		add_action( 'init', array( __CLASS__, 'maybe_handle_health' ), 0 );
		add_action( 'init', array( __CLASS__, 'maybe_handle_webhook' ), 0 );
		add_action( 'init', array( __CLASS__, 'register_post_type' ) );
		add_action( 'init', array( __CLASS__, 'register_rewrites' ) );
		add_filter( 'query_vars', array( __CLASS__, 'register_query_vars' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'filter_document_title' ), 20 );
		add_action( 'wp_head', array( __CLASS__, 'render_meta_description_override' ), 1 );
		add_shortcode( 'seopul_guestpost_list', array( __CLASS__, 'shortcode_guestpost_list' ) );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_render_guestpost' ) );
	}

	public static function filter_document_title( $title ) {
		if ( '' !== self::$document_title_override ) {
			return self::$document_title_override;
		}
		return $title;
	}

	public static function render_meta_description_override() {
		if ( '' === self::$meta_description_override ) {
			return;
		}
		echo '<meta name="description" content="' . esc_attr( self::$meta_description_override ) . '" />' . "\n";
	}

	public static function register_post_type() {
		if ( post_type_exists( 'guestpost_snw' ) ) {
			return;
		}

		$labels = array(
			'name'          => __( 'Guest Posts', 'seopul' ),
			'singular_name' => __( 'Guest Post', 'seopul' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'has_archive'        => false,
			'show_ui'            => false,
			'exclude_from_search'=> true,
			'publicly_queryable' => false,
			'rewrite'            => false,
			'show_in_rest'       => false,
		);

		register_post_type( 'guestpost_snw', $args );
	}

	public static function maybe_handle_probe() {
		if ( empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		$path      = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( '' !== $home_path && '/' !== $home_path && 0 === strpos( $path, $home_path ) ) {
			$path = '/' . substr( $path, strlen( $home_path ) );
		}
		if ( ! preg_match( '#^/auto-guestpost/([A-Za-z0-9_\-]+)/?$#', $path, $m ) ) {
			return;
		}

		nocache_headers();
		if ( in_array( $m[1], Seopul_Settings::get_domain_keys(), true ) ) {
			status_header( 200 );
		} else {
			status_header( 404 );
		}
		header( 'Content-Length: 0' );
		exit;
	}

	public static function maybe_handle_health() {
		if ( empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}

		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : 'GET';
		$uri    = (string) wp_unslash( $_SERVER['REQUEST_URI'] );
		$header = self::get_request_domain_key();

		$response = self::resolve_health_response( $uri, $header, home_url( '/' ), $method );
		if ( null === $response ) {
			return;
		}

		self::emit_json_response( $response );
	}

	public static function maybe_handle_webhook() {
		if ( empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}

		$uri = (string) wp_unslash( $_SERVER['REQUEST_URI'] );
		if ( null === self::match_prefix_endpoint( $uri, '/_seopul/webhook', home_url( '/' ) ) ) {
			return;
		}

		if ( ! class_exists( 'Seopul_Webhook' ) ) {
			require_once __DIR__ . '/class-seopul-webhook.php';
		}

		$method   = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : 'GET';
		$raw_body = '';
		if ( 'POST' === $method ) {
			$input    = file_get_contents( 'php://input', false, null, 0, Seopul_Webhook::MAX_BODY_BYTES + 1 );
			$raw_body = is_string( $input ) ? $input : '';
		}

		$token    = self::get_request_webhook_token();
		$response = self::resolve_webhook_response( $uri, $token, $raw_body, home_url( '/' ), $method );
		if ( null === $response ) {
			return;
		}

		self::emit_json_response( $response );
	}

	private static function emit_json_response( array $response ) {
		status_header( $response['status'] );
		foreach ( $response['headers'] as $name => $value ) {
			header( $name . ': ' . $value );
		}
		echo wp_json_encode( $response['body'], JSON_UNESCAPED_SLASHES );
		exit;
	}

	private static function match_prefix_endpoint( $request_uri, $suffix, $home_url = null ) {
		$path      = (string) wp_parse_url( (string) $request_uri, PHP_URL_PATH );
		$home_path = (string) wp_parse_url( null !== $home_url ? (string) $home_url : home_url( '/' ), PHP_URL_PATH );
		$home_trim = trim( $home_path, '/' );
		if ( '' !== $home_trim ) {
			$home_prefix = '/' . $home_trim . '/';
			if ( 0 === strpos( $path, $home_prefix ) ) {
				$path = '/' . ltrim( substr( $path, strlen( $home_prefix ) ), '/' );
			}
		}

		$prefix_map = self::get_health_prefix_map();
		if ( empty( $prefix_map ) ) {
			return null;
		}

		foreach ( $prefix_map as $prefix => $keys ) {
			$expected = '/' . $prefix . $suffix;
			if ( $path === $expected || $path === $expected . '/' ) {
				return array(
					'prefix' => $prefix,
					'keys'   => $keys,
				);
			}
		}

		return null;
	}

	public static function resolve_webhook_response( $request_uri, $provided_token, $raw_body, $home_url = null, $method = 'POST' ) {
		$matched = self::match_prefix_endpoint( $request_uri, '/_seopul/webhook', $home_url );
		if ( null === $matched ) {
			return null;
		}

		if ( ! class_exists( 'Seopul_Webhook' ) ) {
			require_once __DIR__ . '/class-seopul-webhook.php';
		}

		return Seopul_Webhook::process_request( $raw_body, $provided_token, $method );
	}

	public static function resolve_health_response( $request_uri, $provided_key, $home_url = null, $method = 'GET' ) {
		if ( 'GET' !== strtoupper( (string) $method ) ) {
			return null;
		}

		$matched = self::match_prefix_endpoint( $request_uri, '/_seopul/health', $home_url );
		if ( null === $matched ) {
			return null;
		}

		$matched_prefix = $matched['prefix'];
		$allowed_keys   = $matched['keys'];

		$headers = array(
			'Content-Type'  => 'application/json',
			'Cache-Control' => 'no-store',
		);

		$provided_key = trim( (string) $provided_key );
		$authorized   = false;
		if ( '' !== $provided_key ) {
			foreach ( $allowed_keys as $expected_key ) {
				$expected_key = trim( (string) $expected_key );
				if ( '' !== $expected_key && hash_equals( $expected_key, $provided_key ) ) {
					$authorized = true;
				}
			}
		}

		if ( ! $authorized ) {
			return array(
				'status'  => 401,
				'headers' => $headers,
				'body'    => array(
					'error' => 'Unauthorized',
				),
			);
		}

		return array(
			'status'  => 200,
			'headers' => $headers,
			'body'    => array(
				'status'       => 'ok',
				'plugin'       => 'wordpress',
				'version'      => defined( 'SEOPUL_PLUGIN_VERSION' ) ? SEOPUL_PLUGIN_VERSION : '1.2.0',
				'prefix_path'  => '/' . $matched_prefix,
				'capabilities' => array( 'guest_post', 'textlink', 'webhook' ),
			),
		);
	}

	private static function get_health_prefix_map() {
		$settings = Seopul_Settings::get_settings();
		$prefixes = isset( $settings['guestpost_prefix'] ) ? $settings['guestpost_prefix'] : array();
		$map      = array();

		if ( is_string( $prefixes ) ) {
			$prefix = trim( $prefixes, "/ \t\n\r\0\x0B" );
			if ( '' !== $prefix ) {
				$map[ $prefix ] = Seopul_Settings::get_domain_keys();
			}
			return $map;
		}

		if ( is_array( $prefixes ) ) {
			foreach ( $prefixes as $dkey => $raw_prefix ) {
				$prefix = trim( (string) $raw_prefix, "/ \t\n\r\0\x0B" );
				$dkey   = trim( (string) $dkey );
				if ( '' === $prefix ) {
					continue;
				}
				if ( ! isset( $map[ $prefix ] ) ) {
					$map[ $prefix ] = array();
				}
				if ( '' !== $dkey && ! in_array( $dkey, $map[ $prefix ], true ) ) {
					$map[ $prefix ][] = $dkey;
				}
			}
		}

		return $map;
	}

	private static function get_request_header_value( $server_key, $header_name ) {
		foreach ( array( $server_key, 'REDIRECT_' . $server_key ) as $key ) {
			if ( isset( $_SERVER[ $key ] ) && is_string( $_SERVER[ $key ] ) ) {
				$val = trim( (string) wp_unslash( $_SERVER[ $key ] ) );
				if ( '' !== $val ) {
					return $val;
				}
			}
		}

		if ( function_exists( 'getallheaders' ) ) {
			$all_headers = getallheaders();
			if ( is_array( $all_headers ) ) {
				foreach ( $all_headers as $name => $value ) {
					if ( 0 === strcasecmp( (string) $name, $header_name ) && is_string( $value ) ) {
						$val = trim( $value );
						if ( '' !== $val ) {
							return $val;
						}
					}
				}
			}
		}

		return '';
	}

	private static function get_request_domain_key() {
		return self::get_request_header_value( 'HTTP_X_DOMAIN_KEY', 'X-Domain-Key' );
	}

	private static function get_request_webhook_token() {
		return self::get_request_header_value( 'HTTP_X_TOKEN', 'X-Token' );
	}

	public static function register_rewrites() {
		$settings = Seopul_Settings::get_settings();
		$prefixes = isset( $settings['guestpost_prefix'] ) ? $settings['guestpost_prefix'] : array();

		if ( is_string( $prefixes ) ) {
			$keys = Seopul_Settings::get_domain_keys();
			if ( ! empty( $keys ) && '' !== trim( $prefixes ) ) {
				$prefixes = array( $keys[0] => $prefixes );
			} else {
				$prefixes = array();
			}
		}

		foreach ( $prefixes as $dkey => $prefix ) {
			$prefix = trim( (string) $prefix, "/ \t\n\r\0\x0B" );
			if ( '' === $prefix ) {
				continue;
			}
			$prefix_regex = preg_quote( $prefix, '#' );

			add_rewrite_rule(
				'^' . $prefix_regex . '/?$',
				'index.php?snw_guest_post=1&snw_mode=list&snw_domain_key=' . urlencode( $dkey ),
				'top'
			);

			add_rewrite_rule(
				'^' . $prefix_regex . '/([^/]+)/?$',
				'index.php?snw_guest_post=1&snw_slug=$matches[1]&snw_domain_key=' . urlencode( $dkey ),
				'top'
			);
		}
	}

	public static function register_query_vars( $vars ) {
		$vars[] = 'snw_guest_post';
		$vars[] = 'snw_slug';
		$vars[] = 'snw_mode';
		$vars[] = 'snw_domain_key';
		return $vars;
	}

	public static function bump_guestpost_cache_version() {
		Seopul_Guestpost_Remote::bump_cache_version();
	}

	public static function maybe_render_guestpost() {
		if ( ! get_query_var( 'snw_guest_post' ) ) {
			return;
		}

		$mode     = (string) get_query_var( 'snw_mode', '' );

		$settings = Seopul_Settings::get_settings();

		$keys = Seopul_Settings::get_domain_keys();
		if ( empty( $keys ) ) {
			self::log_and_404(
				'Guestpost request but domain keys not configured.',
				'error',
				array(
					'snw_slug'    => get_query_var( 'snw_slug' ),
					'request_uri' => isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '',
				)
			);
			return;
		}

		$slug = (string) get_query_var( 'snw_slug', '' );
		$slug = ltrim( $slug, '/' );

		$is_list = ( 'list' === $mode ) || ( '' === $slug );
		$requested_page = $is_list ? self::get_requested_list_page() : 1;

		if ( $is_list ) {
			$list_page_id = isset( $settings['guestpost_list_page_id'] ) ? absint( $settings['guestpost_list_page_id'] ) : 0;
			if ( $list_page_id > 0 ) {
				self::render_builder_page( $list_page_id );
				return;
			}
		}

		$target_key = (string) get_query_var( 'snw_domain_key', '' );
		$data = self::fetch_guestposts_multi( $is_list ? '' : $slug, $is_list ? $requested_page : null, $target_key );
		if ( is_wp_error( $data ) ) {
			$err_code = $data->get_error_code();
			$edata    = $data->get_error_data();
			if ( 'seopul_gp_404' === $err_code ) {
				self::log_and_404(
					'Guestpost API returned 404.',
					'info',
					array(
						'status_code' => is_array( $edata ) && isset( $edata['status_code'] ) ? $edata['status_code'] : 404,
						'body'        => is_array( $edata ) && isset( $edata['body'] ) ? $edata['body'] : '',
						'snw_slug'    => $slug,
						'request_uri' => isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '',
					)
				);
				return;
			}
			if ( 'seopul_gp_json' === $err_code ) {
				self::log_and_404(
					'Guestpost JSON decode failed.',
					'error',
					array(
						'body'        => is_array( $edata ) && isset( $edata['body'] ) ? $edata['body'] : '',
						'snw_slug'    => $slug,
						'request_uri' => isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '',
					)
				);
				return;
			}
			if ( 'seopul_gp_invalid' === $err_code ) {
				self::log_and_404(
					'Invalid guestpost API response.',
					'error',
					array(
						'status_code' => is_array( $edata ) && isset( $edata['status_code'] ) ? $edata['status_code'] : 0,
						'body'        => is_array( $edata ) && isset( $edata['body'] ) ? $edata['body'] : '',
						'snw_slug'    => $slug,
						'request_uri' => isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '',
					)
				);
				return;
			}
			self::log_and_404(
				'Error contacting guest post API.',
				'error',
				array(
					'error'       => $data->get_error_message(),
					'snw_slug'    => $slug,
					'request_uri' => isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '',
				)
			);
			return;
		}

		$mode = isset( $data['mode'] ) ? strtolower( trim( (string) $data['mode'] ) ) : 'detail';

		if ( 'detail' === $mode || ( ! $is_list && 'sample' === $mode ) ) {
			if ( ! $is_list && 'sample' === $mode && isset( $data['content'] ) && is_array( $data['content'] ) ) {
				$body = isset( $data['content']['body'] ) ? (string) $data['content']['body'] : '';
				if ( '' === trim( $body ) ) {
					$data['content']['body'] = self::get_sample_detail_body();
				}
			}

			self::render_detail( $data );
			return;
		}

		self::render_list( $data );
	}

	private static function get_requested_list_page() {
		$page = ( isset( $_GET['snw_gp_page'] ) && is_string( $_GET['snw_gp_page'] ) )
			? absint( wp_unslash( $_GET['snw_gp_page'] ) )
			: 1;
		return max( 1, (int) $page );
	}

	private static function get_guestpost_list_url() {
		$settings = Seopul_Settings::get_settings();

		$list_page_id = isset( $settings['guestpost_list_page_id'] ) ? absint( $settings['guestpost_list_page_id'] ) : 0;
		if ( $list_page_id > 0 ) {
			$permalink = get_permalink( $list_page_id );
			if ( $permalink ) {
				return (string) $permalink;
			}
		}

		$prefixes = isset( $settings['guestpost_prefix'] ) ? $settings['guestpost_prefix'] : array();
		if ( is_string( $prefixes ) ) {
			$prefix = trim( $prefixes );
		} elseif ( is_array( $prefixes ) && ! empty( $prefixes ) ) {
			$current_key = (string) get_query_var( 'snw_domain_key', '' );
			if ( $current_key && isset( $prefixes[ $current_key ] ) ) {
				$prefix = trim( (string) $prefixes[ $current_key ] );
			} else {
				$prefix = trim( (string) current( $prefixes ) );
			}
		} else {
			$prefix = '';
		}

		$prefix = trim( $prefix, "/ \t\n\r\0\x0B" );
		if ( '' !== $prefix ) {
			return trailingslashit( home_url( '/' . $prefix ) );
		}

		return '';
	}

	private static function render_list_pagination( array $pagination, $fallback_current_page = 1 ) {
		$total_pages = isset( $pagination['total_pages'] ) ? absint( $pagination['total_pages'] ) : 0;
		$current_page = isset( $pagination['current_page'] ) ? absint( $pagination['current_page'] ) : absint( $fallback_current_page );

		if ( $total_pages <= 1 ) {
			return '';
		}

		$current_page = max( 1, min( $total_pages, (int) $current_page ) );

		$clean_url = remove_query_arg( array( 'snw_gp_page' ) );

		$prev_page = $current_page - 1;
		$next_page = $current_page + 1;

		$out  = '<nav class="seopul-gp-pagination" aria-label="' . esc_attr__( 'Guest post pagination', 'seopul' ) . '">';

		if ( $prev_page >= 1 ) {
			$out .= '<a class="seopul-gp-pagination__link" href="' . esc_url( add_query_arg( 'snw_gp_page', $prev_page, $clean_url ) ) . '">&#8592;</a>';
		} else {
			$out .= '<span class="seopul-gp-pagination__disabled">&#8592;</span>';
		}

		$window = 2;
		$start  = max( 1, $current_page - $window );
		$end    = min( $total_pages, $current_page + $window );

		$page_numbers = array( 1 );
		for ( $p = $start; $p <= $end; $p++ ) {
			$page_numbers[] = (int) $p;
		}
		$page_numbers[] = (int) $total_pages;
		$page_numbers = array_values( array_unique( array_filter( $page_numbers ) ) );
		sort( $page_numbers );

		$last_added = 0;
		foreach ( $page_numbers as $p ) {
			$p = (int) $p;

			if ( $last_added && $p - $last_added > 1 ) {
				$out .= '<span class="seopul-gp-pagination__disabled">…</span>';
			}

			if ( $p === $current_page ) {
				$out .= '<span class="seopul-gp-pagination__current">' . esc_html( (string) $p ) . '</span>';
			} else {
				$out .= '<a class="seopul-gp-pagination__link" href="' . esc_url( add_query_arg( 'snw_gp_page', $p, $clean_url ) ) . '">' . esc_html( (string) $p ) . '</a>';
			}

			$last_added = $p;
		}

		if ( $next_page <= $total_pages ) {
			$out .= '<a class="seopul-gp-pagination__link" href="' . esc_url( add_query_arg( 'snw_gp_page', $next_page, $clean_url ) ) . '">&#8594;</a>';
		} else {
			$out .= '<span class="seopul-gp-pagination__disabled">&#8594;</span>';
		}

		$out .= '</nav>';
		return (string) $out;
	}

	private static function convert_utc_datetime_to_site_timezone( string $utc_datetime ): string {
		$utc_datetime = trim( $utc_datetime );
		if ( '' === $utc_datetime ) {
			return '';
		}

		$utc_formats = array(
			'Y-m-d H:i:s',
			'Y-m-d H:i',
		);

		$utc_tz = new DateTimeZone( 'UTC' );
		$dt     = false;
		foreach ( $utc_formats as $fmt ) {
			$dt = DateTimeImmutable::createFromFormat( $fmt, $utc_datetime, $utc_tz );
			if ( $dt instanceof DateTimeImmutable ) {
				break;
			}
		}

		if ( ! ( $dt instanceof DateTimeImmutable ) ) {
			return $utc_datetime;
		}

		try {
			if ( function_exists( 'wp_timezone' ) ) {
				return $dt->setTimezone( wp_timezone() )->format( 'Y-m-d H:i' );
			}
			$tz_string = get_option( 'timezone_string' );
			if ( ! $tz_string ) {
				$tz_string = 'UTC';
			}
			return $dt->setTimezone( new DateTimeZone( $tz_string ) )->format( 'Y-m-d H:i' );
		} catch ( Exception $e ) {
			return $utc_datetime;
		}
	}

	private static function render_cards_html( array $items, array $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'heading'          => 'h3',
				'show_image'       => true,
				'show_excerpt'     => true,
				'wrapper_class'    => 'seopul-gp-list',
				'wrapper_style'    => '',
				'article_class'    => 'seopul-gp-item',
				'force_entry_card' => false,
			)
		);

		$heading = in_array( $args['heading'], array( 'h2', 'h3', 'h4' ), true ) ? $args['heading'] : 'h3';

		ob_start();
		echo '<div class="' . esc_attr( (string) $args['wrapper_class'] ) . '" ' . (string) $args['wrapper_style'] . '>';
		foreach ( $items as $item ) {
			$title      = isset( $item['title'] ) ? (string) $item['title'] : '';
			$preview    = isset( $item['preview'] ) ? (string) $item['preview'] : '';
			$image_url  = isset( $item['image_url'] ) ? (string) $item['image_url'] : '';
			$detail_url = isset( $item['detail_url'] ) ? (string) $item['detail_url'] : '';
			$created_at = isset( $item['created_at'] ) ? trim( (string) $item['created_at'] ) : '';
			if ( '' !== $created_at ) {
				$created_at = self::convert_utc_datetime_to_site_timezone( $created_at );
			}

			$article_classes = (string) $args['article_class'];
			if ( ! empty( $args['force_entry_card'] ) ) {
				$article_classes .= ' entry content-bg';
			}

			echo '<article class="' . esc_attr( trim( $article_classes ) ) . '">';
			if ( ! empty( $args['show_image'] ) && '' !== $image_url ) {
				echo '<a class="seopul-gp-item__thumb" href="' . esc_url( $detail_url ) . '">';
				echo '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $title ) . '" />';
				echo '</a>';
			}
			echo '<div class="seopul-gp-item__body">';
			echo '<' . esc_html( $heading ) . ' class="seopul-gp-item__title"><a href="' . esc_url( $detail_url ) . '">' . esc_html( $title ) . '</a></' . esc_html( $heading ) . '>';
			if ( '' !== $created_at ) {
				echo '<p class="seopul-gp-item__meta">' . esc_html( $created_at ) . '</p>';
			}
			if ( ! empty( $args['show_excerpt'] ) && '' !== $preview ) {
				echo '<p class="seopul-gp-item__excerpt">' . esc_html( $preview ) . '</p>';
			}
			echo '</div>';
			echo '</article>';
		}
		echo '</div>';
		return (string) ob_get_clean();
	}

	private static function render_builder_page( $page_id ) {
		$page = get_post( $page_id );
		if ( ! $page || 'publish' !== $page->post_status ) {
			self::log_and_404( 'Guestpost builder page not found or not published.', 'error', array( 'page_id' => $page_id ) );
			return;
		}

		global $wp_query, $wp_the_query, $post;

		$post = $page;
		setup_postdata( $post );

		$wp_query->posts        = array( $page );
		$wp_query->post         = $page;
		$wp_query->found_posts  = 1;
		$wp_query->post_count   = 1;
		$wp_query->max_num_pages = 1;
		$wp_query->current_post = -1;

		$wp_query->queried_object    = $page;
		$wp_query->queried_object_id = (int) $page->ID;
		$wp_query->query_vars['page_id'] = (int) $page->ID;

		$wp_query->is_home     = false;
		$wp_query->is_page     = true;
		$wp_query->is_archive  = false;
		$wp_query->is_singular = true;
		$wp_query->is_single   = false;
		$wp_query->is_404      = false;

		status_header( 200 );
		nocache_headers();

		$template = get_page_template();
		if ( ! $template ) {
			$template = get_query_template( 'page', array( 'page.php', 'singular.php', 'index.php' ) );
		}

		if ( ! $template ) {

			echo apply_filters( 'the_content', $page->post_content );
			wp_reset_postdata();
			exit;
		}

		include $template;
		wp_reset_postdata();
		exit;
	}

	public static function shortcode_guestpost_list( $atts ) {
		$atts = shortcode_atts(
			array(
				'layout'      => 'grid',
				'columns'     => 3,
				'show_image'  => 1,
				'show_excerpt'=> 1,
				'domain_key'  => '',
			),
			$atts,
			'seopul_guestpost_list'
		);

		$keys = Seopul_Settings::get_domain_keys();
		if ( empty( $keys ) ) {
			return '';
		}

		$layout       = ( 'grid' === $atts['layout'] ) ? 'grid' : 'list';
		$columns      = max( 1, min( 6, absint( $atts['columns'] ) ) );
		$show_image   = ! empty( $atts['show_image'] );
		$show_excerpt = ! empty( $atts['show_excerpt'] );
		$target_key   = isset( $atts['domain_key'] ) ? trim( (string) $atts['domain_key'] ) : '';

		if ( '' === $target_key ) {
			$target_key = (string) get_query_var( 'snw_domain_key', '' );
		}

		$requested_page = self::get_requested_list_page();
		$data = self::fetch_guestposts_multi( '', $requested_page, $target_key );
		if ( is_wp_error( $data ) ) {
			return '';
		}

		$items = array();
		if ( isset( $data['related'] ) && is_array( $data['related'] ) ) {
			$items = $data['related'];
		} elseif ( isset( $data['items'] ) && is_array( $data['items'] ) ) {
			$items = $data['items'];
		}
		if ( empty( $items ) ) {
			if ( class_exists( 'Seopul_Logger' ) ) {
				Seopul_Logger::log(
					'Guestpost list empty.',
					'info',
					array(
						'request_uri' => isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '',
					)
				);
			}
			ob_start();

			echo '<div class="seopul-gp-list seopul-gp-list--empty">';
			echo '<p class="seopul-gp-list-empty">' . esc_html__( 'No guest posts to show yet.', 'seopul' ) . '</p>';
			echo '</div>';
			if ( isset( $data['pagination'] ) && is_array( $data['pagination'] ) ) {
				echo self::render_list_pagination( $data['pagination'], $requested_page );
			}
			return (string) ob_get_clean();
		}

		$wrapper_class = 'seopul-gp-list seopul-gp-list--' . $layout;
		$wrapper_style = ( 'grid' === $layout )
			? 'style="--seopul-gp-grid-columns:' . (int) $columns . ';"'
			: '';

		ob_start();

		echo self::render_cards_html(
			$items,
			array(
				'heading'       => 'h3',
				'show_image'    => $show_image,
				'show_excerpt'  => $show_excerpt,
				'wrapper_class' => $wrapper_class,
				'wrapper_style' => $wrapper_style,
			)
		);
		if ( isset( $data['pagination'] ) && is_array( $data['pagination'] ) ) {
			echo self::render_list_pagination( $data['pagination'], $requested_page );
		}
		return (string) ob_get_clean();
	}

	public static function fetch_guestposts_multi( $slug = '', $api_page = null, $target_key = '' ) {
		$keys = Seopul_Settings::get_domain_keys();
		if ( empty( $keys ) ) {
			return new WP_Error( 'seopul_gp_no_key', 'No domain keys configured.' );
		}

		if ( '' !== $target_key && in_array( $target_key, $keys, true ) ) {
			$keys = array( $target_key );
		}

		$base_url = rtrim( (string) SEOPUL_GUESTPOST_API_BASE_URL, '/' );
		$is_list  = ( '' === $slug );

		$merged_items = array();
		$max_total_pages = 0;
		$current_page = $api_page ? $api_page : 1;
		$last_error = null;
		$any_success = false;
		$successful_data = null;

		foreach ( $keys as $key ) {
			$api_url = self::build_api_url( $base_url, $key, $slug, $api_page );
			$data = Seopul_Guestpost_Remote::fetch_json_cached( $api_url, $base_url );

			if ( is_wp_error( $data ) ) {
				$last_error = $data;
				continue;
			}

			$mode = isset( $data['mode'] ) ? strtolower( trim( (string) $data['mode'] ) ) : 'detail';

			if ( ! $is_list && in_array( $mode, array( 'detail', 'sample' ), true ) && isset( $data['content'] ) && is_array( $data['content'] ) ) {
				return $data;
			}

			if ( $is_list ) {
				$any_success = true;
				$successful_data = $data;

				$items = array();
				if ( isset( $data['related'] ) && is_array( $data['related'] ) ) {
					$items = $data['related'];
				} elseif ( isset( $data['items'] ) && is_array( $data['items'] ) ) {
					$items = $data['items'];
				}
				$merged_items = array_merge( $merged_items, $items );

				if ( isset( $data['pagination']['total_pages'] ) ) {
					$max_total_pages = max( $max_total_pages, (int) $data['pagination']['total_pages'] );
				}
			}
		}

		if ( ! $is_list ) {
			return $last_error ? $last_error : new WP_Error( 'seopul_gp_404', 'Post not found in any publisher.', array( 'status_code' => 404 ) );
		}

		if ( ! $any_success ) {
			return $last_error ? $last_error : new WP_Error( 'seopul_gp_error', 'Failed to fetch list from any publisher.' );
		}

		$successful_data['items'] = $merged_items;
		unset($successful_data['related']);
		$successful_data['pagination'] = array(
			'current_page' => $current_page,
			'total_pages'  => $max_total_pages,
		);

		return $successful_data;
	}

	private static function build_api_url( $base_url, $domain_key, $slug, $api_page = null ) {
		$endpoint = rtrim( $base_url, '/' ) . '/api/v1/public/guest-post/json';

		$args = array(
			'domain_key' => $domain_key,
		);

		if ( '' !== $slug ) {
			$args['slug'] = $slug;
		}

		if ( null !== $api_page ) {
			$args['page'] = max( 1, absint( $api_page ) );
		}

		return add_query_arg( $args, $endpoint );
	}

	private static function render_detail( array $data ) {
		if ( empty( $data['content'] ) || ! is_array( $data['content'] ) ) {
			self::log_and_404(
				'Guestpost detail missing content.',
				'error',
				array( 'data' => $data )
			);
			return;
		}

		$content = $data['content'];

		$api_body = isset( $content['body'] ) ? (string) $content['body'] : '';

		$post_arr = array(
			'ID'           => 0,
			'post_title'   => isset( $content['title'] ) ? (string) $content['title'] : '',
			'post_name'    => isset( $content['slug'] ) ? (string) $content['slug'] : '',
			'post_content' => $api_body,
			'post_excerpt' => isset( $content['description'] ) ? (string) $content['description'] : '',
			'post_status'  => 'publish',

			'post_type'    => 'post',
		);

		$post_obj = new WP_Post( (object) $post_arr );

		global $wp_query, $wp_the_query, $post;

		$wp_query->posts       = array( $post_obj );
		$wp_query->post        = $post_obj;
		$wp_query->found_posts = 1;
		$wp_query->post_count  = 1;
		$wp_query->max_num_pages = 1;
		$wp_query->current_post  = -1;
		$wp_query->in_the_loop   = false;
		$wp_query->rewind_posts();

		$wp_query->is_home     = false;
		$wp_query->is_page     = false;
		$wp_query->is_archive  = false;
		$wp_query->is_singular = true;
		$wp_query->is_single   = true;
		$wp_query->is_404      = false;

		$post = $post_obj;
		setup_postdata( $post_obj );

		if ( '' !== (string) $post_obj->post_title ) {
			self::$document_title_override = (string) $post_obj->post_title;
		}
		if ( isset( $content['description'] ) ) {
			self::$meta_description_override = trim( (string) $content['description'] );
		}

		if ( $wp_the_query instanceof WP_Query ) {
			$wp_the_query->posts         = $wp_query->posts;
			$wp_the_query->post          = $wp_query->post;
			$wp_the_query->found_posts   = $wp_query->found_posts;
			$wp_the_query->post_count    = $wp_query->post_count;
			$wp_the_query->max_num_pages = $wp_query->max_num_pages;
			$wp_the_query->current_post  = $wp_query->current_post;
			$wp_the_query->in_the_loop   = $wp_query->in_the_loop;
			$wp_the_query->is_home       = $wp_query->is_home;
			$wp_the_query->is_page       = $wp_query->is_page;
			$wp_the_query->is_archive    = $wp_query->is_archive;
			$wp_the_query->is_singular   = $wp_query->is_singular;
			$wp_the_query->is_single     = $wp_query->is_single;
			$wp_the_query->is_404        = $wp_query->is_404;
			$wp_the_query->rewind_posts();
		}

		status_header( 200 );
		nocache_headers();

		if ( function_exists( 'get_header' ) ) {
			get_header();
		}

		echo '<main id="primary" class="seopul-guestpost-detail-page">';
		echo '<div class="seopul-guestpost-layout">';
		echo '<article class="seopul-guestpost-article">';
		echo '<header class="seopul-guestpost-header">';
		echo '<h1 class="seopul-guestpost-title">' . esc_html( $post_obj->post_title ) . '</h1>';
		echo '<p class="seopul-guestpost-title">' . esc_html( $post_obj->post_excerpt ) . '</p>';
		echo '</header>';
		echo '<div class="seopul-guestpost-content entry-content">';
		echo apply_filters( 'the_content', $post_obj->post_content );
		echo '</div>';
		echo '</article>';

		self::render_related_section( $data );

		echo '</div>';
		echo '</main>';

		if ( function_exists( 'get_footer' ) ) {
			get_footer();
		}

		wp_reset_postdata();
		exit;
	}

	private static function render_related_section( array $data ) {
		$related = array();
		if ( isset( $data['related'] ) && is_array( $data['related'] ) && ! empty( $data['related'] ) ) {
			$related = $data['related'];
		}

		if ( empty( $related ) ) {
			echo '<section class="seopul-gp-related-section">';
			$list_url = self::get_guestpost_list_url();
			echo '<div class="seopul-gp-related-header">';
			echo '<h2 class="seopul-gp-related-title">' . esc_html__( 'Related Posts', 'seopul' ) . '</h2>';
			if ( '' !== $list_url ) {
				echo '<a class="seopul-gp-related-viewmore" href="' . esc_url( $list_url ) . '">' . esc_html__( 'View more', 'seopul' ) . '</a>';
			}
			echo '</div>';
			echo '<p class="seopul-gp-related-empty">' . esc_html__( 'No content available.', 'seopul' ) . '</p>';
			echo '</section>';
			return;
		}

		echo '<section class="seopul-gp-related-section">';
		$list_url = self::get_guestpost_list_url();
		echo '<div class="seopul-gp-related-header">';
		echo '<h2 class="seopul-gp-related-title">' . esc_html__( 'Related Posts', 'seopul' ) . '</h2>';
		if ( '' !== $list_url ) {
			echo '<a class="seopul-gp-related-viewmore" href="' . esc_url( $list_url ) . '">' . esc_html__( 'View more', 'seopul' ) . '</a>';
		}
		echo '</div>';
		echo self::render_cards_html(
			$related,
			array(
				'heading'          => 'h3',
				'show_image'       => true,
				'show_excerpt'     => true,
				'wrapper_class'    => 'seopul-gp-related-grid',
				'force_entry_card' => false,
			)
		);
		echo '</section>';
	}

	private static function render_list( array $data ) {
		$items = array();

		if ( isset( $data['related'] ) && is_array( $data['related'] ) ) {
			$items = $data['related'];
		} elseif ( isset( $data['items'] ) && is_array( $data['items'] ) ) {
			$items = $data['items'];
		}

		$site_title = '';
		$site_desc  = '';
		if ( isset( $data['site'] ) && is_array( $data['site'] ) ) {
			$site_title = isset( $data['site']['site_title'] ) ? trim( (string) $data['site']['site_title'] ) : '';
			$site_desc  = isset( $data['site']['description'] ) ? trim( (string) $data['site']['description'] ) : '';
		}

		if ( empty( $items ) ) {
			$api_list_payload = isset( $data['items'] ) || isset( $data['related'] )
				|| ( isset( $data['mode'] ) && 'list' === strtolower( trim( (string) $data['mode'] ) ) );
			if ( $api_list_payload && class_exists( 'Seopul_Logger' ) ) {
				Seopul_Logger::log(
					'Guestpost list empty.',
					'info',
					array(
						'request_uri' => isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '',
					)
				);
			}
		}

		if ( '' !== $site_title ) {
			self::$document_title_override = $site_title;
		}
		if ( '' !== $site_desc ) {
			self::$meta_description_override = $site_desc;
		}

		status_header( 200 );
		nocache_headers();

		if ( function_exists( 'get_header' ) ) {
			get_header();
		}

		echo '<main id="primary" class="seopul-guestpost-list-page">';
		echo '<div class="seopul-guestpost-layout">';
		echo '<h1 class="seopul-guestpost-list-title">' . esc_html( '' !== $site_title ? $site_title : __( 'Guest Posts', 'seopul' ) ) . '</h1>';
		if ( '' !== $site_desc ) {
			echo '<p class="seopul-guestpost-list-description">' . esc_html( $site_desc ) . '</p>';
		}

		if ( ! empty( $items ) ) {
			echo self::render_cards_html(
				$items,
				array(
					'heading'          => 'h2',
					'show_image'       => true,
					'show_excerpt'     => true,
					'wrapper_class'    => 'seopul-gp-list seopul-gp-list--grid',
					'force_entry_card' => false,
				)
			);
		} else {
			echo '<div class="seopul-gp-list seopul-gp-list--empty">';
			echo '<p class="seopul-gp-list-empty">' . esc_html__( 'No guest posts to show yet.', 'seopul' ) . '</p>';
			echo '</div>';
		}
		$requested_page = self::get_requested_list_page();
		if ( isset( $data['pagination'] ) && is_array( $data['pagination'] ) ) {
			echo self::render_list_pagination( $data['pagination'], $requested_page );
		}
		echo '</div>';
		echo '</main>';

		if ( function_exists( 'get_footer' ) ) {
			get_footer();
		}

		exit;
	}

	private static function get_sample_detail_body() {
		return <<<HTML
<div class="google-doc-content">
	<h3><strong>How to Use This Feature</strong></h3>
	<p>You can display your guest posts with a simple Wordpress plugin integration. Use your Domain key to access and showcase guest post content.</p>
	<h3><strong>Key Benefits</strong></h3>
	<ul>
		<li>Easy integration with your existing website</li>
		<li>Automatic content synchronization</li>
		<li>Responsive design for all devices</li>
		<li>SEO-friendly content structure</li>
		<li>Customizable display options</li>
	</ul>
	<p>&nbsp;</p>
	<p>To see your guest posts, return to the main listing page.</p>
	<p>&nbsp;</p>
</div>
HTML;
	}

	private static function log_and_404( $message, $level = 'error', $context = array() ) {
		if ( class_exists( 'Seopul_Logger' ) ) {
			Seopul_Logger::log( $message, $level, $context );
		}

		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
	}
}
