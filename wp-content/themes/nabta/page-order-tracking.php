<?php
/**
 * Order tracking page: WooCommerce's [woocommerce_order_tracking] form and result inside the content frame.
 * Adds the order state to the result sentence (so the status chip is coloured by state) and a way back to
 * the form after a lookup, since WooCommerce replaces the form with the result.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'woocommerce_order_tracking_status',
	static function ( $text, $order ) {
		$status = $order instanceof WC_Order ? $order->get_status() : '';
		return '<span class="nabta-tracking__status" data-status="' . esc_attr( $status ) . '">' . $text . '</span>';
	},
	10,
	2
);

add_action(
	'woocommerce_view_order',
	static function (): void {
		echo '<p class="nabta-tracking__again"><a class="button button--ghost" href="' . esc_url( get_permalink() ) . '">' . nabta_icon( 'refresh', array( 'size' => 18 ) ) . esc_html__( 'Track another order', 'nabta' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above.
	},
	20
);

get_header();
?>
<div class="container site-content site-content--page site-content--tracking">
	<?php
	while ( have_posts() ) :
		the_post();
		nabta_breadcrumb();
		?>
		<article <?php post_class( 'page-article page-article--tracking' ); ?>>
			<header class="page-head"><h1 class="page-title"><?php the_title(); ?></h1></header>
			<div class="prose nabta-tracking"><?php the_content(); ?></div>
		</article>
		<?php
	endwhile;
	?>
</div>
<?php
get_footer();
