<?php
/**
 * Plugin Name:       Interactive Divisional Maps Bangladesh
 * Plugin URI:        https://wordpress.org/plugins/interactive-divisional-maps-bangladesh/
 * Description:       An interactive map of Bangladesh with 8 clickable divisions. Add it with a block, widget or shortcode, link each division and pick your colours.
 * Version:           3.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            ALI IMRAN
 * Author URI:        https://imran.link/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       interactive-divisional-maps-bangladesh
 *
 * @package Interactive_Divisional_Maps_BD
 */

// Bismillah...

defined( 'ABSPATH' ) || exit;

define( 'IDM_BD_VERSION', '3.0.0' );
define( 'IDM_BD_FILE', __FILE__ );
define( 'IDM_BD_DIR', plugin_dir_path( __FILE__ ) );
define( 'IDM_BD_URL', plugin_dir_url( __FILE__ ) );

require_once IDM_BD_DIR . 'includes/class-idm-map.php';
require_once IDM_BD_DIR . 'includes/class-idm-widget.php';

if ( is_admin() ) {
	require_once IDM_BD_DIR . 'includes/admin.php';
}

Interactive_Divisional_Maps_BD::init();
