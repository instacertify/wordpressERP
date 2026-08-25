<?php
/**
 * Invoice view (read-only printable).
 *
 * @package WordPress_ERP
 * @var object|null $invoice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $invoice ) {
	echo '<div class="wrap"><p>' . esc_html__( 'Invoice not found.', 'wordpress-erp' ) . '</p></div>';
	return;
}
?>
<div class="wrap werp-wrap">
	<div class="werp-view-toolbar">
		<h1><?php echo esc_html( $invoice->invoice_number ); ?></h1>
		<div>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=edit&id=' . (int) $invoice->id ) ); ?>"><?php esc_html_e( 'Edit', 'wordpress-erp' ); ?></a>
			<button type="button" class="button" onclick="window.print()"><?php esc_html_e( 'Print', 'wordpress-erp' ); ?></button>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices' ) ); ?>"><?php esc_html_e( 'Back', 'wordpress-erp' ); ?></a>
		</div>
	</div>

	<div class="werp-invoice-sheet">
		<header class="werp-invoice-sheet__head">
			<div>
				<strong class="werp-brand">WordPress ERP</strong>
				<p><?php echo WERP_Plugin::status_badge( $invoice->status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			</div>
			<div class="werp-invoice-sheet__meta">
				<div><span><?php esc_html_e( 'Invoice', 'wordpress-erp' ); ?></span> <?php echo esc_html( $invoice->invoice_number ); ?></div>
				<div><span><?php esc_html_e( 'Issued', 'wordpress-erp' ); ?></span> <?php echo esc_html( $invoice->issue_date ); ?></div>
				<div><span><?php esc_html_e( 'Due', 'wordpress-erp' ); ?></span> <?php echo esc_html( $invoice->due_date ); ?></div>
			</div>
		</header>

		<section class="werp-invoice-sheet__party">
			<h3><?php esc_html_e( 'Bill to', 'wordpress-erp' ); ?></h3>
			<?php if ( $invoice->customer ) : ?>
				<p>
					<strong><?php echo esc_html( $invoice->customer->name ); ?></strong><br>
					<?php if ( $invoice->customer->company ) : ?>
						<?php echo esc_html( $invoice->customer->company ); ?><br>
					<?php endif; ?>
					<?php echo esc_html( $invoice->customer->email ); ?><br>
					<?php echo esc_html( $invoice->customer->phone ); ?><br>
					<?php echo nl2br( esc_html( $invoice->customer->address ) ); ?>
				</p>
			<?php else : ?>
				<p><?php esc_html_e( 'Customer unavailable', 'wordpress-erp' ); ?></p>
			<?php endif; ?>
		</section>

		<table class="werp-table werp-invoice-sheet__items">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Description', 'wordpress-erp' ); ?></th>
					<th><?php esc_html_e( 'Qty', 'wordpress-erp' ); ?></th>
					<th><?php esc_html_e( 'Unit price', 'wordpress-erp' ); ?></th>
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

		<div class="werp-totals">
			<div><span><?php esc_html_e( 'Subtotal', 'wordpress-erp' ); ?></span> <strong><?php echo esc_html( WERP_Plugin::money( $invoice->subtotal ) ); ?></strong></div>
			<div><span><?php esc_html_e( 'Tax', 'wordpress-erp' ); ?> (<?php echo esc_html( $invoice->tax_rate ); ?>%)</span> <strong><?php echo esc_html( WERP_Plugin::money( $invoice->tax_amount ) ); ?></strong></div>
			<div class="werp-totals__grand"><span><?php esc_html_e( 'Total', 'wordpress-erp' ); ?></span> <strong><?php echo esc_html( WERP_Plugin::money( $invoice->total ) ); ?></strong></div>
		</div>

		<?php if ( $invoice->notes ) : ?>
			<section class="werp-invoice-sheet__notes">
				<h3><?php esc_html_e( 'Notes', 'wordpress-erp' ); ?></h3>
				<p><?php echo nl2br( esc_html( $invoice->notes ) ); ?></p>
			</section>
		<?php endif; ?>
	</div>
</div>
