<?php
/**
 * Adds a meta box to posts/pages to schedule their entire visibility.
 *
 * @package Content_Scheduler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Content_Scheduler_Post_Meta {

	/** Meta key for start date. */
	const META_START = '_cs_visibility_start';

	/** Meta key for end date. */
	const META_END = '_cs_visibility_end';

	/**
	 * Registers the meta box on all public post types.
	 */
	public function register_meta_box() {
		$post_types = get_post_types( array( 'public' => true ), 'names' );

		foreach ( $post_types as $post_type ) {
			add_meta_box(
				'content-scheduler-visibility',
				__( 'Content Scheduler', 'content-scheduler' ),
				array( $this, 'render_meta_box' ),
				$post_type,
				'side',
				'default'
			);
		}
	}

	/**
	 * Renders the meta box HTML.
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( 'cs_save_post_visibility', 'cs_post_visibility_nonce' );

		$start = get_post_meta( $post->ID, self::META_START, true );
		$end   = get_post_meta( $post->ID, self::META_END,   true );
		?>
		<p class="cs-meta-description">
			<?php esc_html_e( 'Leave empty to always show. Dates use your site\'s timezone.', 'content-scheduler' ); ?>
		</p>

		<p>
			<label for="cs_visibility_start">
				<strong><?php esc_html_e( 'Show from', 'content-scheduler' ); ?></strong>
			</label><br>
			<input
				type="datetime-local"
				id="cs_visibility_start"
				name="cs_visibility_start"
				value="<?php echo esc_attr( $start ); ?>"
				class="cs-datetime-input"
			>
		</p>

		<p>
			<label for="cs_visibility_end">
				<strong><?php esc_html_e( 'Hide after', 'content-scheduler' ); ?></strong>
			</label><br>
			<input
				type="datetime-local"
				id="cs_visibility_end"
				name="cs_visibility_end"
				value="<?php echo esc_attr( $end ); ?>"
				class="cs-datetime-input"
			>
		</p>

		<?php if ( $start || $end ) : ?>
			<p class="cs-meta-status">
				<?php
				$this->render_status_badge( $start, $end );
				?>
			</p>
		<?php endif; ?>
		<?php
	}

	/**
	 * Saves meta box data securely.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function save_meta_box( $post_id, $post ) {
		// Verify nonce.
		if ( ! isset( $_POST['cs_post_visibility_nonce'] ) ||
			 ! wp_verify_nonce(
				 sanitize_text_field( wp_unslash( $_POST['cs_post_visibility_nonce'] ) ),
				 'cs_save_post_visibility'
			 )
		) {
			return;
		}

		// Don't save on autosave or bulk edit.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check user capability.
		$post_type_obj = get_post_type_object( $post->post_type );
		if ( ! current_user_can( $post_type_obj->cap->edit_post, $post_id ) ) {
			return;
		}

		// Save start date.
		if ( isset( $_POST['cs_visibility_start'] ) ) {
			$start = sanitize_text_field( wp_unslash( $_POST['cs_visibility_start'] ) );
			if ( $start ) {
				update_post_meta( $post_id, self::META_START, $start );
			} else {
				delete_post_meta( $post_id, self::META_START );
			}
		}

		// Save end date.
		if ( isset( $_POST['cs_visibility_end'] ) ) {
			$end = sanitize_text_field( wp_unslash( $_POST['cs_visibility_end'] ) );
			if ( $end ) {
				update_post_meta( $post_id, self::META_END, $end );
			} else {
				delete_post_meta( $post_id, self::META_END );
			}
		}
	}

	/**
	 * Renders a human-readable status badge based on dates.
	 *
	 * @param string $start Start date string.
	 * @param string $end   End date string.
	 */
	private function render_status_badge( $start, $end ) {
		$now      = current_time( 'Y-m-d H:i' );
		$active   = ( ! $start || $now >= $start ) && ( ! $end || $now <= $end );
		$upcoming = $start && $now < $start;

		if ( $active ) {
			echo '<span class="cs-badge cs-badge--active">'
				. esc_html__( 'Visible now', 'content-scheduler' )
				. '</span>';
		} elseif ( $upcoming ) {
			echo '<span class="cs-badge cs-badge--upcoming">'
				. esc_html__( 'Scheduled', 'content-scheduler' )
				. '</span>';
		} else {
			echo '<span class="cs-badge cs-badge--expired">'
				. esc_html__( 'Expired', 'content-scheduler' )
				. '</span>';
		}
	}
}
