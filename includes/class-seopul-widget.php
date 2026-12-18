<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Sidebar_Widget extends WP_Widget {

	public function __construct() {
		$widget_ops = array(
			'classname'   => 'seopul_sidebar_widget',
			'description' => __( 'Display SEOPul textlinks in your sidebar.', 'seopul' ),
		);
		parent::__construct( 'seopul_sidebar_widget', __( 'SEOPul Textlinks', 'seopul' ), $widget_ops );
	}

	public function widget( $args, $instance ) {
		if ( ! Seopul_Settings::is_placement_enabled( 'sidebar' ) ) {
			return;
		}

		$links = Seopul_Placements::get_links();
		if ( empty( $links ) ) {
			return;
		}

		$rendered = Seopul_Placements::render_links( $links, 'sidebar' );
		if ( '' === $rendered ) {
			return;
		}

		$title = isset( $instance['title'] ) ? $instance['title'] : '';

		echo $args['before_widget'];
		if ( ! empty( $title ) ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
		}
		echo '<div class="seopul-sidebar-widget-wrapper">' . $rendered . '</div>';
		echo $args['after_widget'];
	}

	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : '';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'seopul' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
		</p>
		<p class="description">
			<?php esc_html_e( 'This widget displays SEOPul textlinks configured for the sidebar placement. Enable the sidebar placement in SEOPul settings first.', 'seopul' ); ?>
		</p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		$instance          = array();
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		return $instance;
	}
}
