<?php
/**
 * Single post (blog fallback). Products render through WooCommerce's single-product template.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container site-content site-content--page">
	<?php
	while ( have_posts() ) :
		the_post();
		nabta_breadcrumb();
		$nabta_cats  = get_the_category();
		$nabta_tags  = get_the_tags();
		$nabta_count = (int) get_comments_number();
		?>
		<article <?php post_class( 'post-article' ); ?>>
			<header class="post-head">
				<?php if ( $nabta_cats ) : ?>
					<ul class="post-head__cats" aria-label="<?php esc_attr_e( 'Categories', 'nabta' ); ?>">
						<?php foreach ( $nabta_cats as $nabta_cat ) : ?>
							<li><a class="chip-link" href="<?php echo esc_url( get_category_link( $nabta_cat ) ); ?>"><?php echo esc_html( $nabta_cat->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<h1 class="post-head__title"><?php the_title(); ?></h1>
				<p class="post-head__meta">
					<span><?php echo nabta_icon( 'calendar', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
					<span><?php echo nabta_icon( 'user', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( /* translators: %s: author name */ __( 'By %s', 'nabta' ), get_the_author() ) ); ?></span>
					<?php if ( comments_open() || $nabta_count ) : ?>
						<a href="#comments"><?php echo nabta_icon( 'chat', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( /* translators: %d: number of comments */ _n( '%d comment', '%d comments', $nabta_count, 'nabta' ), $nabta_count ) ); ?></a>
					<?php endif; ?>
				</p>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="post-hero"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></figure>
			<?php endif; ?>
			<div class="prose">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="post-pages" aria-label="' . esc_attr__( 'Post pages', 'nabta' ) . '">' . esc_html__( 'Pages:', 'nabta' ),
						'after'  => '</nav>',
					)
				);
				?>
			</div>
			<?php if ( $nabta_tags ) : ?>
				<footer class="post-tags">
					<span><?php esc_html_e( 'Tags:', 'nabta' ); ?></span>
					<?php foreach ( $nabta_tags as $nabta_tag ) : ?>
						<a class="chip-link" href="<?php echo esc_url( get_tag_link( $nabta_tag ) ); ?>"><?php echo esc_html( $nabta_tag->name ); ?></a>
					<?php endforeach; ?>
				</footer>
			<?php endif; ?>
		</article>
		<?php
		$nabta_prev = get_previous_post();
		$nabta_next = get_next_post();
		if ( $nabta_prev || $nabta_next ) :
			?>
			<nav class="post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'nabta' ); ?>">
				<?php if ( $nabta_prev ) : ?>
					<a class="post-nav__link post-nav__link--prev" href="<?php echo esc_url( get_permalink( $nabta_prev ) ); ?>" rel="prev">
						<span class="post-nav__label"><?php echo nabta_icon( 'arrow-start', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Previous post', 'nabta' ); ?></span>
						<span class="post-nav__title"><?php echo esc_html( get_the_title( $nabta_prev ) ); ?></span>
					</a>
				<?php else : ?>
					<span aria-hidden="true"></span>
				<?php endif; ?>
				<?php if ( $nabta_next ) : ?>
					<a class="post-nav__link post-nav__link--next" href="<?php echo esc_url( get_permalink( $nabta_next ) ); ?>" rel="next">
						<span class="post-nav__label"><?php esc_html_e( 'Next post', 'nabta' ); ?><?php echo nabta_icon( 'arrow-end', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="post-nav__title"><?php echo esc_html( get_the_title( $nabta_next ) ); ?></span>
					</a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>
		<?php
		if ( comments_open() || $nabta_count ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
