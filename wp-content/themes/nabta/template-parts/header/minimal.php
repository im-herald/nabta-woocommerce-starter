<?php
/**
 * Minimal header for logged-out account pages (login, registration, lost password).
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header site-header--minimal">
	<div class="container site-header__row site-header__row--minimal">
		<?php echo nabta_logo_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<a class="site-header__back" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php echo nabta_icon( 'arrow-start', array( 'size' => 18 ) ); ?><?php esc_html_e( 'Back to the store', 'nabta' ); ?></a>
	</div>
</header>
