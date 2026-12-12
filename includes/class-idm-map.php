<?php
/**
 * The map: settings, rendering, shortcode, block and upgrade routine.
 *
 * @package Interactive_Divisional_Maps_BD
 */

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin class. The class name is kept from version 2 so code that
 * called Interactive_Divisional_Maps_BD::get_options() keeps working.
 */
class Interactive_Divisional_Maps_BD {

	const OPTION_NAME     = 'bd_divisional_maps_options';
	const VERSION_OPTION  = 'bd_divisional_maps_version';
	const WIDGET_ID_BASE  = 'bd_divisional_maps';
	const MIGRATION_OPTION = 'bd_divisional_maps_widget_migrated_2_0_0';
	const RECOVERY_OPTION  = 'bd_divisional_maps_widget_recovered_2_0_0';

	/**
	 * Map path data, loaded on first use.
	 *
	 * @var array|null
	 */
	private static $map_data = null;

	/**
	 * Division keys, in alphabetical order.
	 *
	 * @return string[]
	 */
	public static function division_keys() {
		return array( 'barisal', 'chittagong', 'dhaka', 'khulna', 'mymensingh', 'rajshahi', 'rangpur', 'sylhet' );
	}

	/**
	 * Division names in English (translatable) and Bangla.
	 *
	 * @return array<string, array{en: string, bn: string}>
	 */
	public static function divisions() {
		$divisions = array(
			'barisal'    => array( 'en' => __( 'Barishal', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'বরিশাল' ),
			'chittagong' => array( 'en' => __( 'Chattogram', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'চট্টগ্রাম' ),
			'dhaka'      => array( 'en' => __( 'Dhaka', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'ঢাকা' ),
			'khulna'     => array( 'en' => __( 'Khulna', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'খুলনা' ),
			'mymensingh' => array( 'en' => __( 'Mymensingh', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'ময়মনসিংহ' ),
			'rajshahi'   => array( 'en' => __( 'Rajshahi', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'রাজশাহী' ),
			'rangpur'    => array( 'en' => __( 'Rangpur', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'রংপুর' ),
			'sylhet'     => array( 'en' => __( 'Sylhet', 'interactive-divisional-maps-bangladesh' ), 'bn' => 'সিলেট' ),
		);

		/**
		 * Filters the division names.
		 *
		 * @param array $divisions Division key => array( 'en' => name, 'bn' => name ).
		 */
		return apply_filters( 'idm_bd_divisions', $divisions );
	}

	/**
	 * Colour keys and their default (green) values.
	 *
	 * @return array<string, string>
	 */
	public static function color_keys() {
		return array( 'land_color', 'hover_color', 'active_color', 'river_color', 'border_color', 'label_color', 'pin_color' );
	}

	/**
	 * Colour presets.
	 *
	 * @return array<string, array>
	 */
	public static function presets() {
		$presets = array(
			'green'  => array(
				'name'         => __( 'Green (default)', 'interactive-divisional-maps-bangladesh' ),
				'land_color'   => '#367445',
				'hover_color'  => '#9a1515',
				'active_color' => '#9a1515',
				'river_color'  => '#787878',
				'border_color' => '#ffffff',
				'label_color'  => '#ffffff',
				'pin_color'    => '#ffffff',
			),
			'flag'   => array(
				'name'         => __( 'Flag', 'interactive-divisional-maps-bangladesh' ),
				'land_color'   => '#006a4e',
				'hover_color'  => '#f42a41',
				'active_color' => '#f42a41',
				'river_color'  => '#8fc7b4',
				'border_color' => '#ffffff',
				'label_color'  => '#ffffff',
				'pin_color'    => '#ffffff',
			),
			'blue'   => array(
				'name'         => __( 'Blue', 'interactive-divisional-maps-bangladesh' ),
				'land_color'   => '#1d4f91',
				'hover_color'  => '#d97706',
				'active_color' => '#d97706',
				'river_color'  => '#93c5fd',
				'border_color' => '#ffffff',
				'label_color'  => '#ffffff',
				'pin_color'    => '#ffffff',
			),
			'maroon' => array(
				'name'         => __( 'Maroon', 'interactive-divisional-maps-bangladesh' ),
				'land_color'   => '#7f1d1d',
				'hover_color'  => '#15803d',
				'active_color' => '#15803d',
				'river_color'  => '#d6b4b4',
				'border_color' => '#ffffff',
				'label_color'  => '#ffffff',
				'pin_color'    => '#ffffff',
			),
			'light'  => array(
				'name'         => __( 'Light', 'interactive-divisional-maps-bangladesh' ),
				'land_color'   => '#e5e7eb',
				'hover_color'  => '#2563eb',
				'active_color' => '#2563eb',
				'river_color'  => '#93c5fd',
				'border_color' => '#9ca3af',
				'label_color'  => '#1f2937',
				'pin_color'    => '#1f2937',
			),
			'dark'   => array(
				'name'         => __( 'Dark', 'interactive-divisional-maps-bangladesh' ),
				'land_color'   => '#1f2937',
				'hover_color'  => '#f59e0b',
				'active_color' => '#f59e0b',
				'river_color'  => '#64748b',
				'border_color' => '#94a3b8',
				'label_color'  => '#f9fafb',
				'pin_color'    => '#f9fafb',
			),
		);

		/**
		 * Filters the colour presets.
		 *
		 * @param array $presets Preset key => array( 'name' => label, colour key => hex ).
		 */
		return apply_filters( 'idm_bd_presets', $presets );
	}

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function default_options() {
		$presets  = self::presets();
		$defaults = array(
			'title'       => 'বাংলাদেশের মানচিত্র',
			'labels'      => 'bn',
			'pins'        => 1,
			'shadow'      => 1,
			'tooltip'     => 1,
			'new_tab'     => 0,
			'auto_active' => 1,
			'max_width'   => 0,
			'links'       => array_fill_keys( self::division_keys(), '' ),
			'colors'      => array_fill_keys( self::division_keys(), '' ),
			'tooltips'    => array_fill_keys( self::division_keys(), '' ),
		);
		foreach ( self::color_keys() as $key ) {
			$defaults[ $key ] = $presets['green'][ $key ] ?? '#367445';
		}
		return $defaults;
	}

	/**
	 * Saved settings merged with defaults.
	 *
	 * @return array
	 */
	public static function get_options() {
		$saved = get_option( self::OPTION_NAME, array() );
		$saved = is_array( $saved ) ? $saved : array();
		$out   = wp_parse_args( $saved, self::default_options() );
		foreach ( array( 'links', 'colors', 'tooltips' ) as $group ) {
			$out[ $group ] = wp_parse_args( is_array( $out[ $group ] ) ? $out[ $group ] : array(), array_fill_keys( self::division_keys(), '' ) );
		}
		return $out;
	}

	/**
	 * Clean a link: an absolute URL, a site-relative path or an in-page anchor.
	 * A lone "#" (the version 2 placeholder) means no link.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function sanitize_link( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value || '#' === $value ) {
			return '';
		}
		if ( '#' === $value[0] ) {
			return '#' . sanitize_title( substr( $value, 1 ) );
		}
		return esc_url_raw( $value, array( 'http', 'https', 'mailto', 'tel' ) );
	}

	/**
	 * Settings API sanitize callback.
	 *
	 * @param mixed $raw Submitted values.
	 * @return array
	 */
	public static function sanitize_options( $raw ) {
		$raw      = is_array( $raw ) ? wp_unslash( $raw ) : array();
		$defaults = self::default_options();
		$clean    = array();

		$clean['title'] = isset( $raw['title'] ) ? sanitize_text_field( $raw['title'] ) : $defaults['title'];
		foreach ( self::color_keys() as $key ) {
			$color         = isset( $raw[ $key ] ) ? sanitize_hex_color( $raw[ $key ] ) : '';
			$clean[ $key ] = $color ? $color : $defaults[ $key ];
		}
		$clean['labels'] = isset( $raw['labels'] ) && in_array( $raw['labels'], array( 'bn', 'en', 'none' ), true ) ? $raw['labels'] : 'bn';
		foreach ( array( 'pins', 'shadow', 'tooltip', 'new_tab', 'auto_active' ) as $key ) {
			$clean[ $key ] = empty( $raw[ $key ] ) ? 0 : 1;
		}
		$clean['max_width'] = isset( $raw['max_width'] ) ? min( 2000, absint( $raw['max_width'] ) ) : 0;

		foreach ( self::division_keys() as $division ) {
			$clean['links'][ $division ]    = self::sanitize_link( $raw['links'][ $division ] ?? '' );
			$color                          = sanitize_hex_color( (string) ( $raw['colors'][ $division ] ?? '' ) );
			$clean['colors'][ $division ]   = $color ? $color : '';
			$clean['tooltips'][ $division ] = sanitize_text_field( (string) ( $raw['tooltips'][ $division ] ?? '' ) );
		}
		return $clean;
	}

	/* ------------------------------------------------------------------
	 * Arguments: settings < widget / shortcode / block.
	 * ------------------------------------------------------------------ */

	/**
	 * Turn shortcode, widget or block values into full render arguments.
	 * Empty values fall back to the saved settings.
	 *
	 * Accepted keys: preset, the colour keys, labels (bn|en|none), pins,
	 * shadow, tooltip, new_tab, auto_active (yes|no|1|0), active (a division),
	 * max_width, class, a division key (its link), {division}_color,
	 * links (array) and colors (array).
	 *
	 * @param array $input Overrides.
	 * @return array
	 */
	public static function resolve_args( $input ) {
		$input = is_array( $input ) ? $input : array();
		$args  = self::get_options();

		$preset = isset( $input['preset'] ) ? sanitize_key( $input['preset'] ) : '';
		$all    = self::presets();
		if ( $preset && isset( $all[ $preset ] ) ) {
			foreach ( self::color_keys() as $key ) {
				if ( isset( $all[ $preset ][ $key ] ) ) {
					$args[ $key ] = $all[ $preset ][ $key ];
				}
			}
			$args['colors'] = array_fill_keys( self::division_keys(), '' );
		}

		foreach ( self::color_keys() as $key ) {
			$color = isset( $input[ $key ] ) ? sanitize_hex_color( (string) $input[ $key ] ) : '';
			if ( $color ) {
				$args[ $key ] = $color;
			}
		}
		if ( isset( $input['labels'] ) && in_array( $input['labels'], array( 'bn', 'en', 'none' ), true ) ) {
			$args['labels'] = $input['labels'];
		}
		foreach ( array( 'pins', 'shadow', 'tooltip', 'new_tab', 'auto_active' ) as $key ) {
			if ( isset( $input[ $key ] ) && '' !== $input[ $key ] ) {
				$args[ $key ] = self::to_bool( $input[ $key ] ) ? 1 : 0;
			}
		}
		if ( isset( $input['max_width'] ) && '' !== $input['max_width'] ) {
			$args['max_width'] = min( 2000, absint( $input['max_width'] ) );
		}

		$links  = isset( $input['links'] ) && is_array( $input['links'] ) ? $input['links'] : array();
		$colors = isset( $input['colors'] ) && is_array( $input['colors'] ) ? $input['colors'] : array();
		foreach ( self::division_keys() as $division ) {
			if ( isset( $input[ $division ] ) && '' !== $input[ $division ] ) {
				$links[ $division ] = $input[ $division ];
			}
			if ( isset( $input[ $division . '_color' ] ) && '' !== $input[ $division . '_color' ] ) {
				$colors[ $division ] = $input[ $division . '_color' ];
			}
			if ( isset( $links[ $division ] ) && '' !== $links[ $division ] ) {
				$args['links'][ $division ] = self::sanitize_link( $links[ $division ] );
			}
			if ( isset( $colors[ $division ] ) && '' !== $colors[ $division ] ) {
				$color                         = sanitize_hex_color( (string) $colors[ $division ] );
				$args['colors'][ $division ] = $color ? $color : $args['colors'][ $division ];
			}
		}

		$args['active'] = isset( $input['active'] ) && in_array( $input['active'], self::division_keys(), true ) ? $input['active'] : '';
		$args['class']  = '';
		if ( ! empty( $input['class'] ) ) {
			$args['class'] = implode( ' ', array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $input['class'] ) ) );
		}
		$args['preview'] = ! empty( $input['preview'] );

		/**
		 * Filters the arguments of one map before it is drawn.
		 *
		 * @param array $args  Resolved arguments.
		 * @param array $input The shortcode, widget or block values.
		 */
		return apply_filters( 'idm_bd_map_args', $args, $input );
	}

	/**
	 * Read yes/no style values.
	 *
	 * @param mixed $value Value.
	 * @return bool
	 */
	private static function to_bool( $value ) {
		if ( is_bool( $value ) ) {
			return $value;
		}
		return in_array( strtolower( trim( (string) $value ) ), array( '1', 'yes', 'true', 'on', 'show' ), true );
	}

	/* ------------------------------------------------------------------
	 * Rendering.
	 * ------------------------------------------------------------------ */

	/**
	 * Path data for the map.
	 *
	 * @return array
	 */
	public static function map_data() {
		if ( null === self::$map_data ) {
			self::$map_data = require IDM_BD_DIR . 'includes/map-data.php';
		}
		return self::$map_data;
	}

	/**
	 * Whether names should be shown in Bangla (site language is Bangla).
	 *
	 * @return bool
	 */
	public static function bangla_site() {
		return 0 === strpos( determine_locale(), 'bn' );
	}

	/**
	 * The current page's address, for marking the matching division.
	 *
	 * @return string
	 */
	private static function current_url() {
		if ( is_singular() ) {
			$url = get_permalink();
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$url = get_term_link( get_queried_object() );
		} else {
			$path = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
			$url  = home_url( strtok( $path, '?' ) );
		}
		return is_string( $url ) ? untrailingslashit( set_url_scheme( $url, 'https' ) ) : '';
	}

	/**
	 * Draw a map.
	 *
	 * @param array $input Overrides, see resolve_args().
	 * @return string HTML.
	 */
	public static function render( $input = array() ) {
		$args      = self::resolve_args( $input );
		$data      = self::map_data();
		$divisions = self::divisions();
		$bangla    = self::bangla_site();
		$id        = wp_unique_id( 'idm-map-' );
		$preview   = $args['preview'];

		wp_enqueue_style( 'idm-bd-map' );
		wp_enqueue_script( 'idm-bd-map' );

		$current = $args['auto_active'] && ! $preview && ! is_admin() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ? self::current_url() : '';

		$style = array();
		foreach ( self::color_keys() as $key ) {
			$style[] = '--idm-' . str_replace( '_color', '', $key ) . ':' . $args[ $key ];
		}
		if ( $args['max_width'] ) {
			$style[] = 'max-width:' . (int) $args['max_width'] . 'px';
		}

		$classes = array( 'idm-map', 'idm-labels-' . $args['labels'] );
		if ( ! $args['pins'] ) {
			$classes[] = 'idm-no-pins';
		}
		if ( ! $args['shadow'] ) {
			$classes[] = 'idm-no-shadow';
		}
		if ( $args['class'] ) {
			$classes[] = $args['class'];
		}

		$has_links = false;
		$filter    = ( $args['shadow'] || $preview ) ? ' filter="url(#' . $id . '-ds)"' : '';
		$body      = '';
		$view      = array_map( 'floatval', explode( ' ', $data['viewBox'] ) );

		foreach ( $data['divisions'] as $key => $division ) {
			$names   = $divisions[ $key ] ?? array( 'en' => $key, 'bn' => $key );
			$name    = $bangla ? $names['bn'] : $names['en'];
			$link    = $args['links'][ $key ];
			/**
			 * Filters a division's link.
			 *
			 * @param string $link     Link ('' for none).
			 * @param string $division Division key.
			 * @param array  $args     Map arguments.
			 */
			$link    = (string) apply_filters( 'idm_bd_division_link', $link, $key, $args );
			$active  = $key === $args['active'];
			if ( ! $active && $current && $link && 0 !== strpos( $link, '#' ) ) {
				$active = untrailingslashit( set_url_scheme( $link, 'https' ) ) === $current;
			}
			$tooltip = $args['tooltips'][ $key ];

			$attrs = array(
				'class'         => 'idm-division' . ( $active ? ' is-active' : '' ),
				'data-division' => $key,
				'data-name'     => 'en' === $args['labels'] ? $names['en'] : ( 'bn' === $args['labels'] ? $names['bn'] : $name ),
			);
			if ( '' !== $tooltip ) {
				$attrs['data-text'] = $tooltip;
			}
			if ( $args['colors'][ $key ] ) {
				$attrs['style'] = '--idm-fill:' . $args['colors'][ $key ];
			}
			if ( $link ) {
				$has_links             = true;
				$attrs['href']         = $link;
				$attrs['aria-label']   = '' !== $tooltip ? $name . ' – ' . $tooltip : $name;
				if ( $active ) {
					$attrs['aria-current'] = 'page';
				}
				if ( $args['new_tab'] && 0 !== strpos( $link, '#' ) ) {
					$attrs['target'] = '_blank';
					$attrs['rel']    = 'noopener';
				}
			}

			$inner = '<g class="idm-land">' . self::paths( $division['land'] ) . '</g>';
			if ( 'bn' === $args['labels'] || $preview ) {
				$inner .= '<g class="idm-label idm-label-bn" aria-hidden="true"' . $filter . '>' . self::paths( $division['label'] ) . '</g>';
			}
			if ( 'en' === $args['labels'] || $preview ) {
				list( $x, $y, $w, $h ) = $division['label_box'];
				// Centre on the Bangla lettering, but stay inside the map.
				$centre = $x + $w / 2;
				$half   = strlen( $names['en'] ) * 6;
				$left   = $view[0] + 4;
				$right  = $view[0] + $view[2] - 4;
				$centre = max( $left + $half, min( $right - $half, $centre ) );
				$inner .= sprintf(
					'<text class="idm-label idm-label-en" aria-hidden="true" x="%s" y="%s" text-anchor="middle"%s>%s</text>',
					round( $centre, 1 ),
					round( $y + $h * 0.72, 1 ),
					$filter,
					esc_html( $names['en'] )
				);
			}
			if ( $args['pins'] || $preview ) {
				$inner .= '<g class="idm-pin" aria-hidden="true"' . $filter . '>' . self::paths( $division['pin'] ) . '<path class="idm-pin-dot" d="' . $division['dot'][0] . '"/></g>';
			}

			$tag   = $link ? 'a' : 'g';
			$body .= '<' . $tag . self::attributes( $attrs ) . '>' . $inner . '</' . $tag . '>';
		}

		$title = $bangla ? 'বাংলাদেশের বিভাগসমূহ' : __( 'Divisions of Bangladesh', 'interactive-divisional-maps-bangladesh' );

		$svg  = '<svg class="idm-svg" xmlns="http://www.w3.org/2000/svg" viewBox="' . esc_attr( $data['viewBox'] ) . '" role="group" aria-labelledby="' . $id . '-title" focusable="false">';
		$svg .= '<title id="' . $id . '-title">' . esc_html( $title ) . '</title>';
		$svg .= '<defs><filter id="' . $id . '-ds" x="-20%" y="-20%" width="150%" height="160%"><feDropShadow dx="0.8" dy="1.2" stdDeviation="1" flood-color="#000" flood-opacity="0.55"/></filter></defs>';
		if ( $args['shadow'] || $preview ) {
			$svg .= '<g class="idm-shadow" aria-hidden="true">' . self::paths( $data['shadow'] ) . '</g>';
		}
		$svg .= '<g class="idm-river" aria-hidden="true">' . self::paths( $data['rivers'] ) . '</g>';
		$svg .= $body;
		$svg .= '<g class="idm-river idm-shoals" aria-hidden="true">' . self::paths( $data['shoals'] ) . '</g>';
		$svg .= '</svg>';

		$html = sprintf(
			'<div id="%1$s" class="%2$s" style="%3$s"%4$s>%5$s</div>',
			esc_attr( $id ),
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( implode( ';', $style ) ),
			( $has_links ? ' role="navigation" aria-label="' . esc_attr( $title ) . '"' : '' ) . ( $args['tooltip'] ? ' data-tooltip="1"' : '' ),
			$svg
		);

		/**
		 * Filters the map HTML.
		 *
		 * @param string $html Map HTML.
		 * @param array  $args Map arguments.
		 */
		return apply_filters( 'idm_bd_map_html', $html, $args );
	}

	/**
	 * Path elements from static path data.
	 *
	 * @param string[] $paths Path data.
	 * @return string
	 */
	private static function paths( $paths ) {
		$out = '';
		foreach ( $paths as $d ) {
			$out .= '<path d="' . $d . '"/>';
		}
		return $out;
	}

	/**
	 * Escaped attribute string.
	 *
	 * @param array $attrs Name => value.
	 * @return string
	 */
	private static function attributes( $attrs ) {
		$out = '';
		foreach ( $attrs as $name => $value ) {
			$value = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
			$out  .= ' ' . $name . '="' . $value . '"';
		}
		return $out;
	}

	/* ------------------------------------------------------------------
	 * Shortcode, block, assets.
	 * ------------------------------------------------------------------ */

	/**
	 * Shortcode: [interactive_divisional_maps_bd].
	 *
	 * @param array|string $atts Attributes.
	 * @return string
	 */
	public static function render_shortcode( $atts = array() ) {
		$atts = is_array( $atts ) ? $atts : array();
		return self::render( $atts );
	}

	/**
	 * Block render callback.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function render_block( $attributes ) {
		$attributes = is_array( $attributes ) ? $attributes : array();
		$input      = array(
			'preset'      => $attributes['preset'] ?? '',
			'labels'      => $attributes['labels'] ?? '',
			'pins'        => $attributes['pins'] ?? '',
			'shadow'      => $attributes['shadow'] ?? '',
			'tooltip'     => $attributes['tooltip'] ?? '',
			'new_tab'     => $attributes['newTab'] ?? '',
			'auto_active' => $attributes['autoActive'] ?? '',
			'active'      => $attributes['active'] ?? '',
			'max_width'   => ! empty( $attributes['maxWidth'] ) ? (int) $attributes['maxWidth'] : '',
			'links'       => $attributes['links'] ?? array(),
			'colors'      => $attributes['divisionColors'] ?? array(),
		);
		foreach ( array( 'land', 'hover', 'active', 'river', 'border', 'label', 'pin' ) as $color ) {
			$input[ $color . '_color' ] = $attributes[ $color . 'Color' ] ?? '';
		}
		return sprintf( '<div %s>%s</div>', get_block_wrapper_attributes(), self::render( $input ) );
	}

	/**
	 * Register the stylesheet, script and block.
	 */
	public static function register_assets() {
		wp_register_style( 'idm-bd-map', IDM_BD_URL . 'assets/css/map.css', array(), IDM_BD_VERSION );
		wp_register_script(
			'idm-bd-map',
			IDM_BD_URL . 'assets/js/map.js',
			array(),
			IDM_BD_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		wp_register_script(
			'idm-bd-block',
			IDM_BD_URL . 'assets/js/block.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
			IDM_BD_VERSION,
			true
		);
		$names = array();
		foreach ( self::divisions() as $key => $names_of ) {
			$names[ $key ] = $names_of['en'];
		}
		$presets = array();
		foreach ( self::presets() as $key => $preset ) {
			$presets[ $key ] = $preset['name'];
		}
		wp_add_inline_script(
			'idm-bd-block',
			'var idmBdBlock = ' . wp_json_encode(
				array(
					'divisions'   => $names,
					'presets'     => $presets,
					'settingsUrl' => admin_url( 'options-general.php?page=interactive-divisional-maps-bangladesh' ),
				)
			) . ';',
			'before'
		);
		wp_set_script_translations( 'idm-bd-block', 'interactive-divisional-maps-bangladesh' );
		register_block_type( IDM_BD_DIR . 'blocks/map', array( 'render_callback' => array( __CLASS__, 'render_block' ) ) );
	}

	/**
	 * Load the stylesheet in the page head when a map will show, so the map
	 * never appears unstyled. Maps elsewhere still load it themselves.
	 */
	public static function enqueue_early() {
		$needed = is_active_widget( false, false, self::WIDGET_ID_BASE, true );
		if ( ! $needed && is_singular() ) {
			$post   = get_post();
			$needed = $post && (
				has_shortcode( $post->post_content, 'interactive_divisional_maps_bd' )
				|| has_shortcode( $post->post_content, 'interactive_divitional_maps_bd' )
			);
		}
		if ( $needed ) {
			wp_enqueue_style( 'idm-bd-map' );
		}
	}

	/* ------------------------------------------------------------------
	 * Upgrade from version 1 and 2.
	 * ------------------------------------------------------------------ */

	/**
	 * Run once after an update.
	 */
	public static function maybe_upgrade() {
		$stored = get_option( self::VERSION_OPTION, '' );
		if ( IDM_BD_VERSION === $stored ) {
			return;
		}

		if ( '' === $stored ) {
			self::migrate_settings();
			self::migrate_legacy_widget();
			self::migrate_widget_instances();
		}

		delete_option( self::MIGRATION_OPTION );
		delete_option( self::RECOVERY_OPTION );
		update_option( self::VERSION_OPTION, IDM_BD_VERSION );
	}

	/**
	 * Version 2 settings to version 3 keys.
	 */
	private static function migrate_settings() {
		$saved = get_option( self::OPTION_NAME, null );
		if ( ! is_array( $saved ) || isset( $saved['links'] ) ) {
			return;
		}
		$new = array(
			'title' => $saved['title'] ?? self::default_options()['title'],
		);
		if ( ! empty( $saved['st3_color'] ) ) {
			$new['land_color'] = $saved['st3_color'];
		}
		if ( ! empty( $saved['st1_color'] ) ) {
			$new['river_color'] = $saved['st1_color'];
		}
		if ( ! empty( $saved['hover_color'] ) ) {
			$new['hover_color']  = $saved['hover_color'];
			$new['active_color'] = $saved['hover_color'];
		}
		foreach ( self::division_keys() as $division ) {
			$new['links'][ $division ] = $saved[ $division ] ?? '';
		}
		$defaults       = self::default_options();
		$new            = self::sanitize_options( array_merge( $defaults, $new ) );
		update_option( self::OPTION_NAME, $new );
	}

	/**
	 * Version 2 widgets always used the global settings. Keep that look: each
	 * widget keeps only its title, everything else follows the settings.
	 */
	private static function migrate_widget_instances() {
		$instances = get_option( 'widget_' . self::WIDGET_ID_BASE, array() );
		if ( ! is_array( $instances ) ) {
			return;
		}
		$title = self::get_options()['title'];
		foreach ( $instances as $number => $instance ) {
			if ( ! is_int( $number ) || ! is_array( $instance ) || isset( $instance['_v3'] ) ) {
				continue;
			}
			$instances[ $number ] = array(
				'title' => $title,
				'_v3'   => 1,
			);
		}
		update_option( 'widget_' . self::WIDGET_ID_BASE, $instances );
	}

	/**
	 * Version 1 used the single-widget API ("bd_divisional_maps" in a
	 * sidebar). Turn it into a normal widget so it stays in place.
	 */
	private static function migrate_legacy_widget() {
		$sidebars = get_option( 'sidebars_widgets', array() );
		if ( ! is_array( $sidebars ) ) {
			return;
		}
		$found = false;
		foreach ( $sidebars as $widgets ) {
			if ( is_array( $widgets ) && in_array( self::WIDGET_ID_BASE, $widgets, true ) ) {
				$found = true;
				break;
			}
		}
		if ( ! $found ) {
			return;
		}

		$instances = get_option( 'widget_' . self::WIDGET_ID_BASE, array() );
		$instances = is_array( $instances ) ? $instances : array();
		$numbers   = array_filter( array_keys( $instances ), 'is_int' );
		$next      = $numbers ? max( $numbers ) + 1 : 2;

		$instances[ $next ]          = array( 'title' => self::get_options()['title'] );
		$instances['_multiwidget'] = 1;
		update_option( 'widget_' . self::WIDGET_ID_BASE, $instances );

		foreach ( $sidebars as $sidebar => $widgets ) {
			if ( ! is_array( $widgets ) ) {
				continue;
			}
			foreach ( $widgets as $index => $widget ) {
				if ( self::WIDGET_ID_BASE === $widget ) {
					$sidebars[ $sidebar ][ $index ] = self::WIDGET_ID_BASE . '-' . $next;
				}
			}
		}
		update_option( 'sidebars_widgets', $sidebars );
	}

	/**
	 * Hooks.
	 */
	public static function init() {
		add_shortcode( 'interactive_divisional_maps_bd', array( __CLASS__, 'render_shortcode' ) );
		add_shortcode( 'interactive_divitional_maps_bd', array( __CLASS__, 'render_shortcode' ) ); // Version 1 spelling.
		add_action( 'init', array( __CLASS__, 'maybe_upgrade' ), 1 );
		add_action( 'init', array( __CLASS__, 'register_assets' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_early' ) );
		add_action( 'widgets_init', array( __CLASS__, 'register_widget' ) );
	}

	/**
	 * Register the widget.
	 */
	public static function register_widget() {
		register_widget( 'Interactive_Divisional_Maps_BD_Widget' );
	}
}
