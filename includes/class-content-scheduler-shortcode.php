<?php
/**
 * Handles the [cs_schedule] shortcode.
 *
 * Usage:
 *   [cs_schedule start="2024-06-01 00:00" end="2024-06-30 23:59"]
 *     Your content here
 *   [/cs_schedule]
 *
 *   Both start and end are optional:
 *   - Only start: content appears from that date onwards.
 *   - Only end:   content disappears after that date.
 *   - Neither:    content always visible (no-op, warns in debug mode).
 *
 * @package Content_Scheduler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Content_Scheduler_Shortcode {

	/**
	 * Renders the shortcode output.
	 *
	 * @param array       $atts    Shortcode attributes.
	 * @param string|null $content Enclosed content.
	 * @return string
	 */
	public function render( $atts, $content = null ) {
		$atts = shortcode_atts(
			array(
				'start'   => '',   // e.g. "2024-06-01 08:00"
				'end'     => '',   // e.g. "2024-06-30 23:59"
				'id'      => '',   // optional custom CSS id
				'class'   => '',   // optional extra CSS classes
			),
			$atts,
			'cs_schedule'
		);

		// Nothing to show if no content was wrapped.
		if ( null === $content || '' === trim( $content ) ) {
			return '';
		}

		$now   = $this->get_current_time();
		$start = $this->parse_date( $atts['start'] );
		$end   = $this->parse_date( $atts['end'] );

		$is_before_start = $start && $now < $start;
		$is_after_end    = $end   && $now > $end;
		$is_hidden       = $is_before_start || $is_after_end;

		// Build wrapper attributes.
		$wrapper_id    = $atts['id'] ? ' id="' . esc_attr( $atts['id'] ) . '"' : '';
		$extra_classes = $atts['class'] ? ' ' . esc_attr( $atts['class'] ) : '';
		$hidden_class  = $is_hidden ? ' cs-hidden' : '';
		$inline_style  = $is_hidden ? ' style="display:none;"' : '';

		// Data attributes for JS-based live countdown (future enhancement).
		$data_start = $atts['start'] ? ' data-cs-start="' . esc_attr( $atts['start'] ) . '"' : '';
		$data_end   = $atts['end']   ? ' data-cs-end="'   . esc_attr( $atts['end'] )   . '"' : '';

		$output  = sprintf(
			'<div%s class="cs-scheduled-content%s%s"%s%s%s>',
			$wrapper_id,
			$extra_classes,
			$hidden_class,
			$inline_style,
			$data_start,
			$data_end
		);
		$output .= do_shortcode( $content );
		$output .= '</div>';

		return $output;
	}

	/**
	 * Enqueues front-end stylesheet.
	 */
	public function enqueue_scripts() {
		wp_enqueue_style(
			'content-scheduler',
			CONTENT_SCHEDULER_URL . 'assets/css/content-scheduler.css',
			array(),
			CONTENT_SCHEDULER_VERSION
		);
	}

	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/**
	 * Returns the current timestamp using the site's configured timezone.
	 *
	 * @return int Unix timestamp.
	 */
	private function get_current_time() {
		return current_time( 'timestamp' ); // respects WP timezone setting
	}

	/**
	 * Parses a date string (Y-m-d H:i or Y-m-d) into a Unix timestamp.
	 *
	 * @param string $date_string Raw attribute value.
	 * @return int|false Timestamp or false if empty / invalid.
	 */
	private function parse_date( $date_string ) {
		$date_string = sanitize_text_field( trim( $date_string ) );

		if ( '' === $date_string ) {
			return false;
		}

		// Try full datetime first, then date-only.
		$formats = array( 'Y-m-d H:i', 'Y-m-d H:i:s', 'Y-m-d' );

		foreach ( $formats as $format ) {
			$dt = DateTime::createFromFormat( $format, $date_string, $this->get_site_timezone() );
			if ( $dt && ! array_sum( DateTime::getLastErrors() ) ) {
				return $dt->getTimestamp();
			}
		}

		return false;
	}

	/**
	 * Returns a DateTimeZone object based on WP settings.
	 *
	 * @return DateTimeZone
	 */
	private function get_site_timezone() {
		$tz_string = get_option( 'timezone_string' );

		if ( $tz_string ) {
			return new DateTimeZone( $tz_string );
		}

		// Fallback: GMT offset.
		$offset  = (float) get_option( 'gmt_offset', 0 );
		$hours   = (int) $offset;
		$minutes = abs( ( $offset - $hours ) * 60 );
		$sign    = $offset >= 0 ? '+' : '-';
		$tz_name = sprintf( '%s%02d:%02d', $sign, abs( $hours ), $minutes );

		return new DateTimeZone( $tz_name );
	}
}
