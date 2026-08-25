<?php
/**
 * Invoice model.
 *
 * @package WordPress_ERP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CRUD for invoices and line items.
 */
class WERP_Invoice {

	/**
	 * Get invoice with items and customer.
	 *
	 * @param int $id Invoice ID.
	 * @return object|null
	 */
	public static function get( $id ) {
		global $wpdb;
		$invoices = WERP_DB::table( 'invoices' );
		$items    = WERP_DB::table( 'invoice_items' );

		$invoice = $wpdb->get_row(
			$wpdb->prepare( "SELECT * FROM {$invoices} WHERE id = %d", absint( $id ) )
		);

		if ( ! $invoice ) {
			return null;
		}

		$invoice->items    = $wpdb->get_results(
			$wpdb->prepare( "SELECT * FROM {$items} WHERE invoice_id = %d ORDER BY id ASC", absint( $id ) )
		);
		$invoice->customer = WERP_Customer::get( $invoice->customer_id );

		return $invoice;
	}

	/**
	 * List invoices.
	 *
	 * @param array $args Query args.
	 * @return array
	 */
	public static function all( $args = array() ) {
		global $wpdb;
		$invoices  = WERP_DB::table( 'invoices' );
		$customers = WERP_DB::table( 'customers' );

		$defaults = array(
			'search'   => '',
			'status'   => '',
			'orderby'  => 'issue_date',
			'order'    => 'DESC',
			'per_page' => 50,
			'page'     => 1,
		);
		$args = wp_parse_args( $args, $defaults );

		$where  = array( '1=1' );
		$params = array();

		if ( $args['search'] ) {
			$like     = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$where[]  = '(i.invoice_number LIKE %s OR c.name LIKE %s OR c.company LIKE %s)';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		if ( $args['status'] ) {
			$where[]  = 'i.status = %s';
			$params[] = $args['status'];
		}

		$allowed_orderby = array( 'id', 'invoice_number', 'issue_date', 'due_date', 'total', 'status' );
		$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'issue_date';
		$order           = strtoupper( $args['order'] ) === 'ASC' ? 'ASC' : 'DESC';
		$offset          = max( 0, ( absint( $args['page'] ) - 1 ) * absint( $args['per_page'] ) );
		$limit           = absint( $args['per_page'] );

		$sql = "SELECT i.*, c.name AS customer_name, c.company AS customer_company
			FROM {$invoices} i
			LEFT JOIN {$customers} c ON c.id = i.customer_id
			WHERE " . implode( ' AND ', $where ) . "
			ORDER BY i.{$orderby} {$order}
			LIMIT %d OFFSET %d";

		$params[] = $limit;
		$params[] = $offset;

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
	}

	/**
	 * Count invoices.
	 *
	 * @param array $args Filters.
	 * @return int
	 */
	public static function count( $args = array() ) {
		global $wpdb;
		$table = WERP_DB::table( 'invoices' );
		if ( ! empty( $args['status'] ) ) {
			return (int) $wpdb->get_var(
				$wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $args['status'] )
			);
		}
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	}

	/**
	 * Sum of paid invoice totals.
	 *
	 * @return float
	 */
	public static function revenue_paid() {
		global $wpdb;
		$table = WERP_DB::table( 'invoices' );
		return (float) $wpdb->get_var( "SELECT COALESCE(SUM(total),0) FROM {$table} WHERE status = 'paid'" );
	}

	/**
	 * Next invoice number.
	 *
	 * @return string
	 */
	public static function next_number() {
		global $wpdb;
		$table = WERP_DB::table( 'invoices' );
		$max   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
		return 'INV-' . str_pad( (string) ( $max + 1 ), 5, '0', STR_PAD_LEFT );
	}

	/**
	 * Save invoice + line items.
	 *
	 * @param array    $data  Invoice fields + items[].
	 * @param int|null $id    Existing ID.
	 * @return int|false
	 */
	public static function save( $data, $id = null ) {
		global $wpdb;

		$invoices = WERP_DB::table( 'invoices' );
		$items_t  = WERP_DB::table( 'invoice_items' );

		$items   = isset( $data['items'] ) && is_array( $data['items'] ) ? $data['items'] : array();
		$subtotal = 0.0;
		$clean_items = array();

		foreach ( $items as $item ) {
			$desc  = sanitize_text_field( $item['description'] ?? '' );
			$qty   = WERP_DB::money( $item['quantity'] ?? 1 );
			$price = WERP_DB::money( $item['unit_price'] ?? 0 );
			if ( '' === $desc && $qty <= 0 ) {
				continue;
			}
			$line = WERP_DB::money( $qty * $price );
			$subtotal += $line;
			$clean_items[] = array(
				'product_id'  => ! empty( $item['product_id'] ) ? absint( $item['product_id'] ) : null,
				'description' => $desc ? $desc : __( 'Item', 'wordpress-erp' ),
				'quantity'    => $qty,
				'unit_price'  => $price,
				'line_total'  => $line,
			);
		}

		$tax_rate   = WERP_DB::money( $data['tax_rate'] ?? 0 );
		$tax_amount = WERP_DB::money( $subtotal * ( $tax_rate / 100 ) );
		$total      = WERP_DB::money( $subtotal + $tax_amount );

		$statuses = array( 'draft', 'sent', 'paid', 'cancelled', 'overdue' );
		$status   = in_array( $data['status'] ?? 'draft', $statuses, true ) ? $data['status'] : 'draft';

		$row = array(
			'invoice_number' => sanitize_text_field( $data['invoice_number'] ?? self::next_number() ),
			'customer_id'    => absint( $data['customer_id'] ?? 0 ),
			'issue_date'     => WERP_DB::sanitize_date( $data['issue_date'] ?? gmdate( 'Y-m-d' ) ),
			'due_date'       => WERP_DB::sanitize_date( $data['due_date'] ?? '' ),
			'status'         => $status,
			'subtotal'       => $subtotal,
			'tax_rate'       => $tax_rate,
			'tax_amount'     => $tax_amount,
			'total'          => $total,
			'notes'          => sanitize_textarea_field( $data['notes'] ?? '' ),
		);

		if ( empty( $row['customer_id'] ) || empty( $row['issue_date'] ) ) {
			return false;
		}

		if ( empty( $row['due_date'] ) ) {
			$row['due_date'] = null;
		}

		$formats = array( '%s', '%d', '%s', '%s', '%s', '%f', '%f', '%f', '%f', '%s' );

		if ( $id ) {
			$id = absint( $id );
			$wpdb->update( $invoices, $row, array( 'id' => $id ), $formats, array( '%d' ) );
			$wpdb->delete( $items_t, array( 'invoice_id' => $id ), array( '%d' ) );
		} else {
			$wpdb->insert( $invoices, $row, $formats );
			$id = (int) $wpdb->insert_id;
			if ( ! $id ) {
				return false;
			}
		}

		foreach ( $clean_items as $item ) {
			$wpdb->insert(
				$items_t,
				array(
					'invoice_id'  => $id,
					'product_id'  => $item['product_id'],
					'description' => $item['description'],
					'quantity'    => $item['quantity'],
					'unit_price'  => $item['unit_price'],
					'line_total'  => $item['line_total'],
				),
				array( '%d', '%d', '%s', '%f', '%f', '%f' )
			);
		}

		return $id;
	}

	/**
	 * Delete invoice and items.
	 *
	 * @param int $id Invoice ID.
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;
		$id = absint( $id );
		$wpdb->delete( WERP_DB::table( 'invoice_items' ), array( 'invoice_id' => $id ), array( '%d' ) );
		return (bool) $wpdb->delete( WERP_DB::table( 'invoices' ), array( 'id' => $id ), array( '%d' ) );
	}
}
