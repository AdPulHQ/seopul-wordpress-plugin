<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Admin_View {

	public static function important_integration_notice( $notice_id ) {
		$notice_id = (string) $notice_id;
		if ( ! preg_match( '/^[A-Za-z][A-Za-z0-9_-]*$/', $notice_id ) ) {
			return;
		}
		$seopul_integration_notice_id = $notice_id;
		$template                     = SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/views/part-important-integration-notice.php';
		if ( is_readable( $template ) ) {
			require $template;
		}
	}

	private static function section_title_inner( $title, $args ) {
		if ( $args['emoji'] !== '' || $args['dashicon'] !== '' ) {
			echo '<span class="seopul-settings-group-title-leading" aria-hidden="true">';
			if ( $args['dashicon'] !== '' ) {
				printf( '<span class="dashicons %s" aria-hidden="true"></span>', esc_attr( $args['dashicon'] ) );
			} else {
				printf( '<span class="seopul-settings-group-title-emoji">%s</span>', esc_html( $args['emoji'] ) );
			}
			echo '</span>';
		}
		printf( '<span class="seopul-settings-group-title-text">%s</span>', esc_html( $title ) );
	}

	public static function collapsible_section_start( $title, $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'emoji'       => '',
				'dashicon'    => '',
				'id'          => '',
				'expanded'    => false,
				'extra_class' => '',
			)
		);

		$slug = sanitize_title( (string) $args['id'] );
		if ( '' === $slug ) {
			$slug = 'section';
		}

		$body_id = 'seopul-collapsible-body-' . $slug;
		$expanded = (bool) $args['expanded'];

		$classes = array( 'seopul-settings-group', 'seopul-settings-group--collapsible' );
		if ( $expanded ) {
			$classes[] = 'seopul-settings-group--expanded';
		}
		if ( '' !== $args['extra_class'] ) {
			$classes[] = $args['extra_class'];
		}

		printf( '<div class="%s" data-seopul-collapsible>', esc_attr( implode( ' ', array_filter( $classes ) ) ) );

		echo '<div class="seopul-settings-group-heading">';
		echo '<h2 class="seopul-settings-group-title seopul-settings-group-title--collapsible">';
		printf(
			'<button type="button" class="button seopul-collapsible-toggle seopul-collapsible-toggle--full-row" aria-expanded="%s" aria-controls="%s" data-seopul-collapsible-toggle>',
			$expanded ? 'true' : 'false',
			esc_attr( $body_id )
		);
		echo '<span class="seopul-collapsible-toggle__label">';
		self::section_title_inner( $title, $args );
		echo '</span>';
		echo '<span class="dashicons dashicons-arrow-down-alt2 seopul-collapsible-toggle__chevron" aria-hidden="true"></span>';
		echo '</button>';
		echo '</h2>';
		echo '</div>';

		printf(
			'<div id="%s" class="seopul-settings-group-collapsible-body"%s>',
			esc_attr( $body_id ),
			$expanded ? '' : ' hidden'
		);
	}

	public static function collapsible_section_end() {
		echo '</div></div>';
	}
}
