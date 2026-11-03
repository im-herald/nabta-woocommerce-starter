<?php
/**
 * Login Form
 *
 * Nabta: logged-out My Account as one split card (brand panel + form column) with "Log in" / "Create an account"
 * tabs that show one WooCommerce form at a time. Both forms keep their field names, nonces, hooks and the
 * WooCommerce password toggle / strength-meter contracts (.woocommerce-Input, form.register, #reg_password).
 * No social buttons, no pre-filled values.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$registration = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$show_reg     = $registration && nabta_auth_register_active();
$account_url  = wc_get_page_permalink( 'myaccount' );

do_action( 'woocommerce_before_customer_login_form' );

// Notices (wrong password, registration errors, "account created") print inside the panel that is visible, next to the
// form they belong to: the register panel after a failed registration (nabta_auth_register_active), the login panel otherwise.
$nabta_notices = wc_print_notices( true );

nabta_auth_shell_open( array( 'variant' => 'login' ) );

if ( $registration ) :
	?>
	<div class="auth__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Account forms', 'nabta' ); ?>" data-auth-tabs>
		<a class="auth__tab" role="tab" id="auth-tab-login" href="<?php echo esc_url( $account_url ); ?>" data-auth-tab="login" aria-controls="auth-login" aria-selected="<?php echo $show_reg ? 'false' : 'true'; ?>" tabindex="<?php echo $show_reg ? '-1' : '0'; ?>"><?php esc_html_e( 'Log in', 'nabta' ); ?></a>
		<a class="auth__tab" role="tab" id="auth-tab-register" href="<?php echo esc_url( add_query_arg( 'action', 'register', $account_url ) ); ?>" data-auth-tab="register" aria-controls="auth-register" aria-selected="<?php echo $show_reg ? 'true' : 'false'; ?>" tabindex="<?php echo $show_reg ? '0' : '-1'; ?>"><?php esc_html_e( 'Create an account', 'nabta' ); ?></a>
	</div>
<?php endif; ?>

<section class="auth__panel-form" id="auth-login" data-auth-panel="login" <?php echo $registration ? 'role="tabpanel" aria-labelledby="auth-tab-login"' : ''; ?> <?php echo $show_reg ? 'hidden' : ''; ?>>
	<h1 class="auth__title"><?php esc_html_e( 'Welcome back', 'nabta' ); ?></h1>
	<p class="auth__intro"><?php esc_html_e( 'Log in to follow your orders and manage your addresses.', 'nabta' ); ?></p>

	<div class="woocommerce-notices-wrapper auth__notices" data-auth-notices><?php echo $show_reg ? '' : $nabta_notices; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_print_notices() output is already run through wc_kses_notice(). ?></div>

	<form class="woocommerce-form woocommerce-form-login login" method="post" novalidate data-auth-form>

		<?php do_action( 'woocommerce_login_form_start' ); ?>

		<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
			<label for="username"><?php esc_html_e( 'Email or username', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
			<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
		</p>
		<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
			<label for="password"><?php esc_html_e( 'Password', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
			<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
		</p>

		<?php do_action( 'woocommerce_login_form' ); ?>

		<div class="auth__row">
			<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
				<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'Remember me', 'nabta' ); ?></span>
			</label>
			<a class="auth__link woocommerce-LostPassword lost_password" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot your password?', 'nabta' ); ?></a>
		</div>

		<p class="form-row auth__submit">
			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
			<button type="submit" class="woocommerce-button button button--primary button--block button--lg woocommerce-form-login__submit" name="login" value="<?php esc_attr_e( 'Log in', 'nabta' ); ?>"><?php esc_html_e( 'Log in', 'nabta' ); ?></button>
		</p>

		<?php do_action( 'woocommerce_login_form_end' ); ?>

	</form>

	<?php if ( $registration ) : ?>
		<p class="auth__switch"><?php esc_html_e( 'No account yet?', 'nabta' ); ?> <a href="<?php echo esc_url( add_query_arg( 'action', 'register', $account_url ) ); ?>" data-auth-switch="register"><?php esc_html_e( 'Create an account', 'nabta' ); ?></a></p>
	<?php endif; ?>
</section>

<?php if ( $registration ) : ?>

<section class="auth__panel-form" id="auth-register" data-auth-panel="register" role="tabpanel" aria-labelledby="auth-tab-register" <?php echo $show_reg ? '' : 'hidden'; ?>>
	<h1 class="auth__title"><?php esc_html_e( 'Create an account', 'nabta' ); ?></h1>
	<p class="auth__intro"><?php esc_html_e( 'One account for your orders, addresses and wishlist.', 'nabta' ); ?></p>

	<div class="woocommerce-notices-wrapper auth__notices" data-auth-notices><?php echo $show_reg ? $nabta_notices : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_print_notices() output is already run through wc_kses_notice(). ?></div>

	<?php // novalidate: account.js runs the visible pre-check (inline field errors + notice), then nabta-core validates on the server and the notice above re-renders. ?>
	<form method="post" class="woocommerce-form woocommerce-form-register register" novalidate data-auth-form <?php do_action( 'woocommerce_register_form_tag' ); ?> >

		<?php do_action( 'woocommerce_register_form_start' ); ?>

		<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="reg_username"><?php esc_html_e( 'Username', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
			</p>

		<?php endif; ?>

		<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
			<label for="reg_email"><?php esc_html_e( 'Email address', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
			<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
		</p>

		<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="reg_password"><?php esc_html_e( 'Password', 'nabta' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'nabta' ); ?></span></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
			</p>

		<?php else : ?>

			<p class="auth__note"><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'nabta' ); ?></p>

		<?php endif; ?>

		<?php do_action( 'woocommerce_register_form' ); ?>

		<p class="woocommerce-form-row form-row auth__submit">
			<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
			<button type="submit" class="woocommerce-Button woocommerce-button button button--primary button--block button--lg woocommerce-form-register__submit" name="register" value="<?php esc_attr_e( 'Create account', 'nabta' ); ?>"><?php esc_html_e( 'Create account', 'nabta' ); ?></button>
		</p>

		<?php do_action( 'woocommerce_register_form_end' ); ?>

	</form>

	<p class="auth__switch"><?php esc_html_e( 'Already have an account?', 'nabta' ); ?> <a href="<?php echo esc_url( $account_url ); ?>" data-auth-switch="login"><?php esc_html_e( 'Log in', 'nabta' ); ?></a></p>
</section>

<?php endif; ?>

<?php
nabta_auth_shell_close();

do_action( 'woocommerce_after_customer_login_form' );
