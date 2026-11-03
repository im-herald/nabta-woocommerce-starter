<?php
/**
 * My Account page
 *
 * Nabta: wraps navigation + content in a two-column grid and adds the endpoint title. No hook fires after the
 * content div, which is why this template is overridden; both core actions are kept in place.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

$nabta_endpoint = WC()->query ? (string) WC()->query->get_current_endpoint() : '';
?>
<div class="account account--<?php echo esc_attr( '' !== $nabta_endpoint ? $nabta_endpoint : 'dashboard' ); ?>">
	<?php
	/**
	 * My Account navigation.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_navigation' );
	?>

	<div class="woocommerce-MyAccount-content account__content">
		<h1 class="account__title"><?php echo esc_html( nabta_account_page_title() ); ?></h1>
		<?php
			/**
			 * My Account content.
			 *
			 * @since 2.6.0
			 */
			do_action( 'woocommerce_account_content' );
		?>
	</div>
</div>
