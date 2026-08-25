<?php
/**
 * Product model.
 *
 * @package WordPress_ERP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CRUD for products / inventory.
 */
class WERP_Product {

	/**
	 * Get one product.
	 *
	 * @param int $id Product ID.
	 * @return object|null
	 */
	public static function get( $id ) {
		global $wpdb;
		$table = WERP_DB::table( 'products' );
		return $wpdb->get_row(
			$wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", absint( $id ) )
		);
	}

	/**
	 * List products.
	 *
	 * @param array $args Query args.
	 * @return array
	 */
	public static function all( $args = array() ) {
		global $wpdb;
		$table = WERP_DB::table( 'products' );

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
			$where[]  = '(name LIKE %s OR sku LIKE %s OR category LIKE %s)';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		if ( $args['status'] ) {
			$where[]  = 'status = %s';
			$params[] = $args['status'];
		}

		$allowed_orderby = array( 'id', 'name', 'sku', 'price', 'stock', 'status', 'created_at' );
		$orderby         = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'name';
		$order           = strtoupper( $args['order'] ) === 'DESC' ? 'DESC' : 'ASC';
		$offset          = max( 0, ( absint( $args['page'] ) - 1 ) * absint( $args['per_page'] ) );
		$limit           = absint( $args['per_page'] );

		$sql      = "SELECT * FROM {$table} WHERE " . implode( ' AND ', $where ) . " ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d";
		$params[] = $limit;
		$params[] = $offset;

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
	}

	/**
	 * Count products.
	 *
	 * @param array $args Filters.
	 * @return int
	 */
	public static function count( $args = array() ) {
		global $wpdb;
		$table = WERP_DB::table( 'products' );
		if ( ! empty( $args['status'] ) ) {
			return (int) $wpdb->get_var(
				$wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $args['status'] )
			);
		}
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	}

	/**
	 * Low stock count (stock <= 5).
	 *
	 * @return int
	 */
	public static function low_stock_count() {
		global $wpdb;
		$table = WERP_DB::table( 'products' );
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE status = 'active' AND stock <= 5" );
	}

	/**
	 * Save product.
	 *
	 * @param array    $data Data.
	 * @param int|null $id   ID.
	 * @return int|false
	 */
	public static function save( $data, $id = null ) {
		global $wpdb;
		$table = WERP_DB::table( 'products' );

		$row = array(
			'sku'         => sanitize_text_field( $data['sku'] ?? '' ),
			'name'        => sanitize_text_field( $data['name'] ?? '' ),
			'description' => sanitize_textarea_field( $data['description'] ?? '' ),
			'price'       => WERP_DB::money( $data['price'] ?? 0 ),
			'cost'        => WERP_DB::money( $data['cost'] ?? 0 ),
			'stock'       => (int) ( $data['stock'] ?? 0 ),
			'unit'        => sanitize_text_field( $data['unit'] ?? 'pcs' ),
			'category'    => sanitize_text_field( $data['category'] ?? '' ),
			'status'      => in_array( $data['status'] ?? 'active', array( 'active', 'inactive' ), true ) ? $data['status'] : 'active',
		);

		if ( empty( $row['name'] ) ) {
			return false;
		}

		$formats = array( '%s', '%s', '%s', '%f', '%f', '%d', '%s', '%s', '%s' );

		if ( $id ) {
			$wpdb->update( $table, $row, array( 'id' => absint( $id ) ), $formats, array( '%d' ) );
			return absint( $id );
		}

		$wpdb->insert( $table, $row, $formats );
		return (int) $wpdb->insert_id;
	}

	/**
	 * Delete product.
	 *
	 * @param int $id Product ID.
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;
		return (bool) $wpdb->delete( WERP_DB::table( 'products' ), array( 'id' => absint( $id ) ), array( '%d' ) );
	}

	/**
	 * Options for selects.
	 *
	 * @return array
	 */
	public static function options() {
		global $wpdb;
		$table = WERP_DB::table( 'products' );
		$rows  = $wpdb->get_results( "SELECT id, name, sku, price FROM {$table} WHERE status = 'active' ORDER BY name ASC" );
		$out   = array();
		foreach ( $rows as $row ) {
			$label           = $row->sku ? "{$row->name} ({$row->sku})" : $row->name;
			$out[ $row->id ] = array(
				'label' => $label,
				'price' => (float) $row->price,
			);
		}
		return $out;
	}
}
