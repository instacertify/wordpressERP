<?php
/**
 * Invoice edit form with editable line items.
 *
 * @package WordPress_ERP
 * @var object|null $invoice
 * @var array       $customers
 * @var array       $products
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_new = empty( $invoice );
$title  = $is_new ? __( 'Create Invoice', 'wordpress-erp' ) : __( 'Edit Invoice', 'wordpress-erp' );

$inv = $invoice ? $invoice : (object) array(
	'id'             => 0,
	'invoice_number' => WERP_Invoice::next_number(),
	'customer_id'    => 0,
	'issue_date'     => gmdate( 'Y-m-d' ),
	'due_date'       => gmdate( 'Y-m-d', strtotime( '+14 days' ) ),
	'status'         => 'draft',
	'subtotal'       => 0,
	'tax_rate'       => 0,
	'tax_amount'     => 0,
	'total'          => 0,
	'notes'          => '',
	'items'          => array(),
);

$items = ! empty( $inv->items ) ? $inv->items : array(
	(object) array(
		'product_id'  => '',
		'description' => '',
		'quantity'    => 1,
		'unit_price'  => 0,
		'line_total'  => 0,
	),
);
?>
<div class="wrap werp-wrap">
	<h1><?php echo esc_html( $title ); ?></h1>

	<?php if ( ! empty( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Invoice saved.', 'wordpress-erp' ); ?></p></div>
	<?php endif; ?>
	<?php if ( ! empty( $_GET['error'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-error is-dismissible"><p><?php esc_html_e( 'Could not save invoice. Customer and issue date are required.', 'wordpress-erp' ); ?></p></div>
	<?php endif; ?>

	<?php if ( empty( $customers ) ) : ?>
		<div class="notice notice-warning"><p>
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: %s: add customer URL */
					__( 'Add at least one <a href="%s">customer</a> before creating invoices.', 'wordpress-erp' ),
					esc_url( admin_url( 'admin.php?page=werp-customers&action=new' ) )
				)
			);
			?>
		</p></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="werp-form" id="werp-invoice-form">
		<?php wp_nonce_field( 'werp_save_invoice' ); ?>
		<input type="hidden" name="action" value="werp_save_invoice">
		<input type="hidden" name="id" value="<?php echo esc_attr( (string) $inv->id ); ?>">

		<div class="werp-form-grid">
			<p>
				<label for="werp_inv_num"><?php esc_html_e( 'Invoice number', 'wordpress-erp' ); ?></label>
				<input type="text" name="invoice_number" id="werp_inv_num" class="regular-text" value="<?php echo esc_attr( $inv->invoice_number ); ?>">
			</p>
			<p>
				<label for="werp_customer"><?php esc_html_e( 'Customer', 'wordpress-erp' ); ?> <span class="required">*</span></label>
				<select name="customer_id" id="werp_customer" required>
					<option value=""><?php esc_html_e( 'Select customer…', 'wordpress-erp' ); ?></option>
					<?php foreach ( $customers as $cid => $label ) : ?>
						<option value="<?php echo esc_attr( (string) $cid ); ?>" <?php selected( (int) $inv->customer_id, (int) $cid ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p>
				<label for="werp_issue"><?php esc_html_e( 'Issue date', 'wordpress-erp' ); ?></label>
				<input type="date" name="issue_date" id="werp_issue" value="<?php echo esc_attr( $inv->issue_date ); ?>" required>
			</p>
			<p>
				<label for="werp_due"><?php esc_html_e( 'Due date', 'wordpress-erp' ); ?></label>
				<input type="date" name="due_date" id="werp_due" value="<?php echo esc_attr( $inv->due_date ); ?>">
			</p>
			<p>
				<label for="werp_istatus"><?php esc_html_e( 'Status', 'wordpress-erp' ); ?></label>
				<select name="status" id="werp_istatus">
					<?php foreach ( array( 'draft', 'sent', 'paid', 'overdue', 'cancelled' ) as $st ) : ?>
						<option value="<?php echo esc_attr( $st ); ?>" <?php selected( $inv->status, $st ); ?>><?php echo esc_html( ucfirst( $st ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p>
				<label for="werp_tax"><?php esc_html_e( 'Tax rate (%)', 'wordpress-erp' ); ?></label>
				<input type="number" step="0.01" min="0" name="tax_rate" id="werp_tax" class="werp-tax-rate" value="<?php echo esc_attr( $inv->tax_rate ); ?>">
			</p>
		</div>

		<div class="werp-panel">
			<div class="werp-panel__head">
				<h2><?php esc_html_e( 'Line items', 'wordpress-erp' ); ?></h2>
				<button type="button" class="button" id="werp-add-line"><?php esc_html_e( 'Add line', 'wordpress-erp' ); ?></button>
			</div>
			<table class="widefat werp-lines" id="werp-lines">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Product', 'wordpress-erp' ); ?></th>
						<th><?php esc_html_e( 'Description', 'wordpress-erp' ); ?></th>
						<th><?php esc_html_e( 'Qty', 'wordpress-erp' ); ?></th>
						<th><?php esc_html_e( 'Unit price', 'wordpress-erp' ); ?></th>
						<th><?php esc_html_e( 'Line total', 'wordpress-erp' ); ?></th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $items as $i => $item ) : ?>
						<tr class="werp-line">
							<td>
								<select name="items[<?php echo esc_attr( (string) $i ); ?>][product_id]" class="werp-product-select">
									<option value=""><?php esc_html_e( 'Custom / none', 'wordpress-erp' ); ?></option>
									<?php foreach ( $products as $pid => $meta ) : ?>
										<option value="<?php echo esc_attr( (string) $pid ); ?>" data-price="<?php echo esc_attr( (string) $meta['price'] ); ?>" <?php selected( (int) ( $item->product_id ?? 0 ), (int) $pid ); ?>>
											<?php echo esc_html( $meta['label'] ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</td>
							<td><input type="text" name="items[<?php echo esc_attr( (string) $i ); ?>][description]" value="<?php echo esc_attr( $item->description ); ?>" class="widefat werp-desc"></td>
							<td><input type="number" step="0.01" min="0" name="items[<?php echo esc_attr( (string) $i ); ?>][quantity]" value="<?php echo esc_attr( $item->quantity ); ?>" class="small-text werp-qty"></td>
							<td><input type="number" step="0.01" min="0" name="items[<?php echo esc_attr( (string) $i ); ?>][unit_price]" value="<?php echo esc_attr( $item->unit_price ); ?>" class="small-text werp-price"></td>
							<td class="werp-line-total"><?php echo esc_html( WERP_Plugin::money( $item->line_total ?? ( (float) $item->quantity * (float) $item->unit_price ) ) ); ?></td>
							<td><button type="button" class="button-link-delete werp-remove-line"><?php esc_html_e( 'Remove', 'wordpress-erp' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<div class="werp-totals">
				<div><span><?php esc_html_e( 'Subtotal', 'wordpress-erp' ); ?></span> <strong id="werp-subtotal"><?php echo esc_html( WERP_Plugin::money( $inv->subtotal ) ); ?></strong></div>
				<div><span><?php esc_html_e( 'Tax', 'wordpress-erp' ); ?></span> <strong id="werp-tax-amount"><?php echo esc_html( WERP_Plugin::money( $inv->tax_amount ) ); ?></strong></div>
				<div class="werp-totals__grand"><span><?php esc_html_e( 'Total', 'wordpress-erp' ); ?></span> <strong id="werp-grand-total"><?php echo esc_html( WERP_Plugin::money( $inv->total ) ); ?></strong></div>
			</div>
		</div>

		<p>
			<label for="werp_inotes"><?php esc_html_e( 'Notes', 'wordpress-erp' ); ?></label>
			<textarea name="notes" id="werp_inotes" rows="3" class="large-text"><?php echo esc_textarea( $inv->notes ); ?></textarea>
		</p>

		<p class="submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Invoice', 'wordpress-erp' ); ?></button>
			<?php if ( ! $is_new ) : ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=view&id=' . (int) $inv->id ) ); ?>"><?php esc_html_e( 'View', 'wordpress-erp' ); ?></a>
			<?php endif; ?>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices' ) ); ?>"><?php esc_html_e( 'Back to list', 'wordpress-erp' ); ?></a>
		</p>
	</form>
</div>
