<?php
/**
 * My Addresses
 *
 * Nabta: one card per address type (billing / shipping) with an icon, the formatted address or an honest empty line,
 * and an edit / add button. Filters and the after-address action are kept.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-address.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'Billing address', 'nabta' ),
			'shipping' => __( 'Shipping address', 'nabta' ),
		),
		$customer_id
	);
} else {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'Billing address', 'nabta' ),
		),
		$customer_id
	);
}

$oldcol = 1;
$col    = 1;
?>

<p class="account__lead">
	<?php echo apply_filters( 'woocommerce_my_account_my_address_description', esc_html__( 'The following addresses are used by default at checkout.', 'nabta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</p>

<div class="u-columns woocommerce-Addresses col2-set addresses address-grid">

<?php foreach ( $get_addresses as $name => $address_title ) : ?>
	<?php
		$address = wc_get_account_formatted_address( $name );
		$col     = $col * -1;
		$oldcol  = $oldcol * -1;
	?>

	<div class="u-column<?php echo $col < 0 ? 1 : 2; ?> col-<?php echo $oldcol < 0 ? 1 : 2; ?> woocommerce-Address address-card">
		<header class="woocommerce-Address-title title address-card__head">
			<span class="address-card__icon" aria-hidden="true"><?php echo nabta_icon( 'shipping' === $name ? 'truck' : 'pin', array( 'size' => 20 ) ); ?></span>
			<h2 class="address-card__title"><?php echo esc_html( $address_title ); ?></h2>
		</header>
		<address class="address-card__body<?php echo $address ? '' : ' address-card__body--empty'; ?>">
			<?php
				echo $address ? wp_kses_post( $address ) : esc_html__( 'No address saved yet.', 'nabta' );

				/**
				 * Used to output content after core address fields.
				 *
				 * @param string $name Address type.
				 * @since 8.7.0
				 */
				do_action( 'woocommerce_my_account_after_my_address', $name );
			?>
		</address>
		<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="edit button button--ghost button--sm address-card__edit">
			<?php echo nabta_icon( $address ? 'settings' : 'plus', array( 'size' => 16 ) ); ?>
			<?php
				printf(
					/* translators: %s: Address title */
					$address ? esc_html__( 'Edit %s', 'nabta' ) : esc_html__( 'Add %s', 'nabta' ),
					esc_html( $address_title )
				);
			?>
		</a>
	</div>

<?php endforeach; ?>

</div>
