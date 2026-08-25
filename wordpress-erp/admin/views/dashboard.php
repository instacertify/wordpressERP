<?php
/**
 * ERP dashboard.
 *
 * @package WordPress_ERP
 * @var array $stats
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap werp-wrap">
	<h1><?php esc_html_e( 'WordPress ERP', 'wordpress-erp' ); ?></h1>
	<p class="werp-lead"><?php esc_html_e( 'Editable ERP for customers, inventory, and invoices.', 'wordpress-erp' ); ?></p>

	<div class="werp-stats">
		<div class="werp-stat">
			<span class="werp-stat__label"><?php esc_html_e( 'Customers', 'wordpress-erp' ); ?></span>
			<span class="werp-stat__value"><?php echo esc_html( (string) $stats['customers'] ); ?></span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-customers&action=new' ) ); ?>"><?php esc_html_e( 'Add customer', 'wordpress-erp' ); ?></a>
		</div>
		<div class="werp-stat">
			<span class="werp-stat__label"><?php esc_html_e( 'Active products', 'wordpress-erp' ); ?></span>
			<span class="werp-stat__value"><?php echo esc_html( (string) $stats['products'] ); ?></span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-products&action=new' ) ); ?>"><?php esc_html_e( 'Add product', 'wordpress-erp' ); ?></a>
		</div>
		<div class="werp-stat">
			<span class="werp-stat__label"><?php esc_html_e( 'Invoices', 'wordpress-erp' ); ?></span>
			<span class="werp-stat__value"><?php echo esc_html( (string) $stats['invoices'] ); ?></span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=new' ) ); ?>"><?php esc_html_e( 'Create invoice', 'wordpress-erp' ); ?></a>
		</div>
		<div class="werp-stat">
			<span class="werp-stat__label"><?php esc_html_e( 'Paid revenue', 'wordpress-erp' ); ?></span>
			<span class="werp-stat__value"><?php echo esc_html( WERP_Plugin::money( $stats['revenue'] ) ); ?></span>
			<span class="werp-stat__meta"><?php echo esc_html( sprintf( /* translators: %d paid count */ __( '%d paid', 'wordpress-erp' ), $stats['paid'] ) ); ?></span>
		</div>
		<div class="werp-stat <?php echo $stats['low_stock'] > 0 ? 'werp-stat--warn' : ''; ?>">
			<span class="werp-stat__label"><?php esc_html_e( 'Low stock', 'wordpress-erp' ); ?></span>
			<span class="werp-stat__value"><?php echo esc_html( (string) $stats['low_stock'] ); ?></span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-products' ) ); ?>"><?php esc_html_e( 'View inventory', 'wordpress-erp' ); ?></a>
		</div>
	</div>

	<div class="werp-panel">
		<div class="werp-panel__head">
			<h2><?php esc_html_e( 'Recent invoices', 'wordpress-erp' ); ?></h2>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices' ) ); ?>"><?php esc_html_e( 'All invoices', 'wordpress-erp' ); ?></a>
		</div>
		<table class="wp-list-table widefat fixed striped werp-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Number', 'wordpress-erp' ); ?></th>
					<th><?php esc_html_e( 'Customer', 'wordpress-erp' ); ?></th>
					<th><?php esc_html_e( 'Date', 'wordpress-erp' ); ?></th>
					<th><?php esc_html_e( 'Total', 'wordpress-erp' ); ?></th>
					<th><?php esc_html_e( 'Status', 'wordpress-erp' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $stats['recent'] ) ) : ?>
					<tr><td colspan="5"><?php esc_html_e( 'No invoices yet. Create your first invoice to get started.', 'wordpress-erp' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $stats['recent'] as $inv ) : ?>
						<tr>
							<td>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=edit&id=' . (int) $inv->id ) ); ?>">
									<?php echo esc_html( $inv->invoice_number ); ?>
								</a>
							</td>
							<td><?php echo esc_html( $inv->customer_name ); ?></td>
							<td><?php echo esc_html( $inv->issue_date ); ?></td>
							<td><?php echo esc_html( WERP_Plugin::money( $inv->total ) ); ?></td>
							<td><?php echo WERP_Plugin::status_badge( $inv->status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<div class="werp-help">
		<h3><?php esc_html_e( 'Front-end shortcodes', 'wordpress-erp' ); ?></h3>
		<ul>
			<li><code>[werp_invoice id="1"]</code> — <?php esc_html_e( 'Display an invoice', 'wordpress-erp' ); ?></li>
			<li><code>[werp_products]</code> — <?php esc_html_e( 'Product catalog (admins)', 'wordpress-erp' ); ?></li>
			<li><code>[werp_customers]</code> — <?php esc_html_e( 'Customer list (admins)', 'wordpress-erp' ); ?></li>
		</ul>
	</div>
</div>
