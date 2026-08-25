<?php
/**
 * Plugin activation / deactivation.
 *
 * @package WordPress_ERP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Creates custom tables and default options on activate.
 */
class WERP_Activator {

	/**
	 * Run on plugin activation.
	 */
	public static function activate() {
		self::create_tables();
		update_option( 'werp_db_version', WERP_DB_VERSION );
		flush_rewrite_rules();
	}

	/**
	 * Run on plugin deactivation.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Create ERP database tables.
	 */
	private static function create_tables() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset = $wpdb->get_charset_collate();
		$prefix  = $wpdb->prefix . 'werp_';

		$customers = "CREATE TABLE {$prefix}customers (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(191) NOT NULL,
			email varchar(191) DEFAULT '',
			phone varchar(64) DEFAULT '',
			company varchar(191) DEFAULT '',
			address text,
			city varchar(100) DEFAULT '',
			state varchar(100) DEFAULT '',
			postal_code varchar(32) DEFAULT '',
			country varchar(100) DEFAULT '',
			notes text,
			status varchar(32) NOT NULL DEFAULT 'active',
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY email (email)
		) $charset;";

		$products = "CREATE TABLE {$prefix}products (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			sku varchar(64) DEFAULT '',
			name varchar(191) NOT NULL,
			description text,
			price decimal(12,2) NOT NULL DEFAULT 0.00,
			cost decimal(12,2) NOT NULL DEFAULT 0.00,
			stock int(11) NOT NULL DEFAULT 0,
			unit varchar(32) DEFAULT 'pcs',
			category varchar(100) DEFAULT '',
			status varchar(32) NOT NULL DEFAULT 'active',
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY sku (sku),
			KEY status (status),
			KEY category (category)
		) $charset;";

		$invoices = "CREATE TABLE {$prefix}invoices (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			invoice_number varchar(64) NOT NULL,
			customer_id bigint(20) unsigned NOT NULL,
			issue_date date NOT NULL,
			due_date date DEFAULT NULL,
			status varchar(32) NOT NULL DEFAULT 'draft',
			subtotal decimal(12,2) NOT NULL DEFAULT 0.00,
			tax_rate decimal(5,2) NOT NULL DEFAULT 0.00,
			tax_amount decimal(12,2) NOT NULL DEFAULT 0.00,
			total decimal(12,2) NOT NULL DEFAULT 0.00,
			notes text,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			UNIQUE KEY invoice_number (invoice_number),
			KEY customer_id (customer_id),
			KEY status (status)
		) $charset;";

		$items = "CREATE TABLE {$prefix}invoice_items (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			invoice_id bigint(20) unsigned NOT NULL,
			product_id bigint(20) unsigned DEFAULT NULL,
			description varchar(255) NOT NULL,
			quantity decimal(12,2) NOT NULL DEFAULT 1.00,
			unit_price decimal(12,2) NOT NULL DEFAULT 0.00,
			line_total decimal(12,2) NOT NULL DEFAULT 0.00,
			PRIMARY KEY  (id),
			KEY invoice_id (invoice_id),
			KEY product_id (product_id)
		) $charset;";

		dbDelta( $customers );
		dbDelta( $products );
		dbDelta( $invoices );
		dbDelta( $items );
	}
}
