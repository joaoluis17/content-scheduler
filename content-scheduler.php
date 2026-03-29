<?php
/**
 * Plugin Name:       Content Scheduler
 * Plugin URI:        https://github.com/joaoluis17/content-scheduler
 * Description:       Schedule any content to appear and disappear automatically using a simple shortcode. Works with Gutenberg, Elementor, widgets, carousels and any HTML content.
 * Version:           1.0.0
 * Requires at least: 5.9
 * Requires PHP:      7.4
 * Author:            Joao Luis Prado
 * Author URI:        https://joao-luis-prado.netlify.app/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       content-scheduler
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CONTENT_SCHEDULER_VERSION', '1.0.0' );
define( 'CONTENT_SCHEDULER_PATH', plugin_dir_path( __FILE__ ) );
define( 'CONTENT_SCHEDULER_URL', plugin_dir_url( __FILE__ ) );
define( 'CONTENT_SCHEDULER_BASENAME', plugin_basename( __FILE__ ) );

require_once CONTENT_SCHEDULER_PATH . 'includes/class-content-scheduler.php';

register_activation_hook( __FILE__, array( 'Content_Scheduler', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Content_Scheduler', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'Content_Scheduler', 'get_instance' ) );
