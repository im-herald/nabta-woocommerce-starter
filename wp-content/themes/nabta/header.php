<?php
/**
 * Document head and site header.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'nabta' ); ?></a>
<?php
if ( nabta_is_auth_page() ) {
	get_template_part( 'template-parts/header/minimal' );
} else {
	get_template_part( 'template-parts/header/full' );
}
?>
<main id="main" class="site-main" tabindex="-1">
