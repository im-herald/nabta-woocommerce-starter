<?php
/**
 * Generic archive / blog fallback.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container site-content">
	<?php nabta_breadcrumb(); ?>
	<header class="page-head">
		<h1 class="page-title">
			<?php
			if ( is_search() ) {
				/* translators: %s: search query */
				echo esc_html( sprintf( __( 'Search results for: %s', 'nabta' ), get_search_query() ) );
			} elseif ( is_archive() ) {
				echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
			} else {
				echo esc_html( get_bloginfo( 'name' ) );
			}
			?>
		</h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<?php if ( is_search() && 'product' === get_query_var( 'post_type' ) && function_exists( 'woocommerce_product_loop_start' ) ) : ?>
			<div class="woocommerce nabta-loop">
				<?php
				woocommerce_product_loop_start();
				while ( have_posts() ) :
					the_post();
					wc_get_template_part( 'content', 'product' );
				endwhile;
				woocommerce_product_loop_end();
				?>
			</div>
		<?php else : ?>
		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post-card' ); ?>>
					<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="post-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
					<div class="post-card__excerpt"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php endif; ?>
		<?php the_posts_pagination( array( 'prev_text' => nabta_icon( 'chevron-start' ), 'next_text' => nabta_icon( 'chevron-end' ) ) ); ?>
	<?php else : ?>
		<div class="empty-state">
			<?php echo nabta_icon( 'search', array( 'size' => 40 ) ); ?>
			<h2><?php esc_html_e( 'Nothing found', 'nabta' ); ?></h2>
			<p><?php esc_html_e( 'Try another word, or browse the categories.', 'nabta' ); ?></p>
			<a class="button button--primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Browse the store', 'nabta' ); ?></a>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
