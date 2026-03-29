<?php
/**
 * Admin area: dashboard page + assets.
 *
 * @package Content_Scheduler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Content_Scheduler_Admin {

	/**
	 * Registers the admin menu page.
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Content Scheduler', 'content-scheduler' ),
			__( 'CS Scheduler', 'content-scheduler' ),
			'edit_posts',
			'content-scheduler',
			array( $this, 'render_dashboard' ),
			'dashicons-clock',
			81
		);
	}

	/**
	 * Enqueues admin-only styles and scripts.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_scripts( $hook ) {
		wp_enqueue_style(
			'content-scheduler-admin',
			CONTENT_SCHEDULER_URL . 'assets/css/admin.css',
			array(),
			CONTENT_SCHEDULER_VERSION
		);

		wp_enqueue_script(
			'content-scheduler-admin',
			CONTENT_SCHEDULER_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			CONTENT_SCHEDULER_VERSION,
			true
		);

		wp_localize_script(
			'content-scheduler-admin',
			'csAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'cs_admin_nonce' ),
				'i18n'    => array(
					'confirmClear' => __( 'Remove schedule from this post?', 'content-scheduler' ),
				),
			)
		);
	}

	/**
	 * Adds a Settings link on the Plugins page.
	 *
	 * @param string[] $links Existing action links.
	 * @return string[]
	 */
	public function add_settings_link( $links ) {
		$url           = admin_url( 'admin.php?page=content-scheduler' );
		$settings_link = '<a href="' . esc_url( $url ) . '">'
						 . esc_html__( 'Dashboard', 'content-scheduler' )
						 . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Renders the dashboard page.
	 */
	public function render_dashboard() {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'content-scheduler' ) );
		}

		$items = $this->get_all_scheduled_posts();
		?>
		<div class="wrap cs-dashboard">
			<h1 class="wp-heading-inline">
				<?php esc_html_e( 'Content Scheduler', 'content-scheduler' ); ?>
			</h1>
			<hr class="wp-header-end">

			<!-- Shortcode reference -->
			<div class="cs-shortcode-reference">
				<h2><?php esc_html_e( 'Shortcode Reference', 'content-scheduler' ); ?></h2>
				<p><?php esc_html_e( 'Wrap any content with the shortcode below to control when it appears:', 'content-scheduler' ); ?></p>

				<div class="cs-code-block">
					<code>[cs_schedule start="2024-06-01 08:00" end="2024-06-30 23:59"]</code><br>
					<code>&nbsp;&nbsp;Your content, images, HTML, other shortcodes...</code><br>
					<code>[/cs_schedule]</code>
				</div>

				<table class="cs-attr-table widefat striped">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Attribute', 'content-scheduler' ); ?></th>
							<th><?php esc_html_e( 'Required', 'content-scheduler' ); ?></th>
							<th><?php esc_html_e( 'Description', 'content-scheduler' ); ?></th>
							<th><?php esc_html_e( 'Example', 'content-scheduler' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>start</code></td>
							<td><?php esc_html_e( 'No', 'content-scheduler' ); ?></td>
							<td><?php esc_html_e( 'Date/time to start showing content', 'content-scheduler' ); ?></td>
							<td><code>2024-06-01 08:00</code></td>
						</tr>
						<tr>
							<td><code>end</code></td>
							<td><?php esc_html_e( 'No', 'content-scheduler' ); ?></td>
							<td><?php esc_html_e( 'Date/time to stop showing content', 'content-scheduler' ); ?></td>
							<td><code>2024-06-30 23:59</code></td>
						</tr>
						<tr>
							<td><code>id</code></td>
							<td><?php esc_html_e( 'No', 'content-scheduler' ); ?></td>
							<td><?php esc_html_e( 'Custom HTML id for the wrapper div', 'content-scheduler' ); ?></td>
							<td><code>promo-banner</code></td>
						</tr>
						<tr>
							<td><code>class</code></td>
							<td><?php esc_html_e( 'No', 'content-scheduler' ); ?></td>
							<td><?php esc_html_e( 'Extra CSS class(es) for the wrapper', 'content-scheduler' ); ?></td>
							<td><code>my-banner highlight</code></td>
						</tr>
					</tbody>
				</table>
			</div>

			<!-- Scheduled posts list -->
			<div class="cs-scheduled-list">
				<h2><?php esc_html_e( 'Posts & Pages with Schedule', 'content-scheduler' ); ?></h2>

				<?php if ( empty( $items ) ) : ?>
					<p class="cs-empty-state">
						<?php esc_html_e( 'No posts or pages have a full-page schedule set yet. Use the meta box on any post/page editor.', 'content-scheduler' ); ?>
					</p>
				<?php else : ?>
					<table class="widefat striped cs-list-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Title', 'content-scheduler' ); ?></th>
								<th><?php esc_html_e( 'Type', 'content-scheduler' ); ?></th>
								<th><?php esc_html_e( 'Show from', 'content-scheduler' ); ?></th>
								<th><?php esc_html_e( 'Hide after', 'content-scheduler' ); ?></th>
								<th><?php esc_html_e( 'Status', 'content-scheduler' ); ?></th>
								<th><?php esc_html_e( 'Actions', 'content-scheduler' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $items as $item ) : ?>
								<?php $status = $this->get_status( $item['start'], $item['end'] ); ?>
								<tr>
									<td>
										<a href="<?php echo esc_url( get_edit_post_link( $item['id'] ) ); ?>">
											<?php echo esc_html( $item['title'] ); ?>
										</a>
									</td>
									<td><?php echo esc_html( $item['type'] ); ?></td>
									<td><?php echo $item['start'] ? esc_html( $item['start'] ) : '<span class="cs-na">—</span>'; ?></td>
									<td><?php echo $item['end']   ? esc_html( $item['end'] )   : '<span class="cs-na">—</span>'; ?></td>
									<td>
										<span class="cs-badge cs-badge--<?php echo esc_attr( $status['class'] ); ?>">
											<?php echo esc_html( $status['label'] ); ?>
										</span>
									</td>
									<td>
										<a href="<?php echo esc_url( get_edit_post_link( $item['id'] ) ); ?>" class="button button-small">
											<?php esc_html_e( 'Edit', 'content-scheduler' ); ?>
										</a>
										<a href="<?php echo esc_url( get_permalink( $item['id'] ) ); ?>" class="button button-small" target="_blank">
											<?php esc_html_e( 'View', 'content-scheduler' ); ?>
										</a>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/**
	 * Fetches all posts/pages that have a visibility schedule set.
	 *
	 * @return array[]
	 */
	private function get_all_scheduled_posts() {
		$post_types = get_post_types( array( 'public' => true ), 'names' );

		$query = new WP_Query( array(
			'post_type'      => array_values( $post_types ),
			'post_status'    => array( 'publish', 'draft', 'future' ),
			'posts_per_page' => 200,
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_cs_visibility_start',
					'compare' => 'EXISTS',
				),
				array(
					'key'     => '_cs_visibility_end',
					'compare' => 'EXISTS',
				),
			),
			// No order-by relevance needed here; newest first is fine.
			'orderby'        => 'modified',
			'order'          => 'DESC',
		) );

		$items = array();

		if ( $query->have_posts() ) {
			foreach ( $query->posts as $post ) {
				$start = get_post_meta( $post->ID, '_cs_visibility_start', true );
				$end   = get_post_meta( $post->ID, '_cs_visibility_end',   true );

				if ( ! $start && ! $end ) {
					continue;
				}

				$items[] = array(
					'id'    => $post->ID,
					'title' => get_the_title( $post ),
					'type'  => get_post_type_object( $post->post_type )->labels->singular_name,
					'start' => $start,
					'end'   => $end,
				);
			}
		}

		wp_reset_postdata();

		return $items;
	}

	/**
	 * Returns a status label and CSS modifier for a date pair.
	 *
	 * @param string $start Start date string.
	 * @param string $end   End date string.
	 * @return array { label: string, class: string }
	 */
	private function get_status( $start, $end ) {
		$now = current_time( 'Y-m-d H:i' );

		if ( $start && $now < $start ) {
			return array(
				'label' => __( 'Scheduled', 'content-scheduler' ),
				'class' => 'upcoming',
			);
		}

		if ( $end && $now > $end ) {
			return array(
				'label' => __( 'Expired', 'content-scheduler' ),
				'class' => 'expired',
			);
		}

		return array(
			'label' => __( 'Active', 'content-scheduler' ),
			'class' => 'active',
		);
	}
}
