<?php
/**
 * Auth card, opening half: brand panel (inline-start) + form column (inline-end).
 * Closed by auth-shell-end.php. $args['variant']: login | lost | reset | sent.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

$variant = isset( $args['variant'] ) ? sanitize_key( (string) $args['variant'] ) : 'login';
$name    = (string) nabta_theme_brand( 'name', get_bloginfo( 'name' ) );
$tagline = trim( (string) nabta_theme_brand( 'tagline', '' ) );

// Three things an account really does here: nothing promotional, nothing the store does not offer.
$steps = array(
	array( 'user', __( 'Create your account', 'nabta' ), __( 'An e-mail address and a password are all you need.', 'nabta' ) ),
	array( 'pin', __( 'Save your addresses', 'nabta' ), __( 'Your billing and shipping addresses are filled in automatically at checkout.', 'nabta' ) ),
	array( 'package', __( 'Follow your orders', 'nabta' ), __( 'See the status of every order from your account.', 'nabta' ) ),
);
?>
<div class="auth auth--<?php echo esc_attr( $variant ); ?>">
	<aside class="auth__panel" aria-labelledby="auth-panel-title">
		<span class="auth__shape" aria-hidden="true"></span>
		<div class="auth__brand"><?php echo nabta_logo_html( 'site-logo auth__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<div class="auth__panel-body">
			<h2 class="auth__panel-title" id="auth-panel-title"><?php echo esc_html( sprintf( /* translators: %s: store name */ __( 'Your account at %s', 'nabta' ), $name ) ); ?></h2>
			<?php if ( '' !== $tagline ) : ?><p class="auth__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
			<ol class="auth__steps">
				<?php foreach ( $steps as $i => $step ) : ?>
					<li class="auth__step">
						<span class="auth__step-num" aria-hidden="true"><?php echo (int) ( $i + 1 ); ?></span>
						<?php echo nabta_icon( $step[0], array( 'size' => 22, 'class' => 'auth__step-icon' ) ); ?>
						<span class="auth__step-title"><?php echo esc_html( $step[1] ); ?></span>
						<span class="auth__step-text"><?php echo esc_html( $step[2] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</aside>
	<div class="auth__form">
		<div class="auth__stack">
