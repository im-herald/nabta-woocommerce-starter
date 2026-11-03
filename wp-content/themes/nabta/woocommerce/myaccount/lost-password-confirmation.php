<?php
/**
 * Lost password confirmation text.
 *
 * Nabta: shown inside the auth card with a check icon and a way back to the login form.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/lost-password-confirmation.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.9.0
 */

defined( 'ABSPATH' ) || exit;

nabta_auth_shell_open( array( 'variant' => 'sent' ) );
?>

<section class="auth__panel-form auth__sent">
	<span class="auth__sent-icon" aria-hidden="true"><?php echo nabta_icon( 'mail', array( 'size' => 28 ) ); ?></span>
	<h1 class="auth__title"><?php esc_html_e( 'Check your inbox', 'nabta' ); ?></h1>
	<?php wc_print_notice( esc_html__( 'Password reset email has been sent.', 'nabta' ) ); ?>

	<?php do_action( 'woocommerce_before_lost_password_confirmation_message' ); ?>

	<p class="auth__intro"><?php echo esc_html( apply_filters( 'woocommerce_lost_password_confirmation_message', esc_html__( 'A password reset email has been sent to the email address on file for your account, but may take several minutes to show up in your inbox. Please wait at least 10 minutes before attempting another reset.', 'nabta' ) ) ); ?></p>

	<?php do_action( 'woocommerce_after_lost_password_confirmation_message' ); ?>

	<p class="auth__switch"><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo nabta_icon( 'arrow-start', array( 'size' => 16 ) ); ?><?php esc_html_e( 'Back to login', 'nabta' ); ?></a></p>
</section>

<?php
nabta_auth_shell_close();
