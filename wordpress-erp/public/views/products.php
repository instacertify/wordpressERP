<?php
/**
 * Public products shortcode.
 *
 * @package WordPress_ERP
 * @var array $products
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="werp-public">
	<table>
		<thead>
			<tr>
				<th><?php esc_html_e( 'SKU', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Product', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Category', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Price', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Stock', 'wordpress-erp' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $products as $p ) : ?>
				<tr>
					<td><?php echo esc_html( $p->sku ); ?></td>
					<td><?php echo esc_html( $p->name ); ?></td>
					<td><?php echo esc_html( $p->category ); ?></td>
					<td><?php echo esc_html( WERP_Plugin::money( $p->price ) ); ?></td>
					<td><?php echo esc_html( (string) $p->stock ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
