<?php
/**
 * Homepage: the page content is a stack of nabta-core section shortcodes.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container home">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</div>
<?php
get_footer();
