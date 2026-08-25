<?php
/**
 * Public invoice shortcode view.
 *
 * @package WordPress_ERP
 * @var object $invoice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="werp-public werp-invoice">
	<div class="werp-invoice__head">
		<div>
			<div class="werp-invoice__brand">WordPress ERP</div>
			<?php if ( $invoice->customer ) : ?>
				<p>
					<strong><?php echo esc_html( $invoice->customer->name ); ?></strong><br>
					<?php echo esc_html( $invoice->customer->company ); ?><br>
					<?php echo esc_html( $invoice->customer->email ); ?>
				</p>
			<?php endif; ?>
		</div>
		<div>
			<div><strong><?php echo esc_html( $invoice->invoice_number ); ?></strong></div>
			<div><?php esc_html_e( 'Issued', 'wordpress-erp' ); ?>: <?php echo esc_html( $invoice->issue_date ); ?></div>
			<div><?php esc_html_e( 'Due', 'wordpress-erp' ); ?>: <?php echo esc_html( $invoice->due_date ); ?></div>
			<div><?php echo WERP_Plugin::status_badge( $invoice->status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</div>

	<table>
		<thead>
			<tr>
				<th><?php esc_html_e( 'Description', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Qty', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Price', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Total', 'wordpress-erp' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $invoice->items as $item ) : ?>
				<tr>
					<td><?php echo esc_html( $item->description ); ?></td>
					<td><?php echo esc_html( $item->quantity ); ?></td>
					<td><?php echo esc_html( WERP_Plugin::money( $item->unit_price ) ); ?></td>
					<td><?php echo esc_html( WERP_Plugin::money( $item->line_total ) ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<div class="werp-invoice__totals">
		<div><span><?php esc_html_e( 'Subtotal', 'wordpress-erp' ); ?></span><span><?php echo esc_html( WERP_Plugin::money( $invoice->subtotal ) ); ?></span></div>
		<div><span><?php esc_html_e( 'Tax', 'wordpress-erp' ); ?></span><span><?php echo esc_html( WERP_Plugin::money( $invoice->tax_amount ) ); ?></span></div>
		<div class="werp-invoice__grand"><span><?php esc_html_e( 'Total', 'wordpress-erp' ); ?></span><span><?php echo esc_html( WERP_Plugin::money( $invoice->total ) ); ?></span></div>
	</div>
</div>
