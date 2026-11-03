<?php
/**
 * Lost password reset form.
 *
 * Nabta: rendered inside the auth card; the two password fields stack (strength meter + toggle keep working via
 * form.lost_reset_password / #password_1 / .woocommerce-Input).
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-reset-password.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_reset_password_form' );

nabta_auth_shell_open( array( 'variant' => 'reset' ) );

woocommerce_output_all_notices();
?>

<section class="auth__panel-form">
	<h1 class="auth__title"><?php esc_html_e( 'Choose a new password', 'nabta' ); ?></h1>
	<p class="auth__intro"><?php echo apply_filters( 'woocommerce_reset_password_message', esc_html__( 'Enter your new password twice, then save it to log in.', 'nabta' ) ); ?></p><?php // @codingStandardsIgnoreLine ?>

	<form method="post" class="woocommerce-ResetPassword lost_reset_password" data-auth-form>

		<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-wide">
			<label for="password_1"><?php esc_html_e( 'New password', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
			<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password_1" id="password_1" autocomplete="new-password" required aria-required="true" />
		</p>
		<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-wide">
			<label for="password_2"><?php esc_html_e( 'Confirm new password', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
			<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password_2" id="password_2" autocomplete="new-password" required aria-required="true" />
		</p>

		<input type="hidden" name="reset_key" value="<?php echo esc_attr( $args['key'] ); ?>" />
		<input type="hidden" name="reset_login" value="<?php echo esc_attr( $args['login'] ); ?>" />

		<div class="clear"></div>

		<?php do_action( 'woocommerce_resetpassword_form' ); ?>

		<p class="woocommerce-form-row form-row auth__submit">
			<input type="hidden" name="wc_reset_password" value="true" />
			<button type="submit" class="woocommerce-Button button button--primary button--block button--lg" value="<?php esc_attr_e( 'Save password', 'nabta' ); ?>"><?php esc_html_e( 'Save password', 'nabta' ); ?></button>
		</p>

		<?php wp_nonce_field( 'reset_password', 'woocommerce-reset-password-nonce' ); ?>

	</form>
</section>

<?php
nabta_auth_shell_close();

do_action( 'woocommerce_after_reset_password_form' );
