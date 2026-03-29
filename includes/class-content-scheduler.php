<?php
/**
 * Main plugin class (Singleton).
 *
 * @package Content_Scheduler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Content_Scheduler {

	/** @var Content_Scheduler|null */
	private static $instance = null;

	/**
	 * Returns the single instance.
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor — loads all dependencies and registers hooks.
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->set_locale();
		$this->define_hooks();
	}

	/**
	 * Loads required files.
	 */
	private function load_dependencies() {
		require_once CONTENT_SCHEDULER_PATH . 'includes/class-content-scheduler-shortcode.php';
		require_once CONTENT_SCHEDULER_PATH . 'includes/class-content-scheduler-admin.php';
		require_once CONTENT_SCHEDULER_PATH . 'includes/class-content-scheduler-post-meta.php';
		require_once CONTENT_SCHEDULER_PATH . 'includes/class-content-scheduler-visibility.php';
	}

	/**
	 * Loads plugin text domain for translations.
	 */
	private function set_locale() {
		add_action( 'init', function() {
			load_plugin_textdomain(
				'content-scheduler',
				false,
				dirname( CONTENT_SCHEDULER_BASENAME ) . '/languages/'
			);
		} );
	}

	/**
	 * Registers all WordPress hooks.
	 */
	private function define_hooks() {
		$shortcode  = new Content_Scheduler_Shortcode();
		$admin      = new Content_Scheduler_Admin();
		$post_meta  = new Content_Scheduler_Post_Meta();
		$visibility = new Content_Scheduler_Visibility();

		// Shortcode
		add_shortcode( 'cs_schedule', array( $shortcode, 'render' ) );

		// Admin assets
		add_action( 'admin_enqueue_scripts', array( $admin, 'enqueue_scripts' ) );

		// Admin dashboard page
		add_action( 'admin_menu', array( $admin, 'register_menu' ) );

		// Post meta box (for full post/page scheduling)
		add_action( 'add_meta_boxes', array( $post_meta, 'register_meta_box' ) );
		add_action( 'save_post',      array( $post_meta, 'save_meta_box' ), 10, 2 );

		// Front-end: hide posts/pages outside their schedule
		add_action( 'wp_enqueue_scripts', array( $shortcode, 'enqueue_scripts' ) );
		add_filter( 'the_content',        array( $visibility, 'maybe_hide_post_content' ) );
		add_filter( 'post_class',         array( $visibility, 'add_hidden_post_class' ), 10, 3 );

		// Settings link on plugins page
		add_filter(
			'plugin_action_links_' . CONTENT_SCHEDULER_BASENAME,
			array( $admin, 'add_settings_link' )
		);
	}

	/**
	 * Runs on plugin activation.
	 */
	public static function activate() {
		if ( ! get_option( 'content_scheduler_settings' ) ) {
			add_option( 'content_scheduler_settings', array(
				'hide_method' => 'css',    // 'css' = display:none | 'remove' = strip HTML
				'timezone'    => get_option( 'timezone_string', 'UTC' ),
			) );
		}
		flush_rewrite_rules();
	}

	/**
	 * Runs on plugin deactivation.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}
}
