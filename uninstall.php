<?php
/**
 * Remove the plugin's data when it is deleted.
 *
 * @package Interactive_Divisional_Maps_BD
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'bd_divisional_maps_options' );
delete_option( 'bd_divisional_maps_version' );
delete_option( 'bd_divisional_maps_widget_migrated_2_0_0' );
delete_option( 'bd_divisional_maps_widget_recovered_2_0_0' );
delete_option( 'widget_bd_divisional_maps' );
