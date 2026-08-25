<?php
/**
 * Invoices list.
 *
 * @package WordPress_ERP
 * @var array  $invoices
 * @var string $search
 * @var string $status
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap werp-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Invoices', 'wordpress-erp' ); ?></h1>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=new' ) ); ?>" class="page-title-action"><?php esc_html_e( 'Add New', 'wordpress-erp' ); ?></a>
	<hr class="wp-header-end">

	<?php if ( ! empty( $_GET['deleted'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Invoice deleted.', 'wordpress-erp' ); ?></p></div>
	<?php endif; ?>

	<form method="get" class="werp-search werp-search--filters">
		<input type="hidden" name="page" value="werp-invoices">
		<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search invoices…', 'wordpress-erp' ); ?>">
		<select name="status">
			<option value=""><?php esc_html_e( 'All statuses', 'wordpress-erp' ); ?></option>
			<?php foreach ( array( 'draft', 'sent', 'paid', 'overdue', 'cancelled' ) as $st ) : ?>
				<option value="<?php echo esc_attr( $st ); ?>" <?php selected( $status, $st ); ?>><?php echo esc_html( ucfirst( $st ) ); ?></option>
			<?php endforeach; ?>
		</select>
		<button class="button"><?php esc_html_e( 'Filter', 'wordpress-erp' ); ?></button>
	</form>

	<table class="wp-list-table widefat fixed striped werp-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Number', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Customer', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Issue date', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Due date', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Total', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Status', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Actions', 'wordpress-erp' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $invoices ) ) : ?>
				<tr><td colspan="7"><?php esc_html_e( 'No invoices found.', 'wordpress-erp' ); ?></td></tr>
			<?php else : ?>
				<?php foreach ( $invoices as $inv ) : ?>
					<tr>
						<td>
							<strong>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=edit&id=' . (int) $inv->id ) ); ?>">
									<?php echo esc_html( $inv->invoice_number ); ?>
								</a>
							</strong>
						</td>
						<td><?php echo esc_html( $inv->customer_name ); ?></td>
						<td><?php echo esc_html( $inv->issue_date ); ?></td>
						<td><?php echo esc_html( $inv->due_date ); ?></td>
						<td><?php echo esc_html( WERP_Plugin::money( $inv->total ) ); ?></td>
						<td><?php echo WERP_Plugin::status_badge( $inv->status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
						<td class="werp-actions">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=view&id=' . (int) $inv->id ) ); ?>"><?php esc_html_e( 'View', 'wordpress-erp' ); ?></a>
							|
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-invoices&action=edit&id=' . (int) $inv->id ) ); ?>"><?php esc_html_e( 'Edit', 'wordpress-erp' ); ?></a>
							|
							<a class="werp-danger" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=werp_delete_invoice&id=' . (int) $inv->id ), 'werp_delete_invoice' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this invoice?', 'wordpress-erp' ) ); ?>');"><?php esc_html_e( 'Delete', 'wordpress-erp' ); ?></a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>
