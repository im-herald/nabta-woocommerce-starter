<?php
declare(strict_types=1);

define('ABSPATH', __DIR__);
define('NABTA_URI', 'https://nabta.example/theme');

function add_action($hook, $callback, $priority) { $GLOBALS['seo_callback'] = $callback; }
function get_bloginfo($key) { return 'Nabta'; }
function nabta_theme_brand($key, $default) { return $key === 'logo_id' ? $GLOBALS['scenario']['logo'] : $default; }
function wp_get_document_title() { return 'Nabta test'; }
function is_product() { return ($GLOBALS['scenario']['mode'] ?? '') === 'product'; }
function is_singular() { return ($GLOBALS['scenario']['mode'] ?? '') === 'post'; }
function has_post_thumbnail() { return true; }
function get_the_post_thumbnail_url($id, $size) { return 'https://nabta.example/post.png'; }
function has_excerpt() { return false; }
function is_tax($taxonomy) { return ($GLOBALS['scenario']['mode'] ?? '') === 'category'; }
function get_queried_object() { return (object) array('term_id' => 99, 'description' => 'Category'); }
function get_term_meta($id, $key, $single) { return 21; }
function get_queried_object_id() { return 1; }
function wc_get_product($id) {
	return new class {
		function get_image_id() { return 20; }
		function get_short_description() { return 'Product'; }
		function get_description() { return 'Product description'; }
	};
}
function wp_get_attachment_image_url($id, $size) {
	return array(7 => 'https://nabta.example/logo.png', 20 => 'https://nabta.example/product.png',
		21 => 'https://nabta.example/category.png')[$id] ?? false;
}
function wp_strip_all_tags($text) { return strip_tags($text); }
if (! function_exists('mb_substr')) {
	function mb_substr($text, $start, $length) { return substr($text, $start, $length); }
}
function get_permalink() { return 'https://nabta.example/post'; }
function home_url($path) { return 'https://nabta.example/' . $path; }
function add_query_arg($args, $url) { return $url; }
function esc_attr($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
function esc_url($text) { return esc_attr($text); }
function get_locale() { return 'en_US'; }
function has_site_icon() { return true; }

require $argv[1];

$tests = array(
	'product image' => array('logo' => 8, 'mode' => 'product', 'image' => 'https://nabta.example/product.png'),
	'post image' => array('logo' => 8, 'mode' => 'post', 'image' => 'https://nabta.example/post.png'),
	'category image' => array('logo' => 8, 'mode' => 'category', 'image' => 'https://nabta.example/category.png'),
	'valid logo' => array('logo' => 7, 'image' => 'https://nabta.example/logo.png'),
	'missing logo' => array('logo' => 0, 'image' => NABTA_URI . '/assets/img/site-icon.png'),
	'deleted logo' => array('logo' => 8, 'image' => NABTA_URI . '/assets/img/site-icon.png'),
);
$failed = 0;
foreach ($tests as $name => $scenario) {
	$GLOBALS['scenario'] = $scenario;
	ob_start();
	($GLOBALS['seo_callback'])();
	$html = ob_get_clean();
	$expected = '<meta property="og:image" content="' . esc_url($scenario['image']) . '">';
	if (substr_count($html, $expected) !== 1) {
		fwrite(STDERR, "FAIL: " . $name . PHP_EOL);
		++$failed;
	} else {
		echo "PASS: " . $name . PHP_EOL;
	}
}
exit($failed ? 1 : 0);
