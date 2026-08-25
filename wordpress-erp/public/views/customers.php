<?php
/**
 * Public customers shortcode.
 *
 * @package WordPress_ERP
 * @var array $customers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="werp-public">
	<table>
		<thead>
			<tr>
				<th><?php esc_html_e( 'Name', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Company', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Email', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Phone', 'wordpress-erp' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $customers as $c ) : ?>
				<tr>
					<td><?php echo esc_html( $c->name ); ?></td>
					<td><?php echo esc_html( $c->company ); ?></td>
					<td><?php echo esc_html( $c->email ); ?></td>
					<td><?php echo esc_html( $c->phone ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
