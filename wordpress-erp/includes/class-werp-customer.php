<?php
/**
 * Customer model.
 *
 * @package WordPress_ERP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CRUD for customers.
 */
class WERP_Customer {

	/**
	 * Get one customer.
	 *
	 * @param int $id Customer ID.
	 * @return object|null
	 */
	public static function get( $id ) {
		global $wpdb;
		$table = WERP_DB::table( 'customers' );
		return $wpdb->get_row(
			$wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", absint( $id ) )
		);
	}

	/**
	 * List customers with optional search.
	 *
	 * @param array $args Query args.
	 * @return array
	 */
	public static function all( $args = array() ) {
		global $wpdb;
		$table = WERP_DB::table( 'customers' );

		$defaults = array(
			'search'   => '',
			'status'   => '',
			'orderby'  => 'name',
			'order'    => 'ASC',
			'per_page' => 50,
			'page'     => 1,
		);
		$args = wp_parse_args( $args, $defaults );

		$where  = array( '1=1' );
		$params = array();

		if ( $args['search'] ) {
			$like     = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$where[]  = '(name LIKE %s OR email LIKE %s OR company LIKE %s OR phone LIKE %s)';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		if ( $args['status'] ) {
			$where[]  = 'status = %s';
			$params[] = $args['status'];
		}

		$allowed_orderby = array( 'id', 'name', 'email', 'company', 'status', 'created_at' );
		$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'name';
		$order           = strtoupper( $args['order'] ) === 'DESC' ? 'DESC' : 'ASC';
		$offset          = max( 0, ( absint( $args['page'] ) - 1 ) * absint( $args['per_page'] ) );
		$limit           = absint( $args['per_page'] );

		$sql = "SELECT * FROM {$table} WHERE " . implode( ' AND ', $where ) . " ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d";
		$params[] = $limit;
		$params[] = $offset;

		if ( count( $params ) > 2 ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
		}

		return $wpdb->get_results( $wpdb->prepare( $sql, $limit, $offset ) );
	}

	/**
	 * Count customers.
	 *
	 * @param array $args Filters.
	 * @return int
	 */
	public static function count( $args = array() ) {
		global $wpdb;
		$table = WERP_DB::table( 'customers' );
		$where = '1=1';
		if ( ! empty( $args['status'] ) ) {
			return (int) $wpdb->get_var(
				$wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $args['status'] )
			);
		}
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE {$where}" );
	}

	/**
	 * Insert or update a customer.
	 *
	 * @param array    $data Data.
	 * @param int|null $id   Existing ID or null.
	 * @return int|false
	 */
	public static function save( $data, $id = null ) {
		global $wpdb;
		$table = WERP_DB::table( 'customers' );

		$row = array(
			'name'        => sanitize_text_field( $data['name'] ?? '' ),
			'email'       => sanitize_email( $data['email'] ?? '' ),
			'phone'       => sanitize_text_field( $data['phone'] ?? '' ),
			'company'     => sanitize_text_field( $data['company'] ?? '' ),
			'address'     => sanitize_textarea_field( $data['address'] ?? '' ),
			'city'        => sanitize_text_field( $data['city'] ?? '' ),
			'state'       => sanitize_text_field( $data['state'] ?? '' ),
			'postal_code' => sanitize_text_field( $data['postal_code'] ?? '' ),
			'country'     => sanitize_text_field( $data['country'] ?? '' ),
			'notes'       => sanitize_textarea_field( $data['notes'] ?? '' ),
			'status'      => in_array( $data['status'] ?? 'active', array( 'active', 'inactive' ), true ) ? $data['status'] : 'active',
		);

		if ( empty( $row['name'] ) ) {
			return false;
		}

		$formats = array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' );

		if ( $id ) {
			$wpdb->update( $table, $row, array( 'id' => absint( $id ) ), $formats, array( '%d' ) );
			return absint( $id );
		}

		$wpdb->insert( $table, $row, $formats );
		return (int) $wpdb->insert_id;
	}

	/**
	 * Delete a customer.
	 *
	 * @param int $id Customer ID.
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;
		return (bool) $wpdb->delete( WERP_DB::table( 'customers' ), array( 'id' => absint( $id ) ), array( '%d' ) );
	}

	/**
	 * Options list for selects.
	 *
	 * @return array
	 */
	public static function options() {
		global $wpdb;
		$table = WERP_DB::table( 'customers' );
		$rows  = $wpdb->get_results( "SELECT id, name, company FROM {$table} WHERE status = 'active' ORDER BY name ASC" );
		$out   = array();
		foreach ( $rows as $row ) {
			$label         = $row->company ? $row->name . ' (' . $row->company . ')' : $row->name;
			$out[ $row->id ] = $label;
		}
		return $out;
	}
}
