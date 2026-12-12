<?php
/**
 * The classic widget. Each widget can change the settings for itself; empty
 * fields follow Settings > Divisional Maps.
 *
 * @package Interactive_Divisional_Maps_BD
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map widget. The id base "bd_divisional_maps" is kept from version 2.
 */
class Interactive_Divisional_Maps_BD_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			Interactive_Divisional_Maps_BD::WIDGET_ID_BASE,
			__( 'Bangladesh Map', 'interactive-divisional-maps-bangladesh' ),
			array(
				'description'                 => __( 'An interactive map of Bangladesh with 8 clickable divisions.', 'interactive-divisional-maps-bangladesh' ),
				'customize_selective_refresh' => true,
				'show_instance_in_rest'       => true,
			)
		);
	}

	/**
	 * Values kept per widget.
	 *
	 * @return array
	 */
	private function fields() {
		return array(
			'title'   => '',
			'preset'  => '',
			'labels'  => '',
			'pins'    => '',
			'tooltip' => '',
			'active'  => '',
			'links'   => array(),
		);
	}

	/**
	 * Front end.
	 *
	 * @param array $args     Sidebar arguments.
	 * @param array $instance Widget values.
	 */
	public function widget( $args, $instance ) {
		$instance = wp_parse_args( is_array( $instance ) ? $instance : array(), $this->fields() );
		$title    = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme markup.
		if ( '' !== (string) $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme markup.
		}
		echo Interactive_Divisional_Maps_BD::render( $instance ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while built.
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme markup.
	}

	/**
	 * Admin form.
	 *
	 * @param array $instance Widget values.
	 * @return void
	 */
	public function form( $instance ) {
		$instance  = wp_parse_args( is_array( $instance ) ? $instance : array(), $this->fields() );
		$divisions = Interactive_Divisional_Maps_BD::divisions();
		$options   = Interactive_Divisional_Maps_BD::get_options();
		$default   = __( 'As in settings', 'interactive-divisional-maps-bangladesh' );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'interactive-divisional-maps-bangladesh' ); ?></label>
			<input class="widefat" type="text" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $instance['title'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'preset' ) ); ?>"><?php esc_html_e( 'Colours:', 'interactive-divisional-maps-bangladesh' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'preset' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'preset' ) ); ?>">
				<option value=""><?php echo esc_html( $default ); ?></option>
				<?php foreach ( Interactive_Divisional_Maps_BD::presets() as $key => $preset ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $instance['preset'], $key ); ?>><?php echo esc_html( $preset['name'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
		$selects = array(
			'labels'  => array(
				'label'   => __( 'Names:', 'interactive-divisional-maps-bangladesh' ),
				'choices' => array(
					'bn'   => __( 'Bangla', 'interactive-divisional-maps-bangladesh' ),
					'en'   => __( 'English', 'interactive-divisional-maps-bangladesh' ),
					'none' => __( 'None', 'interactive-divisional-maps-bangladesh' ),
				),
			),
			'pins'    => array(
				'label'   => __( 'Pins:', 'interactive-divisional-maps-bangladesh' ),
				'choices' => array(
					'yes' => __( 'Show', 'interactive-divisional-maps-bangladesh' ),
					'no'  => __( 'Hide', 'interactive-divisional-maps-bangladesh' ),
				),
			),
			'tooltip' => array(
				'label'   => __( 'Tooltip:', 'interactive-divisional-maps-bangladesh' ),
				'choices' => array(
					'yes' => __( 'Show', 'interactive-divisional-maps-bangladesh' ),
					'no'  => __( 'Hide', 'interactive-divisional-maps-bangladesh' ),
				),
			),
			'active'  => array(
				'label'   => __( 'Highlight a division:', 'interactive-divisional-maps-bangladesh' ),
				'choices' => wp_list_pluck( $divisions, 'en' ),
				'none'    => __( 'None (or the current page)', 'interactive-divisional-maps-bangladesh' ),
			),
		);
		foreach ( $selects as $key => $select ) :
			?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>"><?php echo esc_html( $select['label'] ); ?></label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>">
					<option value=""><?php echo esc_html( $select['none'] ?? $default ); ?></option>
					<?php foreach ( $select['choices'] as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( (string) $instance[ $key ], (string) $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
		<?php endforeach; ?>
		<details>
			<summary><?php esc_html_e( 'Links for this widget', 'interactive-divisional-maps-bangladesh' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Leave empty to use the link from the settings (shown in grey).', 'interactive-divisional-maps-bangladesh' ); ?></p>
			<?php foreach ( $divisions as $key => $names ) : ?>
				<p>
					<label for="<?php echo esc_attr( $this->get_field_id( 'link-' . $key ) ); ?>"><?php echo esc_html( $names['en'] ); ?>:</label>
					<input class="widefat" type="text" inputmode="url" id="<?php echo esc_attr( $this->get_field_id( 'link-' . $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'links' ) . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $instance['links'][ $key ] ?? '' ); ?>" placeholder="<?php echo esc_attr( $options['links'][ $key ] ); ?>">
				</p>
			<?php endforeach; ?>
		</details>
		<p class="description">
			<?php
			printf(
				/* translators: %s: link to the settings page */
				esc_html__( 'More choices, such as your own colours, are in %s.', 'interactive-divisional-maps-bangladesh' ),
				'<a href="' . esc_url( admin_url( 'options-general.php?page=interactive-divisional-maps-bangladesh' ) ) . '">' . esc_html__( 'Settings > Divisional Maps', 'interactive-divisional-maps-bangladesh' ) . '</a>'
			);
			?>
		</p>
		<?php
	}

	/**
	 * Save one widget. Never touches the global settings.
	 *
	 * @param array $new_instance New values.
	 * @param array $old_instance Old values.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$new   = is_array( $new_instance ) ? $new_instance : array();
		$clean = array(
			'title' => sanitize_text_field( $new['title'] ?? '' ),
			'_v3'   => 1,
		);

		$presets         = Interactive_Divisional_Maps_BD::presets();
		$clean['preset'] = isset( $new['preset'], $presets[ $new['preset'] ] ) ? $new['preset'] : '';
		$clean['labels'] = in_array( $new['labels'] ?? '', array( 'bn', 'en', 'none' ), true ) ? $new['labels'] : '';
		foreach ( array( 'pins', 'tooltip' ) as $key ) {
			$clean[ $key ] = in_array( $new[ $key ] ?? '', array( 'yes', 'no' ), true ) ? $new[ $key ] : '';
		}
		$clean['active'] = in_array( $new['active'] ?? '', Interactive_Divisional_Maps_BD::division_keys(), true ) ? $new['active'] : '';

		$clean['links'] = array();
		foreach ( Interactive_Divisional_Maps_BD::division_keys() as $division ) {
			$link = Interactive_Divisional_Maps_BD::sanitize_link( $new['links'][ $division ] ?? '' );
			if ( '' !== $link ) {
				$clean['links'][ $division ] = $link;
			}
		}
		return $clean;
	}
}
