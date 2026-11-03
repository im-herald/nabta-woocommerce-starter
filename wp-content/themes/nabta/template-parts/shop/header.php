<?php
/**
 * Archive page head: H1 (category / "All products" / "Search results for: …"), product count, description.
 *
 * @package Nabta
 *
 * @var array $args {ctx, filters, facets, chips, total}
 */

defined( 'ABSPATH' ) || exit;

$ctx   = $args['ctx'];
$total = (int) $args['total'];
$term  = $ctx['term'];
$paged = (int) get_query_var( 'paged' );
?>
<header class="page-head shop-head">
	<div class="shop-head__row">
		<h1 class="page-title shop-head__title"><?php echo esc_html( $ctx['title'] ); ?></h1>
		<p class="shop-head__count" role="status"><?php echo esc_html( sprintf( /* translators: %d: number of products */ _n( '%d product', '%d products', $total, 'nabta' ), $total ) ); ?></p>
	</div>
	<?php
	if ( 'category' === $ctx['type'] && $term && $paged <= 1 && nabta_shop_hijacked_category() ) {
		// WooCommerce would describe the brand instead; keep the category's own description.
		if ( '' !== trim( (string) $term->description ) ) {
			echo '<div class="term-description shop-head__desc">' . wc_format_content( wp_kses_post( $term->description ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses above.
		}
	} elseif ( 'search' !== $ctx['type'] ) {
		echo '<div class="shop-head__desc">';
		/**
		 * Hook: woocommerce_archive_description.
		 *
		 * @hooked woocommerce_taxonomy_archive_description - 10
		 * @hooked woocommerce_product_archive_description - 10
		 */
		do_action( 'woocommerce_archive_description' );
		echo '</div>';
	}
	?>
</header>
