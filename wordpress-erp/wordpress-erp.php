<?php
/**
 * Plugin Name: WordPress ERP
 * Plugin URI:  https://github.com/instacertify/wordpressERP
 * Description: An editable ERP for WordPress — manage customers, products, inventory, and invoices from the admin and the front end.
 * Version:     1.0.0
 * Author:      InstaCertify
 * Author URI:  https://instacertify.com
 * License:     GPL-2.0-or-later
 * Text Domain: wordpress-erp
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WERP_VERSION', '1.0.0' );
define( 'WERP_PLUGIN_FILE', __FILE__ );
define( 'WERP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WERP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WERP_DB_VERSION', '1.0.0' );

require_once WERP_PLUGIN_DIR . 'includes/class-werp-activator.php';
require_once WERP_PLUGIN_DIR . 'includes/class-werp-db.php';
require_once WERP_PLUGIN_DIR . 'includes/class-werp-customer.php';
require_once WERP_PLUGIN_DIR . 'includes/class-werp-product.php';
require_once WERP_PLUGIN_DIR . 'includes/class-werp-invoice.php';
require_once WERP_PLUGIN_DIR . 'includes/class-werp-plugin.php';

register_activation_hook( __FILE__, array( 'WERP_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'WERP_Activator', 'deactivate' ) );

/**
 * Boot the plugin.
 */
function werp_init() {
	$plugin = WERP_Plugin::instance();
	$plugin->run();
}
add_action( 'plugins_loaded', 'werp_init' );
