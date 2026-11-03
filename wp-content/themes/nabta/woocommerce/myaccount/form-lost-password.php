<?php
/**
 * Lost password form
 *
 * Nabta: rendered inside the auth card (brand panel + form column); field names, nonce and hooks unchanged.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-lost-password.php.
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

do_action( 'woocommerce_before_lost_password_form' );

nabta_auth_shell_open( array( 'variant' => 'lost' ) );

woocommerce_output_all_notices();
?>

<section class="auth__panel-form">
	<h1 class="auth__title"><?php esc_html_e( 'Reset your password', 'nabta' ); ?></h1>
	<p class="auth__intro"><?php echo apply_filters( 'woocommerce_lost_password_message', esc_html__( 'Enter the e-mail address or username of your account and we will send you a link to choose a new password.', 'nabta' ) ); ?></p><?php // @codingStandardsIgnoreLine ?>

	<form method="post" class="woocommerce-ResetPassword lost_reset_password" data-auth-form>

		<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-wide">
			<label for="user_login"><?php esc_html_e( 'Email or username', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
			<input class="woocommerce-Input woocommerce-Input--text input-text" type="text" name="user_login" id="user_login" autocomplete="username" required aria-required="true" />
		</p>

		<div class="clear"></div>

		<?php do_action( 'woocommerce_lostpassword_form' ); ?>

		<p class="woocommerce-form-row form-row auth__submit">
			<input type="hidden" name="wc_reset_password" value="true" />
			<button type="submit" class="woocommerce-Button button button--primary button--block button--lg" value="<?php esc_attr_e( 'Send reset link', 'nabta' ); ?>"><?php esc_html_e( 'Send reset link', 'nabta' ); ?></button>
		</p>

		<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>

	</form>

	<p class="auth__switch"><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo nabta_icon( 'arrow-start', array( 'size' => 16 ) ); ?><?php esc_html_e( 'Back to login', 'nabta' ); ?></a></p>
</section>

<?php
nabta_auth_shell_close();

do_action( 'woocommerce_after_lost_password_form' );
