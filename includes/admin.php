<?php
/**
 * Settings > Divisional Maps.
 *
 * @package Interactive_Divisional_Maps_BD
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings page.
 */
class Interactive_Divisional_Maps_BD_Admin {

	const PAGE  = 'interactive-divisional-maps-bangladesh';
	const GROUP = 'interactive_divisional_maps_bd_settings';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( IDM_BD_FILE ), array( __CLASS__, 'action_links' ) );
		add_action( 'in_plugin_update_message-' . plugin_basename( IDM_BD_FILE ), array( __CLASS__, 'update_message' ), 10, 2 );
	}

	/**
	 * Show the release's upgrade notice in the update row on the Plugins screen.
	 *
	 * @param array  $plugin_data Plugin data.
	 * @param object $response    Update data from WordPress.org.
	 */
	public static function update_message( $plugin_data, $response ) {
		$notice = isset( $response->upgrade_notice ) ? trim( wp_strip_all_tags( (string) $response->upgrade_notice ) ) : '';
		if ( '' === $notice ) {
			return;
		}
		printf(
			'</p><div class="idm-update-notice" style="margin:8px 0 6px;padding:8px 12px;border-left:4px solid #dba617;background:#fcf9e8;"><strong>%s</strong> %s</div><p class="hidden">',
			esc_html__( 'Before you update:', 'interactive-divisional-maps-bangladesh' ),
			esc_html( $notice )
		);
	}

	/**
	 * Register the option.
	 */
	public static function register_setting() {
		register_setting(
			self::GROUP,
			Interactive_Divisional_Maps_BD::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'Interactive_Divisional_Maps_BD', 'sanitize_options' ),
				'default'           => Interactive_Divisional_Maps_BD::default_options(),
			)
		);
	}

	/**
	 * Add the page.
	 */
	public static function add_page() {
		add_options_page(
			__( 'Interactive Divisional Maps', 'interactive-divisional-maps-bangladesh' ),
			__( 'Divisional Maps', 'interactive-divisional-maps-bangladesh' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * "Settings" link on the Plugins screen.
	 *
	 * @param string[] $links Links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			'<a href="' . esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'interactive-divisional-maps-bangladesh' ) . '</a>'
		);
		return $links;
	}

	/**
	 * Scripts and styles for the page.
	 *
	 * @param string $hook Page hook.
	 */
	public static function enqueue( $hook ) {
		if ( 'settings_page_' . self::PAGE !== $hook ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'idm-bd-map' );
		wp_enqueue_style( 'idm-bd-admin', IDM_BD_URL . 'assets/css/admin.css', array(), IDM_BD_VERSION );
		wp_enqueue_script( 'idm-bd-map' );
		wp_enqueue_script( 'idm-bd-admin', IDM_BD_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), IDM_BD_VERSION, true );

		$presets = Interactive_Divisional_Maps_BD::presets();
		wp_add_inline_script( 'idm-bd-admin', 'var idmBdAdmin = ' . wp_json_encode( array( 'presets' => $presets ) ) . ';', 'before' );
	}

	/**
	 * Pages, posts and categories for the link suggestions.
	 *
	 * @return array<int, array{url: string, label: string}>
	 */
	private static function link_suggestions() {
		$out   = array();
		$posts = get_posts(
			array(
				'post_type'        => array( 'page', 'post' ),
				'post_status'      => 'publish',
				'numberposts'      => 200,
				'orderby'          => array(
					'type'  => 'ASC',
					'title' => 'ASC',
				),
				'suppress_filters' => false,
			)
		);
		foreach ( $posts as $post ) {
			$type  = 'page' === $post->post_type ? __( 'Page', 'interactive-divisional-maps-bangladesh' ) : __( 'Post', 'interactive-divisional-maps-bangladesh' );
			$out[] = array(
				'url'   => get_permalink( $post ),
				'label' => $type . ': ' . ( '' !== $post->post_title ? $post->post_title : '#' . $post->ID ),
			);
		}
		$terms = get_terms(
			array(
				'taxonomy'   => array( 'category', 'post_tag' ),
				'hide_empty' => false,
				'number'     => 200,
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$link = get_term_link( $term );
				if ( is_wp_error( $link ) ) {
					continue;
				}
				$type  = 'category' === $term->taxonomy ? __( 'Category', 'interactive-divisional-maps-bangladesh' ) : __( 'Tag', 'interactive-divisional-maps-bangladesh' );
				$out[] = array(
					'url'   => $link,
					'label' => $type . ': ' . $term->name,
				);
			}
		}
		return $out;
	}

	/**
	 * Colour field.
	 *
	 * @param string $key     Option key.
	 * @param string $value   Current value.
	 * @param string $default Default value.
	 * @param string $label   Visible label.
	 */
	private static function color_field( $key, $value, $default, $label ) {
		$name = Interactive_Divisional_Maps_BD::OPTION_NAME . '[' . $key . ']';
		?>
		<div class="idm-color">
			<label for="idm-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<input type="text" class="idm-color-input" id="idm-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" data-default-color="<?php echo esc_attr( $default ); ?>" data-var="<?php echo esc_attr( str_replace( '_color', '', $key ) ); ?>">
		</div>
		<?php
	}

	/**
	 * The page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$options   = Interactive_Divisional_Maps_BD::get_options();
		$defaults  = Interactive_Divisional_Maps_BD::default_options();
		$divisions = Interactive_Divisional_Maps_BD::divisions();
		$name      = Interactive_Divisional_Maps_BD::OPTION_NAME;
		$labels    = array(
			'land_color'   => __( 'Land', 'interactive-divisional-maps-bangladesh' ),
			'hover_color'  => __( 'Pointed at', 'interactive-divisional-maps-bangladesh' ),
			'active_color' => __( 'Highlighted', 'interactive-divisional-maps-bangladesh' ),
			'river_color'  => __( 'Rivers', 'interactive-divisional-maps-bangladesh' ),
			'border_color' => __( 'Borders', 'interactive-divisional-maps-bangladesh' ),
			'label_color'  => __( 'Names', 'interactive-divisional-maps-bangladesh' ),
			'pin_color'    => __( 'Pins', 'interactive-divisional-maps-bangladesh' ),
		);
		?>
		<div class="wrap idm-settings">
			<h1><?php esc_html_e( 'Interactive Divisional Maps', 'interactive-divisional-maps-bangladesh' ); ?></h1>

			<div class="idm-layout">
				<div class="idm-main">
					<form method="post" action="options.php" id="idm-form">
						<?php settings_fields( self::GROUP ); ?>

						<h2><?php esc_html_e( 'Links', 'interactive-divisional-maps-bangladesh' ); ?></h2>
						<p class="description"><?php esc_html_e( 'Where each division leads. Start typing to pick a page, post or category, or paste any address. Leave empty for no link.', 'interactive-divisional-maps-bangladesh' ); ?></p>
						<datalist id="idm-link-suggestions">
							<?php foreach ( self::link_suggestions() as $suggestion ) : ?>
								<option value="<?php echo esc_url( $suggestion['url'] ); ?>" label="<?php echo esc_attr( $suggestion['label'] ); ?>"></option>
							<?php endforeach; ?>
						</datalist>
						<table class="widefat striped idm-divisions">
							<thead>
								<tr>
									<th scope="col"><?php esc_html_e( 'Division', 'interactive-divisional-maps-bangladesh' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Link', 'interactive-divisional-maps-bangladesh' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Own colour', 'interactive-divisional-maps-bangladesh' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Tooltip text', 'interactive-divisional-maps-bangladesh' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $divisions as $key => $names ) : ?>
									<tr data-division="<?php echo esc_attr( $key ); ?>">
										<th scope="row"><?php echo esc_html( $names['en'] ); ?> <span class="idm-bn" lang="bn"><?php echo esc_html( $names['bn'] ); ?></span></th>
										<td>
											<label class="screen-reader-text" for="idm-link-<?php echo esc_attr( $key ); ?>">
												<?php
												/* translators: %s: division name */
												printf( esc_html__( 'Link for %s', 'interactive-divisional-maps-bangladesh' ), esc_html( $names['en'] ) );
												?>
											</label>
											<input type="text" inputmode="url" list="idm-link-suggestions" class="idm-link" id="idm-link-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name . '[links][' . $key . ']' ); ?>" value="<?php echo esc_attr( $options['links'][ $key ] ); ?>" placeholder="https://" autocomplete="off">
										</td>
										<td>
											<label class="screen-reader-text" for="idm-colors-<?php echo esc_attr( $key ); ?>">
												<?php
												/* translators: %s: division name */
												printf( esc_html__( 'Own colour for %s', 'interactive-divisional-maps-bangladesh' ), esc_html( $names['en'] ) );
												?>
											</label>
											<input type="text" class="idm-color-input idm-division-color" id="idm-colors-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name . '[colors][' . $key . ']' ); ?>" value="<?php echo esc_attr( $options['colors'][ $key ] ); ?>" data-division="<?php echo esc_attr( $key ); ?>">
										</td>
										<td>
											<label class="screen-reader-text" for="idm-tooltip-<?php echo esc_attr( $key ); ?>">
												<?php
												/* translators: %s: division name */
												printf( esc_html__( 'Tooltip text for %s', 'interactive-divisional-maps-bangladesh' ), esc_html( $names['en'] ) );
												?>
											</label>
											<input type="text" class="idm-tooltip-text" id="idm-tooltip-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name . '[tooltips][' . $key . ']' ); ?>" value="<?php echo esc_attr( $options['tooltips'][ $key ] ); ?>" data-division="<?php echo esc_attr( $key ); ?>">
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
						<p>
							<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[new_tab]" value="1" <?php checked( $options['new_tab'] ); ?>> <?php esc_html_e( 'Open links in a new tab', 'interactive-divisional-maps-bangladesh' ); ?></label><br>
							<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[auto_active]" value="1" <?php checked( $options['auto_active'] ); ?>> <?php esc_html_e( 'Highlight the division whose link is the page being viewed', 'interactive-divisional-maps-bangladesh' ); ?></label>
						</p>

						<h2><?php esc_html_e( 'Colours', 'interactive-divisional-maps-bangladesh' ); ?></h2>
						<div class="idm-presets" role="group" aria-label="<?php esc_attr_e( 'Colour presets', 'interactive-divisional-maps-bangladesh' ); ?>">
							<span class="idm-presets-label"><?php esc_html_e( 'Start from:', 'interactive-divisional-maps-bangladesh' ); ?></span>
							<?php foreach ( Interactive_Divisional_Maps_BD::presets() as $key => $preset ) : ?>
								<button type="button" class="button idm-preset" data-preset="<?php echo esc_attr( $key ); ?>">
									<span class="idm-swatch" style="background:<?php echo esc_attr( $preset['land_color'] ); ?>"></span><span class="idm-swatch" style="background:<?php echo esc_attr( $preset['hover_color'] ); ?>"></span>
									<?php echo esc_html( $preset['name'] ); ?>
								</button>
							<?php endforeach; ?>
						</div>
						<div class="idm-colors">
							<?php
							foreach ( Interactive_Divisional_Maps_BD::color_keys() as $key ) {
								self::color_field( $key, $options[ $key ], $defaults[ $key ], $labels[ $key ] );
							}
							?>
						</div>

						<h2><?php esc_html_e( 'Display', 'interactive-divisional-maps-bangladesh' ); ?></h2>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><?php esc_html_e( 'Division names', 'interactive-divisional-maps-bangladesh' ); ?></th>
								<td>
									<fieldset>
										<legend class="screen-reader-text"><?php esc_html_e( 'Division names', 'interactive-divisional-maps-bangladesh' ); ?></legend>
										<?php
										$choices = array(
											'bn'   => __( 'Bangla (drawn lettering)', 'interactive-divisional-maps-bangladesh' ),
											'en'   => __( 'English (text in your theme font)', 'interactive-divisional-maps-bangladesh' ),
											'none' => __( 'None', 'interactive-divisional-maps-bangladesh' ),
										);
										foreach ( $choices as $value => $label ) :
											?>
											<label class="idm-choice"><input type="radio" name="<?php echo esc_attr( $name ); ?>[labels]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $options['labels'], $value ); ?>> <?php echo esc_html( $label ); ?></label>
										<?php endforeach; ?>
									</fieldset>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Show', 'interactive-divisional-maps-bangladesh' ); ?></th>
								<td>
									<fieldset>
										<legend class="screen-reader-text"><?php esc_html_e( 'Show', 'interactive-divisional-maps-bangladesh' ); ?></legend>
										<label class="idm-choice"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[pins]" value="1" <?php checked( $options['pins'] ); ?>> <?php esc_html_e( 'Pins', 'interactive-divisional-maps-bangladesh' ); ?></label>
										<label class="idm-choice"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[shadow]" value="1" <?php checked( $options['shadow'] ); ?>> <?php esc_html_e( 'Shadows', 'interactive-divisional-maps-bangladesh' ); ?></label>
										<label class="idm-choice"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[tooltip]" value="1" <?php checked( $options['tooltip'] ); ?>> <?php esc_html_e( 'Tooltip with the division name when pointed at', 'interactive-divisional-maps-bangladesh' ); ?></label>
									</fieldset>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="idm-max-width"><?php esc_html_e( 'Largest width', 'interactive-divisional-maps-bangladesh' ); ?></label></th>
								<td>
									<input type="number" min="0" max="2000" step="10" class="small-text" id="idm-max-width" name="<?php echo esc_attr( $name ); ?>[max_width]" value="<?php echo esc_attr( $options['max_width'] ); ?>"> px
									<p class="description"><?php esc_html_e( '0 fills the space it is put in.', 'interactive-divisional-maps-bangladesh' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="idm-title"><?php esc_html_e( 'Widget title', 'interactive-divisional-maps-bangladesh' ); ?></label></th>
								<td>
									<input type="text" class="regular-text" id="idm-title" name="<?php echo esc_attr( $name ); ?>[title]" value="<?php echo esc_attr( $options['title'] ); ?>">
									<p class="description"><?php esc_html_e( 'Suggested title for new widgets. Each widget has its own title.', 'interactive-divisional-maps-bangladesh' ); ?></p>
								</td>
							</tr>
						</table>
						<?php submit_button(); ?>
					</form>
				</div>
				<?php self::render_sidebar( $options ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Sidebar: preview, usage, more plugins, credits.
	 *
	 * @param array $options Settings.
	 */
	private static function render_sidebar( $options ) {
		?>
		<div class="idm-sidebar">
			<div class="postbox">
				<h2 class="idm-box-title"><?php esc_html_e( 'Live preview', 'interactive-divisional-maps-bangladesh' ); ?></h2>
				<div class="inside">
					<div id="idm-preview"><?php echo Interactive_Divisional_Maps_BD::render( array( 'preview' => 1, 'max_width' => 0 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while built. ?></div>
					<p class="description"><?php esc_html_e( 'Updates as you change the settings. Click "Save Changes" to use them on your site.', 'interactive-divisional-maps-bangladesh' ); ?></p>
				</div>
			</div>

			<div class="postbox">
				<h2 class="idm-box-title"><?php esc_html_e( 'How to use', 'interactive-divisional-maps-bangladesh' ); ?></h2>
				<div class="inside">
					<p><strong><?php esc_html_e( 'Block', 'interactive-divisional-maps-bangladesh' ); ?>:</strong> <?php esc_html_e( '"Bangladesh Map", with its own colours and links.', 'interactive-divisional-maps-bangladesh' ); ?></p>
					<p><strong><?php esc_html_e( 'Widget', 'interactive-divisional-maps-bangladesh' ); ?>:</strong> <?php esc_html_e( 'Appearance > Widgets, add "Bangladesh Map".', 'interactive-divisional-maps-bangladesh' ); ?></p>
					<p><strong><?php esc_html_e( 'Shortcode', 'interactive-divisional-maps-bangladesh' ); ?>:</strong></p>
					<ul class="idm-shortcodes">
						<li><code>[interactive_divisional_maps_bd]</code></li>
						<li><code>[interactive_divisional_maps_bd preset="blue" labels="en"]</code></li>
						<li><code>[interactive_divisional_maps_bd dhaka="/dhaka/" active="dhaka"]</code></li>
						<li><code>[interactive_divisional_maps_bd land_color="#1d4f91" pins="no" max_width="400"]</code></li>
					</ul>
					<p class="description"><?php esc_html_e( 'Anything you leave out follows these settings.', 'interactive-divisional-maps-bangladesh' ); ?></p>
				</div>
			</div>

			<div class="postbox">
				<h2 class="idm-box-title"><?php esc_html_e( 'More plugins by the author', 'interactive-divisional-maps-bangladesh' ); ?></h2>
				<div class="inside">
					<ul class="idm-more-plugins">
						<?php
						// Static list: nothing is fetched from external sites.
						$idm_plugins = array(
							array(
								'name'        => 'Salat Times',
								'slug'        => 'salat-times',
								'description' => __( 'Daily prayer times and a monthly timetable for any place.', 'interactive-divisional-maps-bangladesh' ),
							),
							array(
								'name'        => 'Hijri Calendar',
								'slug'        => 'hijri-calendar',
								'description' => __( "Today's Hijri date and a monthly Hijri calendar (Umm al-Qura).", 'interactive-divisional-maps-bangladesh' ),
							),
							array(
								'name'        => 'Bangla Date Display',
								'slug'        => 'bangla-date-display',
								'description' => __( 'Show Bangla, Gregorian and Hijri dates in Bangla.', 'interactive-divisional-maps-bangladesh' ),
							),
							array(
								'name'        => 'Bangla Web Fonts',
								'slug'        => 'bangla-web-fonts',
								'description' => __( 'Beautiful Bangla fonts for your site, with a live preview.', 'interactive-divisional-maps-bangladesh' ),
							),
						);
						foreach ( $idm_plugins as $idm_plugin ) :
							?>
							<li>
								<a href="<?php echo esc_url( 'https://wordpress.org/plugins/' . $idm_plugin['slug'] . '/' ); ?>" target="_blank" rel="noopener noreferrer"><strong><?php echo esc_html( $idm_plugin['name'] ); ?></strong></a><br>
								<span class="description"><?php echo esc_html( $idm_plugin['description'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>

			<div class="postbox">
				<h2 class="idm-box-title"><?php esc_html_e( 'Credits', 'interactive-divisional-maps-bangladesh' ); ?></h2>
				<div class="inside">
					<div class="idm-credits">
						<a class="idm-credits-avatar" href="https://imran.link/" target="_blank" rel="noopener noreferrer" aria-hidden="true" tabindex="-1"><span class="dashicons dashicons-admin-users"></span></a>
						<div>
							<p><?php esc_html_e( 'Built by', 'interactive-divisional-maps-bangladesh' ); ?> <a href="https://imran.link/" target="_blank" rel="noopener noreferrer">ALI IMRAN</a></p>
							<p class="idm-credits-links">
								<a href="https://profiles.wordpress.org/imran2w/" target="_blank" rel="noopener noreferrer" title="WordPress.org"><span class="dashicons dashicons-wordpress" aria-hidden="true"></span><span class="screen-reader-text">WordPress.org</span></a>
								<a href="https://github.com/imran2w" target="_blank" rel="noopener noreferrer" title="GitHub"><span class="dashicons dashicons-editor-code" aria-hidden="true"></span><span class="screen-reader-text">GitHub</span></a>
								<a href="https://www.linkedin.com/in/imran2w/" target="_blank" rel="noopener noreferrer" title="LinkedIn"><span class="dashicons dashicons-linkedin" aria-hidden="true"></span><span class="screen-reader-text">LinkedIn</span></a>
								<a href="mailto:imran4dev@gmail.com" title="<?php esc_attr_e( 'Email', 'interactive-divisional-maps-bangladesh' ); ?>"><span class="dashicons dashicons-email-alt" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Email', 'interactive-divisional-maps-bangladesh' ); ?></span></a>
							</p>
							<p><a href="https://wordpress.org/support/plugin/interactive-divisional-maps-bangladesh/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support forum', 'interactive-divisional-maps-bangladesh' ); ?></a> · <a href="https://wordpress.org/support/plugin/interactive-divisional-maps-bangladesh/reviews/#new-post" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Leave a review', 'interactive-divisional-maps-bangladesh' ); ?></a></p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

Interactive_Divisional_Maps_BD_Admin::init();
