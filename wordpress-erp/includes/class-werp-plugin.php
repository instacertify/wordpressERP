<?php
/**
 * Main plugin bootstrap.
 *
 * @package WordPress_ERP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers admin, assets, and shortcodes.
 */
class WERP_Plugin {

	/**
	 * Singleton.
	 *
	 * @var WERP_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return WERP_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hook into WordPress.
	 */
	public function run() {
		add_action( 'admin_menu', array( $this, 'register_menus' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public' ) );
		add_action( 'admin_post_werp_save_customer', array( $this, 'handle_save_customer' ) );
		add_action( 'admin_post_werp_delete_customer', array( $this, 'handle_delete_customer' ) );
		add_action( 'admin_post_werp_save_product', array( $this, 'handle_save_product' ) );
		add_action( 'admin_post_werp_delete_product', array( $this, 'handle_delete_product' ) );
		add_action( 'admin_post_werp_save_invoice', array( $this, 'handle_save_invoice' ) );
		add_action( 'admin_post_werp_delete_invoice', array( $this, 'handle_delete_invoice' ) );
		add_shortcode( 'werp_invoice', array( $this, 'shortcode_invoice' ) );
		add_shortcode( 'werp_products', array( $this, 'shortcode_products' ) );
		add_shortcode( 'werp_customers', array( $this, 'shortcode_customers' ) );
	}

	/**
	 * Admin menus.
	 */
	public function register_menus() {
		add_menu_page(
			__( 'WordPress ERP', 'wordpress-erp' ),
			__( 'ERP', 'wordpress-erp' ),
			'manage_options',
			'werp-dashboard',
			array( $this, 'page_dashboard' ),
			'dashicons-chart-area',
			26
		);

		add_submenu_page( 'werp-dashboard', __( 'Dashboard', 'wordpress-erp' ), __( 'Dashboard', 'wordpress-erp' ), 'manage_options', 'werp-dashboard', array( $this, 'page_dashboard' ) );
		add_submenu_page( 'werp-dashboard', __( 'Customers', 'wordpress-erp' ), __( 'Customers', 'wordpress-erp' ), 'manage_options', 'werp-customers', array( $this, 'page_customers' ) );
		add_submenu_page( 'werp-dashboard', __( 'Products', 'wordpress-erp' ), __( 'Products', 'wordpress-erp' ), 'manage_options', 'werp-products', array( $this, 'page_products' ) );
		add_submenu_page( 'werp-dashboard', __( 'Invoices', 'wordpress-erp' ), __( 'Invoices', 'wordpress-erp' ), 'manage_options', 'werp-invoices', array( $this, 'page_invoices' ) );
	}

	/**
	 * Admin assets.
	 *
	 * @param string $hook Hook suffix.
	 */
	public function enqueue_admin( $hook ) {
		if ( false === strpos( $hook, 'werp-' ) ) {
			return;
		}
		wp_enqueue_style( 'werp-admin', WERP_PLUGIN_URL . 'admin/css/admin.css', array(), WERP_VERSION );
		wp_enqueue_script( 'werp-admin', WERP_PLUGIN_URL . 'admin/js/admin.js', array( 'jquery' ), WERP_VERSION, true );
		wp_localize_script(
			'werp-admin',
			'werpAdmin',
			array(
				'products' => WERP_Product::options(),
				'i18n'     => array(
					'remove' => __( 'Remove', 'wordpress-erp' ),
					'item'   => __( 'Item', 'wordpress-erp' ),
				),
			)
		);
	}

	/**
	 * Front-end assets.
	 */
	public function enqueue_public() {
		wp_register_style( 'werp-public', WERP_PLUGIN_URL . 'public/css/public.css', array(), WERP_VERSION );
	}

	/**
	 * Dashboard page.
	 */
	public function page_dashboard() {
		$this->require_cap();
		$stats = array(
			'customers'  => WERP_Customer::count(),
			'products'   => WERP_Product::count( array( 'status' => 'active' ) ),
			'invoices'   => WERP_Invoice::count(),
			'paid'       => WERP_Invoice::count( array( 'status' => 'paid' ) ),
			'revenue'    => WERP_Invoice::revenue_paid(),
			'low_stock'  => WERP_Product::low_stock_count(),
			'recent'     => WERP_Invoice::all( array( 'per_page' => 8 ) ),
		);
		include WERP_PLUGIN_DIR . 'admin/views/dashboard.php';
	}

	/**
	 * Customers list / edit.
	 */
	public function page_customers() {
		$this->require_cap();
		$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : 'list'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$id     = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'edit' === $action || 'new' === $action ) {
			$customer = $id ? WERP_Customer::get( $id ) : null;
			include WERP_PLUGIN_DIR . 'admin/views/customer-edit.php';
			return;
		}

		$search    = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$customers = WERP_Customer::all( array( 'search' => $search ) );
		include WERP_PLUGIN_DIR . 'admin/views/customers-list.php';
	}

	/**
	 * Products list / edit.
	 */
	public function page_products() {
		$this->require_cap();
		$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : 'list'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$id     = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'edit' === $action || 'new' === $action ) {
			$product = $id ? WERP_Product::get( $id ) : null;
			include WERP_PLUGIN_DIR . 'admin/views/product-edit.php';
			return;
		}

		$search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$products = WERP_Product::all( array( 'search' => $search ) );
		include WERP_PLUGIN_DIR . 'admin/views/products-list.php';
	}

	/**
	 * Invoices list / edit / view.
	 */
	public function page_invoices() {
		$this->require_cap();
		$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : 'list'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$id     = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'view' === $action && $id ) {
			$invoice = WERP_Invoice::get( $id );
			include WERP_PLUGIN_DIR . 'admin/views/invoice-view.php';
			return;
		}

		if ( 'edit' === $action || 'new' === $action ) {
			$invoice   = $id ? WERP_Invoice::get( $id ) : null;
			$customers = WERP_Customer::options();
			$products  = WERP_Product::options();
			include WERP_PLUGIN_DIR . 'admin/views/invoice-edit.php';
			return;
		}

		$search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$status   = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$invoices = WERP_Invoice::all( array( 'search' => $search, 'status' => $status ) );
		include WERP_PLUGIN_DIR . 'admin/views/invoices-list.php';
	}

	/**
	 * Save customer handler.
	 */
	public function handle_save_customer() {
		$this->require_cap();
		check_admin_referer( 'werp_save_customer' );

		$id   = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		$data = wp_unslash( $_POST );
		$saved = WERP_Customer::save( $data, $id ? $id : null );

		$redirect = admin_url( 'admin.php?page=werp-customers' );
		if ( $saved ) {
			$redirect = add_query_arg(
				array(
					'action'  => 'edit',
					'id'      => $saved,
					'updated' => 1,
				),
				$redirect
			);
		} else {
			$redirect = add_query_arg( 'error', 1, $redirect );
		}
		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Delete customer.
	 */
	public function handle_delete_customer() {
		$this->require_cap();
		check_admin_referer( 'werp_delete_customer' );
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		if ( $id ) {
			WERP_Customer::delete( $id );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=werp-customers&deleted=1' ) );
		exit;
	}

	/**
	 * Save product.
	 */
	public function handle_save_product() {
		$this->require_cap();
		check_admin_referer( 'werp_save_product' );

		$id    = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		$data  = wp_unslash( $_POST );
		$saved = WERP_Product::save( $data, $id ? $id : null );

		$redirect = admin_url( 'admin.php?page=werp-products' );
		if ( $saved ) {
			$redirect = add_query_arg(
				array(
					'action'  => 'edit',
					'id'      => $saved,
					'updated' => 1,
				),
				$redirect
			);
		} else {
			$redirect = add_query_arg( 'error', 1, $redirect );
		}
		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Delete product.
	 */
	public function handle_delete_product() {
		$this->require_cap();
		check_admin_referer( 'werp_delete_product' );
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		if ( $id ) {
			WERP_Product::delete( $id );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=werp-products&deleted=1' ) );
		exit;
	}

	/**
	 * Save invoice.
	 */
	public function handle_save_invoice() {
		$this->require_cap();
		check_admin_referer( 'werp_save_invoice' );

		$id   = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		$data = wp_unslash( $_POST );

		if ( isset( $data['items'] ) && is_array( $data['items'] ) ) {
			// Keep structure; model sanitizes.
		} else {
			$data['items'] = array();
		}

		$saved = WERP_Invoice::save( $data, $id ? $id : null );

		$redirect = admin_url( 'admin.php?page=werp-invoices' );
		if ( $saved ) {
			$redirect = add_query_arg(
				array(
					'action'  => 'edit',
					'id'      => $saved,
					'updated' => 1,
				),
				$redirect
			);
		} else {
			$redirect = add_query_arg( 'error', 1, $redirect );
		}
		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Delete invoice.
	 */
	public function handle_delete_invoice() {
		$this->require_cap();
		check_admin_referer( 'werp_delete_invoice' );
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		if ( $id ) {
			WERP_Invoice::delete( $id );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=werp-invoices&deleted=1' ) );
		exit;
	}

	/**
	 * Shortcode: [werp_invoice id="1"]
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public function shortcode_invoice( $atts ) {
		$atts = shortcode_atts( array( 'id' => 0 ), $atts, 'werp_invoice' );
		$id   = absint( $atts['id'] );
		if ( ! $id ) {
			return '<p class="werp-notice">' . esc_html__( 'Invoice ID required.', 'wordpress-erp' ) . '</p>';
		}
		$invoice = WERP_Invoice::get( $id );
		if ( ! $invoice ) {
			return '<p class="werp-notice">' . esc_html__( 'Invoice not found.', 'wordpress-erp' ) . '</p>';
		}
		wp_enqueue_style( 'werp-public' );
		ob_start();
		include WERP_PLUGIN_DIR . 'public/views/invoice.php';
		return ob_get_clean();
	}

	/**
	 * Shortcode: [werp_products]
	 *
	 * @return string
	 */
	public function shortcode_products() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '';
		}
		$products = WERP_Product::all( array( 'status' => 'active', 'per_page' => 100 ) );
		wp_enqueue_style( 'werp-public' );
		ob_start();
		include WERP_PLUGIN_DIR . 'public/views/products.php';
		return ob_get_clean();
	}

	/**
	 * Shortcode: [werp_customers] — admin only.
	 *
	 * @return string
	 */
	public function shortcode_customers() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '';
		}
		$customers = WERP_Customer::all( array( 'status' => 'active', 'per_page' => 100 ) );
		wp_enqueue_style( 'werp-public' );
		ob_start();
		include WERP_PLUGIN_DIR . 'public/views/customers.php';
		return ob_get_clean();
	}

	/**
	 * Capability gate.
	 */
	private function require_cap() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access ERP.', 'wordpress-erp' ) );
		}
	}

	/**
	 * Format money for display.
	 *
	 * @param float $amount Amount.
	 * @return string
	 */
	public static function money( $amount ) {
		return '$' . number_format( (float) $amount, 2 );
	}

	/**
	 * Status badge HTML.
	 *
	 * @param string $status Status key.
	 * @return string
	 */
	public static function status_badge( $status ) {
		$status = sanitize_key( $status );
		return '<span class="werp-badge werp-badge--' . esc_attr( $status ) . '">' . esc_html( ucfirst( $status ) ) . '</span>';
	}
}
