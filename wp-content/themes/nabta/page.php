<?php
/**
 * Content pages (about, policies, FAQ, contact, tracking). WooCommerce shortcode pages use their own layers.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
get_header();

$is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
$is_shortcode_page = $is_wc_page || ( isset( $GLOBALS['post'] ) && has_shortcode( (string) $GLOBALS['post']->post_content, 'ti_wishlistsview' ) );
?>
<div class="container site-content<?php echo $is_shortcode_page ? ' site-content--wc' : ' site-content--page'; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( ! $is_wc_page ) {
			nabta_breadcrumb();
		}
		if ( ! $is_shortcode_page ) :
			?>
			<article <?php post_class( 'page-article' ); ?>>
				<header class="page-head"><h1 class="page-title"><?php the_title(); ?></h1></header>
				<div class="prose"><?php the_content(); ?></div>
			</article>
			<?php
		else :
			?>
			<article <?php post_class( 'wc-page' ); ?>>
				<?php if ( ! $is_wc_page ) : ?><header class="page-head"><h1 class="page-title"><?php the_title(); ?></h1></header><?php endif; ?>
				<?php the_content(); ?>
			</article>
			<?php
		endif;
	endwhile;
	?>
</div>
<?php
get_footer();
