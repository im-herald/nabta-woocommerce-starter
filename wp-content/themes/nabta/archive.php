<?php
/**
 * Post archives (category, tag, author, date): blog fallback. Product archives render through WooCommerce.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

// "Category:" style prefixes belong in the breadcrumb, not the title.
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

get_header();

$nabta_desc = get_the_archive_description();
?>
<div class="container site-content">
	<?php nabta_breadcrumb(); ?>
	<header class="page-head">
		<h1 class="page-title"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( $nabta_desc ) : ?><div class="page-sub"><?php echo wp_kses_post( $nabta_desc ); ?></div><?php endif; ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				$nabta_cats = get_the_category();
				?>
				<article <?php post_class( 'post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a>
					<?php endif; ?>
					<?php if ( $nabta_cats && ! is_category( $nabta_cats[0]->term_id ) ) : ?>
						<a class="post-card__cat" href="<?php echo esc_url( get_category_link( $nabta_cats[0] ) ); ?>"><?php echo esc_html( $nabta_cats[0]->name ); ?></a>
					<?php endif; ?>
					<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="post-card__meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
					<div class="post-card__excerpt"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'prev_text'          => nabta_icon( 'chevron-start', array( 'size' => 18 ) ) . '<span class="screen-reader-text">' . esc_html__( 'Previous page', 'nabta' ) . '</span>',
				'next_text'          => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'nabta' ) . '</span>' . nabta_icon( 'chevron-end', array( 'size' => 18 ) ),
				'screen_reader_text' => __( 'Posts navigation', 'nabta' ),
			)
		);
		?>
	<?php else : ?>
		<div class="empty-state">
			<?php echo nabta_icon( 'file', array( 'size' => 40 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<h2><?php esc_html_e( 'No posts yet', 'nabta' ); ?></h2>
			<p><?php esc_html_e( 'Nothing has been published here yet. Browse the store in the meantime.', 'nabta' ); ?></p>
			<a class="button button--primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Browse the store', 'nabta' ); ?></a>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
