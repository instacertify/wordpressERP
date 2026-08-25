<?php
/**
 * Customers list.
 *
 * @package WordPress_ERP
 * @var array  $customers
 * @var string $search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap werp-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Customers', 'wordpress-erp' ); ?></h1>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-customers&action=new' ) ); ?>" class="page-title-action"><?php esc_html_e( 'Add New', 'wordpress-erp' ); ?></a>
	<hr class="wp-header-end">

	<?php if ( ! empty( $_GET['deleted'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Customer deleted.', 'wordpress-erp' ); ?></p></div>
	<?php endif; ?>

	<form method="get" class="werp-search">
		<input type="hidden" name="page" value="werp-customers">
		<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search customers…', 'wordpress-erp' ); ?>">
		<button class="button"><?php esc_html_e( 'Search', 'wordpress-erp' ); ?></button>
	</form>

	<table class="wp-list-table widefat fixed striped werp-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Name', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Company', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Email', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Phone', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Status', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Actions', 'wordpress-erp' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $customers ) ) : ?>
				<tr><td colspan="6"><?php esc_html_e( 'No customers found.', 'wordpress-erp' ); ?></td></tr>
			<?php else : ?>
				<?php foreach ( $customers as $c ) : ?>
					<tr>
						<td>
							<strong>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-customers&action=edit&id=' . (int) $c->id ) ); ?>">
									<?php echo esc_html( $c->name ); ?>
								</a>
							</strong>
						</td>
						<td><?php echo esc_html( $c->company ); ?></td>
						<td><?php echo esc_html( $c->email ); ?></td>
						<td><?php echo esc_html( $c->phone ); ?></td>
						<td><?php echo WERP_Plugin::status_badge( $c->status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
						<td class="werp-actions">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-customers&action=edit&id=' . (int) $c->id ) ); ?>"><?php esc_html_e( 'Edit', 'wordpress-erp' ); ?></a>
							|
							<a class="werp-danger" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=werp_delete_customer&id=' . (int) $c->id ), 'werp_delete_customer' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this customer?', 'wordpress-erp' ) ); ?>');"><?php esc_html_e( 'Delete', 'wordpress-erp' ); ?></a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>
