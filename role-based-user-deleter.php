<?php
/**
 * Plugin Name: Role Based User Deleter
 * Plugin URI: https://wordpress.org/plugins/role-based-user-deleter
 * Description: A plugin to delete users based on selected user roles.
 * Version: 1.0.0
 * Author: Sakib Hasan
 * Author URI: https://profiles.wordpress.org/sakibhasan/
 * Text Domain: role-based-user-deleter
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * Tested up to: 6.8
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Include the main class file.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-role-based-user-deleter.php';

// Enqueue styles only for the plugin's admin page.
// Enqueue styles only for the plugin's admin page.
function rbud_enqueue_styles( $hook ) {
    // Check if we are on the "Role Based User Deleter" admin page.
    if ( $hook === 'toplevel_page_role_based_user_deleter' ) {
        wp_enqueue_style(
            'rbud-styles',
            plugins_url('assets/css/style.css', __FILE__),
            array(),
            time() // Use file modification time as the version.
        );
    }
}
add_action('admin_enqueue_scripts', 'rbud_enqueue_styles');

// Initialize the plugin.
function rbud_initialize() {
    new RoleBasedUserDeleter();
}
add_action( 'plugins_loaded', 'rbud_initialize' );