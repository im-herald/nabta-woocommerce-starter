<?php
/**
 * Rating summary above the reviews list: average, star row, real count, 5-to-1 histogram from get_rating_counts().
 * Rendered only when the product has at least one approved review.
 *
 * @package Nabta
 *
 * @var array $args {product: WC_Product}
 */

defined( 'ABSPATH' ) || exit;

$product = $args['product'] ?? null;
if ( ! $product instanceof WC_Product ) {
	return;
}
$count  = (int) $product->get_review_count();
$avg    = (float) $product->get_average_rating();
$counts = (array) $product->get_rating_counts();
if ( $count < 1 ) {
	return;
}
?>
<div class="reviews-summary">
	<div class="reviews-summary__avg">
		<span class="screen-reader-text"><?php esc_html_e( 'Average rating', 'nabta' ); ?></span>
		<span class="reviews-summary__num"><?php echo esc_html( number_format_i18n( $avg, 1 ) ); ?></span>
		<span class="reviews-summary__of"><?php esc_html_e( 'out of 5', 'nabta' ); ?></span>
		<?php echo wc_get_rating_html( $avg, $count ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core helper escapes. ?>
		<span class="reviews-summary__count"><?php echo esc_html( sprintf( /* translators: %d: review count */ _n( '%d review', '%d reviews', $count, 'nabta' ), $count ) ); ?></span>
	</div>
	<ol class="reviews-summary__bars" aria-label="<?php esc_attr_e( 'Rating breakdown', 'nabta' ); ?>">
		<?php for ( $stars = 5; $stars >= 1; $stars-- ) : ?>
			<?php
			$n   = (int) ( $counts[ $stars ] ?? 0 );
			$pct = $count > 0 ? (int) round( $n / $count * 100 ) : 0;
			/* translators: %d: number of stars */
			$label = sprintf( _n( '%d star', '%d stars', $stars, 'nabta' ), $stars );
			?>
			<li class="reviews-summary__bar" aria-label="<?php echo esc_attr( $label . ': ' . $n ); ?>">
				<span class="reviews-summary__label" aria-hidden="true"><?php echo (int) $stars; ?><?php echo nabta_icon( 'star', array( 'size' => 12, 'class' => 'rating__star' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="reviews-summary__track" aria-hidden="true"><span class="reviews-summary__fill" style="inline-size: <?php echo (int) $pct; ?>%"></span></span>
				<span class="reviews-summary__n" aria-hidden="true"><?php echo (int) $n; ?></span>
			</li>
		<?php endfor; ?>
	</ol>
</div>
