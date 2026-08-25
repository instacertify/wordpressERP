<?php
/**
 * Uninstall cleanup.
 *
 * @package WordPress_ERP
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$tables = array(
	$wpdb->prefix . 'werp_invoice_items',
	$wpdb->prefix . 'werp_invoices',
	$wpdb->prefix . 'werp_products',
	$wpdb->prefix . 'werp_customers',
);

foreach ( $tables as $table ) {
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$wpdb->query( "DROP TABLE IF EXISTS {$table}" );
}

delete_option( 'werp_db_version' );
