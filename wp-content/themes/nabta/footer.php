<?php
/**
 * Site footer, drawers, bottom navigation, toast region.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<?php
get_template_part( 'template-parts/footer/footer' );
if ( ! nabta_is_auth_page() ) {
	get_template_part( 'template-parts/footer/bottom-nav' );
	get_template_part( 'template-parts/drawer-cart' );
	get_template_part( 'template-parts/mobile-menu' );
}
?>
<div class="toast-region" id="nabta-toast" role="status" aria-live="polite" aria-atomic="true"></div>
<?php wp_footer(); ?>
</body>
</html>
