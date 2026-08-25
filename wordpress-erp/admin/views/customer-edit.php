<?php
/**
 * Customer edit form.
 *
 * @package WordPress_ERP
 * @var object|null $customer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_new = empty( $customer );
$title  = $is_new ? __( 'Add Customer', 'wordpress-erp' ) : __( 'Edit Customer', 'wordpress-erp' );
$c      = $customer ? $customer : (object) array(
	'id'          => 0,
	'name'        => '',
	'email'       => '',
	'phone'       => '',
	'company'     => '',
	'address'     => '',
	'city'        => '',
	'state'       => '',
	'postal_code' => '',
	'country'     => '',
	'notes'       => '',
	'status'      => 'active',
);
?>
<div class="wrap werp-wrap">
	<h1><?php echo esc_html( $title ); ?></h1>

	<?php if ( ! empty( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Customer saved.', 'wordpress-erp' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="werp-form">
		<?php wp_nonce_field( 'werp_save_customer' ); ?>
		<input type="hidden" name="action" value="werp_save_customer">
		<input type="hidden" name="id" value="<?php echo esc_attr( (string) $c->id ); ?>">

		<div class="werp-form-grid">
			<p>
				<label for="werp_name"><?php esc_html_e( 'Name', 'wordpress-erp' ); ?> <span class="required">*</span></label>
				<input type="text" name="name" id="werp_name" class="regular-text" required value="<?php echo esc_attr( $c->name ); ?>">
			</p>
			<p>
				<label for="werp_company"><?php esc_html_e( 'Company', 'wordpress-erp' ); ?></label>
				<input type="text" name="company" id="werp_company" class="regular-text" value="<?php echo esc_attr( $c->company ); ?>">
			</p>
			<p>
				<label for="werp_email"><?php esc_html_e( 'Email', 'wordpress-erp' ); ?></label>
				<input type="email" name="email" id="werp_email" class="regular-text" value="<?php echo esc_attr( $c->email ); ?>">
			</p>
			<p>
				<label for="werp_phone"><?php esc_html_e( 'Phone', 'wordpress-erp' ); ?></label>
				<input type="text" name="phone" id="werp_phone" class="regular-text" value="<?php echo esc_attr( $c->phone ); ?>">
			</p>
			<p class="werp-span-2">
				<label for="werp_address"><?php esc_html_e( 'Address', 'wordpress-erp' ); ?></label>
				<textarea name="address" id="werp_address" rows="2" class="large-text"><?php echo esc_textarea( $c->address ); ?></textarea>
			</p>
			<p>
				<label for="werp_city"><?php esc_html_e( 'City', 'wordpress-erp' ); ?></label>
				<input type="text" name="city" id="werp_city" class="regular-text" value="<?php echo esc_attr( $c->city ); ?>">
			</p>
			<p>
				<label for="werp_state"><?php esc_html_e( 'State', 'wordpress-erp' ); ?></label>
				<input type="text" name="state" id="werp_state" class="regular-text" value="<?php echo esc_attr( $c->state ); ?>">
			</p>
			<p>
				<label for="werp_postal"><?php esc_html_e( 'Postal code', 'wordpress-erp' ); ?></label>
				<input type="text" name="postal_code" id="werp_postal" class="regular-text" value="<?php echo esc_attr( $c->postal_code ); ?>">
			</p>
			<p>
				<label for="werp_country"><?php esc_html_e( 'Country', 'wordpress-erp' ); ?></label>
				<input type="text" name="country" id="werp_country" class="regular-text" value="<?php echo esc_attr( $c->country ); ?>">
			</p>
			<p>
				<label for="werp_status"><?php esc_html_e( 'Status', 'wordpress-erp' ); ?></label>
				<select name="status" id="werp_status">
					<option value="active" <?php selected( $c->status, 'active' ); ?>><?php esc_html_e( 'Active', 'wordpress-erp' ); ?></option>
					<option value="inactive" <?php selected( $c->status, 'inactive' ); ?>><?php esc_html_e( 'Inactive', 'wordpress-erp' ); ?></option>
				</select>
			</p>
			<p class="werp-span-2">
				<label for="werp_notes"><?php esc_html_e( 'Notes', 'wordpress-erp' ); ?></label>
				<textarea name="notes" id="werp_notes" rows="3" class="large-text"><?php echo esc_textarea( $c->notes ); ?></textarea>
			</p>
		</div>

		<p class="submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Customer', 'wordpress-erp' ); ?></button>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=werp-customers' ) ); ?>"><?php esc_html_e( 'Back to list', 'wordpress-erp' ); ?></a>
		</p>
	</form>
</div>
