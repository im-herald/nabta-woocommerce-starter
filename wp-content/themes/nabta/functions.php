<?php
/**
 * Nabta theme bootstrap. Presentation only; see nabta-core for business rules.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

define( 'NABTA_VERSION', '1.0.0' );
define( 'NABTA_DIR', get_template_directory() );
define( 'NABTA_URI', get_template_directory_uri() );

require NABTA_DIR . '/inc/setup.php';
require NABTA_DIR . '/inc/brand.php';
require NABTA_DIR . '/inc/icons.php';
require NABTA_DIR . '/inc/template-tags.php';
require NABTA_DIR . '/inc/nav.php';
require NABTA_DIR . '/inc/assets.php';
require NABTA_DIR . '/inc/seo.php';
require NABTA_DIR . '/inc/woocommerce.php';
