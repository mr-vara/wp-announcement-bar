<?php
/**
 * Plugin Name: WP Announcement Bar
 * Plugin URI:  https://github.com/mr-vara/wp-announcement-bar
 * Description: Displays a customizable site-wide announcement and maintenance banner with admin settings and a REST status endpoint.
 * Version:     1.0.0
 * Author:      WordPress Demo Team
 * License:     GPL-2.0-or-later
 * Text Domain: wp-announcement-bar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WP_ANNOUNCEMENT_BAR_VERSION', '1.0.0' );
define( 'WP_ANNOUNCEMENT_BAR_FILE', __FILE__ );
define( 'WP_ANNOUNCEMENT_BAR_URL', plugin_dir_url( __FILE__ ) );

require_once __DIR__ . '/includes/Settings.php';
require_once __DIR__ . '/includes/Renderer.php';
require_once __DIR__ . '/includes/RestController.php';

add_action( 'admin_menu', array( \WpAnnouncementBar\Settings::class, 'register_menu' ) );
add_action( 'admin_init', array( \WpAnnouncementBar\Settings::class, 'register_settings' ) );
add_action( 'wp_enqueue_scripts', array( \WpAnnouncementBar\Renderer::class, 'enqueue_assets' ) );
add_action( 'wp_body_open', array( \WpAnnouncementBar\Renderer::class, 'render' ) );
add_action( 'rest_api_init', array( \WpAnnouncementBar\RestController::class, 'register_routes' ) );
