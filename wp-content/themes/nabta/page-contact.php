<?php
/**
 * Contact page: intro, the message form ([nabta_contact]) and the contact details ([nabta_contact_details])
 * from nabta-core laid out side by side. When the page content no longer carries both shortcodes
 * (an editor rewrote it), it falls back to the plain page layout.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$nabta_raw         = (string) get_the_content();
	$nabta_has_details = (bool) preg_match( '/\[nabta_contact_details\b[^\]]*\]/', $nabta_raw, $nabta_m_details );
	$nabta_has_form    = (bool) preg_match( '/\[nabta_contact(?![_a-z])[^\]]*\]/', $nabta_raw, $nabta_m_form );
	$nabta_split       = $nabta_has_details && $nabta_has_form;
	?>
	<div class="container site-content site-content--page<?php echo $nabta_split ? ' site-content--contact' : ''; ?>">
		<?php nabta_breadcrumb(); ?>
		<?php if ( $nabta_split ) : ?>
			<?php
			$nabta_intro   = trim( str_replace( array( $nabta_m_details[0], $nabta_m_form[0] ), '', $nabta_raw ) );
			$nabta_details = do_shortcode( $nabta_m_details[0] );
			$nabta_faq     = nabta_page_url( 'faq' );
			$nabta_track   = nabta_page_url( 'order-tracking' );
			$nabta_chat    = class_exists( 'WooCHAT' );
			?>
			<article <?php post_class( 'page-article page-article--contact' ); ?>>
				<header class="page-head"><h1 class="page-title"><?php the_title(); ?></h1></header>
				<?php if ( '' !== $nabta_intro ) : ?>
					<div class="prose contact-intro"><?php echo apply_filters( 'the_content', $nabta_intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- page content through the standard content filters. ?></div>
				<?php endif; ?>
				<div class="contact-grid">
					<aside class="contact-grid__aside contact-aside">
						<?php if ( '' !== $nabta_details ) : ?>
							<section class="contact-card">
								<h2 class="contact-card__title"><?php esc_html_e( 'Contact details', 'nabta' ); ?></h2>
								<?php echo $nabta_details; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the shortcode. ?>
							</section>
						<?php endif; ?>
						<?php if ( $nabta_chat || '' !== $nabta_track || '' !== $nabta_faq ) : ?>
							<section class="contact-card">
								<h2 class="contact-card__title"><?php esc_html_e( 'Other ways to get help', 'nabta' ); ?></h2>
								<ul class="contact-links">
									<?php if ( $nabta_chat ) : ?>
										<li><button type="button" data-nabta-chat><?php echo nabta_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Chat with us', 'nabta' ); ?></span><?php echo nabta_icon( 'chevron-end', array( 'size' => 16, 'class' => 'contact-links__chev' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></li>
									<?php endif; ?>
									<?php if ( '' !== $nabta_track ) : ?>
										<li><a href="<?php echo esc_url( $nabta_track ); ?>"><?php echo nabta_icon( 'package' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Track your order', 'nabta' ); ?></span><?php echo nabta_icon( 'chevron-end', array( 'size' => 16, 'class' => 'contact-links__chev' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
									<?php endif; ?>
									<?php if ( '' !== $nabta_faq ) : ?>
										<li><a href="<?php echo esc_url( $nabta_faq ); ?>"><?php echo nabta_icon( 'help' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'FAQ', 'nabta' ); ?></span><?php echo nabta_icon( 'chevron-end', array( 'size' => 16, 'class' => 'contact-links__chev' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
									<?php endif; ?>
								</ul>
							</section>
						<?php endif; ?>
					</aside>
					<div class="contact-grid__main">
						<?php echo do_shortcode( $nabta_m_form[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the shortcode. ?>
					</div>
				</div>
			</article>
		<?php else : ?>
			<article <?php post_class( 'page-article' ); ?>>
				<header class="page-head"><h1 class="page-title"><?php the_title(); ?></h1></header>
				<div class="prose"><?php the_content(); ?></div>
			</article>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
