<?php
/**
 * Product edit form.
 *
 * @package WordPress_ERP
 * @var object|null $product
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_new = empty( $product );
$title  = $is_new ? __( 'Add Product', 'wordpress-erp' ) : __( 'Edit Product', 'wordpress-erp' );
$p      = $product ? $product : (object) array(
	'id'          => 0,
	'sku'         => '',
	'name'        => '',
	'description' => '',
	'price'       => '0.00',
	'cost'        => '0.00',
	'stock'       => 0,
	'unit'        => 'pcs',
	'category'    => '',
	'status'      => 'active',
);
?>
<div class="wrap werp-wrap">
	<h1><?php echo esc_html( $title ); ?></h1>

	<?php if ( ! empty( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Product saved.', 'wordpress-erp' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="werp-form">
		<?php wp_nonce_field( 'werp_save_product' ); ?>
		<input type="hidden" name="action" value="werp_save_product">
		<input type="hidden" name="id" value="<?php echo esc_attr( (string) $p->id ); ?>">

		<div class="werp-form-grid">
			<p>
				<label for="werp_sku"><?php esc_html_e( 'SKU', 'wordpress-erp' ); ?></label>
				<input type="text" name="sku" id="werp_sku" class="regular-text" value="<?php echo esc_attr( $p->sku ); ?>">
			</p>
			<p>
				<label for="werp_pname"><?php esc_html_e( 'Name', 'wordpress-erp' ); ?> <span class="required">*</span></label>
				<input type="text" name="name" id="werp_pname" class="regular-text" required value="<?php echo esc_attr( $p->name ); ?>">
			</p>
			<p>
				<label for="werp_category"><?php esc_html_e( 'Category', 'wordpress-erp' ); ?></label>
				<input type="text" name="category" id="werp_category" class="regular-text" value="<?php echo esc_attr( $p->category ); ?>">
			</p>
			<p>
				<label for="werp_unit"><?php esc_html_e( 'Unit', 'wordpress-erp' ); ?></label>
				<input type="text" name="unit" id="werp_unit" class="regular-text" value="<?php echo esc_attr( $p->unit ); ?>">
			</p>
			<p>
				<label for="werp_price"><?php esc_html_e( 'Sell price', 'wordpress-erp' ); ?></label>
				<input type="number" step="0.01" min="0" name="price" id="werp_price" class="regular-text" value="<?php echo esc_attr( $p->price ); ?>">
			</p>
			<p>
				<label for="werp_cost"><?php esc_html_e( 'Cost', 'wordpress-erp' ); ?></label>
				<input type="number" step="0.01" min="0" name="cost" id="werp_cost" class="regular-text" value="<?php echo esc_attr( $p->cost ); ?>">
			</p>
			<p>
				<label for="werp_stock"><?php esc_html_e( 'Stock', 'wordpress-erp' ); ?></label>
				<input type="number" step="1" name="stock" id="werp_stock" class="regular-text" value="<?php echo esc_attr( (string) $p->stock ); ?>">
			</p>
			<p>
				<label for="werp_pstatus"><?php esc_html_e( 'Status', 'wordpress-erp' ); ?></label>
				<select name="status" id="werp_pstatus">
					<option value="active" <?php selected( $p->status, 'active' ); ?>><?php esc_html_e( 'Active', 'wordpress-erp' ); ?></option>
					<option value="inactive" <?php selected( $p->status, 'inactive' ); ?>><?php esc_html_e( 'Inactive', 'wordpress-erp' ); ?></option>
				</select>
			</p>
			<p class="werp-span-2">
				<label for="werp_pdesc"><?php esc_html_e( 'Description', 'wordpress-erp' ); ?></label>
				<textarea name="description" id="werp_pdesc" rows="4" class="large-text"><?php echo esc_textarea( $p->description ); ?></textarea>
			</p>
		</div>

		<p class="submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Product', 'wordpress-erp' ); ?></button>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=werp-products' ) ); ?>"><?php esc_html_e( 'Back to list', 'wordpress-erp' ); ?></a>
		</p>
	</form>
</div>
