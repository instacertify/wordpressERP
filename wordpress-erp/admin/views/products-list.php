<?php
/**
 * Products list.
 *
 * @package WordPress_ERP
 * @var array  $products
 * @var string $search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap werp-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Products', 'wordpress-erp' ); ?></h1>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-products&action=new' ) ); ?>" class="page-title-action"><?php esc_html_e( 'Add New', 'wordpress-erp' ); ?></a>
	<hr class="wp-header-end">

	<?php if ( ! empty( $_GET['deleted'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Product deleted.', 'wordpress-erp' ); ?></p></div>
	<?php endif; ?>

	<form method="get" class="werp-search">
		<input type="hidden" name="page" value="werp-products">
		<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'wordpress-erp' ); ?>">
		<button class="button"><?php esc_html_e( 'Search', 'wordpress-erp' ); ?></button>
	</form>

	<table class="wp-list-table widefat fixed striped werp-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'SKU', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Name', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Category', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Price', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Stock', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Status', 'wordpress-erp' ); ?></th>
				<th><?php esc_html_e( 'Actions', 'wordpress-erp' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $products ) ) : ?>
				<tr><td colspan="7"><?php esc_html_e( 'No products found.', 'wordpress-erp' ); ?></td></tr>
			<?php else : ?>
				<?php foreach ( $products as $p ) : ?>
					<tr>
						<td><code><?php echo esc_html( $p->sku ); ?></code></td>
						<td>
							<strong>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-products&action=edit&id=' . (int) $p->id ) ); ?>">
									<?php echo esc_html( $p->name ); ?>
								</a>
							</strong>
						</td>
						<td><?php echo esc_html( $p->category ); ?></td>
						<td><?php echo esc_html( WERP_Plugin::money( $p->price ) ); ?></td>
						<td class="<?php echo (int) $p->stock <= 5 ? 'werp-low-stock' : ''; ?>">
							<?php echo esc_html( (string) $p->stock ); ?> <?php echo esc_html( $p->unit ); ?>
						</td>
						<td><?php echo WERP_Plugin::status_badge( $p->status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
						<td class="werp-actions">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=werp-products&action=edit&id=' . (int) $p->id ) ); ?>"><?php esc_html_e( 'Edit', 'wordpress-erp' ); ?></a>
							|
							<a class="werp-danger" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=werp_delete_product&id=' . (int) $p->id ), 'werp_delete_product' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this product?', 'wordpress-erp' ) ); ?>');"><?php esc_html_e( 'Delete', 'wordpress-erp' ); ?></a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>
