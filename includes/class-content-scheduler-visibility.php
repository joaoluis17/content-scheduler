<?php
/**
 * Controls visibility of entire posts/pages based on post meta dates.
 *
 * @package Content_Scheduler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Content_Scheduler_Visibility {

	/**
	 * Wraps post content in a hidden div if the post is outside its schedule.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public function maybe_hide_post_content( $content ) {
		if ( ! is_singular() || is_admin() ) {
			return $content;
		}

		$post_id = get_the_ID();

		if ( ! $post_id || ! $this->is_post_hidden( $post_id ) ) {
			return $content;
		}

		return '<div class="cs-post-hidden cs-hidden" style="display:none;">' . $content . '</div>';
	}

	/**
	 * Adds a CSS class to hidden posts in loops (archives, etc.).
	 *
	 * @param string[] $classes Array of classes.
	 * @param string   $class   Additional class string.
	 * @param int      $post_id Post ID.
	 * @return string[]
	 */
	public function add_hidden_post_class( $classes, $class, $post_id ) {
		if ( is_admin() ) {
			return $classes;
		}

		if ( $post_id && $this->is_post_hidden( $post_id ) ) {
			$classes[] = 'cs-post-hidden';
			$classes[] = 'cs-hidden';
		}

		return $classes;
	}

	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/**
	 * Determines if a post should be hidden based on its scheduled dates.
	 *
	 * @param int $post_id Post ID.
	 * @return bool True if the post should be hidden.
	 */
	public function is_post_hidden( $post_id ) {
		$start = get_post_meta( $post_id, '_cs_visibility_start', true );
		$end   = get_post_meta( $post_id, '_cs_visibility_end',   true );

		// No schedule set — always visible.
		if ( ! $start && ! $end ) {
			return false;
		}

		$now = current_time( 'Y-m-d H:i' );

		if ( $start && $now < $start ) {
			return true;
		}

		if ( $end && $now > $end ) {
			return true;
		}

		return false;
	}
}
