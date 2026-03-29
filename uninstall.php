<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * Removes all plugin options and post meta to leave no trace.
 *
 * @package Content_Scheduler
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Remove plugin settings.
delete_option( 'content_scheduler_settings' );

// Remove all post meta added by this plugin.
global $wpdb;

$wpdb->delete(
	$wpdb->postmeta,
	array( 'meta_key' => '_cs_visibility_start' ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	array( '%s' )
);

$wpdb->delete(
	$wpdb->postmeta,
	array( 'meta_key' => '_cs_visibility_end' ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	array( '%s' )
);
