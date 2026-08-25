<?php
/**
 * Database helpers.
 *
 * @package WordPress_ERP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared DB utilities for ERP models.
 */
class WERP_DB {

	/**
	 * Prefixed table name.
	 *
	 * @param string $name Logical table key (customers, products, invoices, invoice_items).
	 * @return string
	 */
	public static function table( $name ) {
		global $wpdb;
		return $wpdb->prefix . 'werp_' . $name;
	}

	/**
	 * Sanitize a date string (Y-m-d) or return empty.
	 *
	 * @param string $date Raw date.
	 * @return string
	 */
	public static function sanitize_date( $date ) {
		$date = sanitize_text_field( $date );
		if ( empty( $date ) ) {
			return '';
		}
		$ts = strtotime( $date );
		return $ts ? gmdate( 'Y-m-d', $ts ) : '';
	}

	/**
	 * Money float.
	 *
	 * @param mixed $value Raw value.
	 * @return float
	 */
	public static function money( $value ) {
		return round( (float) $value, 2 );
	}
}
