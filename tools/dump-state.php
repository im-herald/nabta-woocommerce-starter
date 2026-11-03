<?php
// Read-only state dump for the نَبْضة demo. Run: wpx eval-file tools/dump-state.php
$hpos = class_exists("Automattic\\WooCommerce\\Utilities\\OrderUtil") ? (Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled() ? "HPOS" : "posts") : "unknown";
echo "ORDER STORAGE: $hpos\n";
echo "== ORDERS ==\n";
foreach (wc_get_orders(array("limit"=>-1,"orderby"=>"ID","order"=>"ASC","type"=>"shop_order")) as $o) {
  echo "#".$o->get_id()." status=".$o->get_status()." total=".$o->get_total()." created=".$o->get_date_created()." customer=".$o->get_customer_id()." ".$o->get_billing_first_name()." ".$o->get_billing_last_name()." email=".$o->get_billing_email()." pay=".$o->get_payment_method()." ship=".implode(",",array_map(fn($s)=>$s->get_method_title()." ".$s->get_total(),$o->get_shipping_methods()))." items=";
  foreach($o->get_items() as $it){ echo "[".$it->get_product_id()."/".$it->get_variation_id()." x".$it->get_quantity()."] "; }
  echo "\n";
}
echo "== PRODUCTS ==\n";
foreach (wc_get_products(array("limit"=>-1,"orderby"=>"ID","order"=>"ASC","status"=>array("publish","draft","private"))) as $p) {
  echo "#".$p->get_id()." [".$p->get_type()."] ".$p->get_name()." sku=".$p->get_sku()." price=".$p->get_price()." reg=".$p->get_regular_price()." sale=".$p->get_sale_price()." stock=".($p->managing_stock()?$p->get_stock_quantity():"nm")." status=".$p->get_stock_status()." featured=".($p->is_featured()?"Y":"N")." cats=".implode(",",wp_get_post_terms($p->get_id(),"product_cat",array("fields"=>"slugs")))." img=".$p->get_image_id()." gallery=".implode(",",$p->get_gallery_image_ids())." weight=".$p->get_weight()." virtual=".($p->is_virtual()?"Y":"N")." attrs=".json_encode(array_map(fn($a)=>$a->get_name()."=".implode("|",$a->get_options()),$p->get_attributes()),JSON_UNESCAPED_UNICODE)."\n";
  echo "   short: ".mb_substr(wp_strip_all_tags($p->get_short_description()),0,160)."\n";
  if ($p->is_type("variable")) foreach($p->get_children() as $vid){ $v=wc_get_product($vid); echo "   var #$vid ".json_encode($v->get_attributes(),JSON_UNESCAPED_UNICODE)." price=".$v->get_price()." reg=".$v->get_regular_price()." sale=".$v->get_sale_price()." stock=".$v->get_stock_quantity()." status=".$v->get_stock_status()." img=".$v->get_image_id()."\n"; }
}
echo "== GATEWAYS ==\n";
foreach (WC()->payment_gateways()->payment_gateways() as $g) echo $g->id." enabled=".$g->enabled." title=".$g->get_title()."\n";
echo "== SHIPPING ZONES ==\n";
foreach (WC_Shipping_Zones::get_zones() as $z) { echo "zone ".$z["id"]." ".$z["zone_name"]." locations=".json_encode(array_map(fn($l)=>$l->code,$z["zone_locations"]))."\n"; foreach($z["shipping_methods"] as $m) echo "   method ".$m->id." #".$m->instance_id." ".$m->title." enabled=".$m->enabled." cost=".($m->get_option("cost"))." min=".$m->get_option("min_amount")." requires=".$m->get_option("requires")."\n"; }
$rest = new WC_Shipping_Zone(0); echo "rest-of-world methods: "; foreach($rest->get_shipping_methods() as $m) echo $m->id." ".$m->title." enabled=".$m->enabled." cost=".$m->get_option("cost")."; "; echo "\n";
echo "== COUPONS ==\n";
foreach (get_posts(array("post_type"=>"shop_coupon","numberposts"=>-1,"post_status"=>"any")) as $c) { $cp=new WC_Coupon($c->ID); echo "#".$c->ID." ".$cp->get_code()." type=".$cp->get_discount_type()." amount=".$cp->get_amount()." expires=".($cp->get_date_expires()?:"none")." status=".$c->post_status."\n"; }
echo "== PAGES ==\n";
foreach (array("checkout"=>"woocommerce_checkout_page_id","cart"=>"woocommerce_cart_page_id","myaccount"=>"woocommerce_myaccount_page_id","shop"=>"woocommerce_shop_page_id") as $k=>$opt) { $pg=get_post(get_option($opt)); echo $k." (#".get_option($opt).") ".($pg?$pg->post_name." : ".substr(str_replace("\n"," ",$pg->post_content),0,200):"MISSING")."\n"; }
foreach (get_posts(array("post_type"=>"page","numberposts"=>-1,"post_status"=>"any")) as $pg) echo "page #".$pg->ID." [".$pg->post_status."] ".$pg->post_name." template=".get_page_template_slug($pg->ID)." content=".mb_substr(str_replace("\n"," ",$pg->post_content),0,160)."\n";
echo "== USERS ==\n";
foreach (get_users() as $u) echo $u->ID." ".$u->user_login." ".$u->user_email." roles=".implode(",",$u->roles)." registered=".$u->user_registered."\n";
echo "== WISHLIST OPTIONS ==\n"; foreach(array("tinvwl-general","tinvwl-page","tinvwl-add_to_wishlist","tinvwl-add_to_wishlist_catalog","tinvwl-product_table","tinvwl-table","tinvwl-style") as $k){ echo $k.": ".json_encode(get_option($k),JSON_UNESCAPED_UNICODE)."\n"; }
echo "== THEME MODS ==\n"; echo json_encode(get_theme_mods(),JSON_UNESCAPED_UNICODE)."\n";
echo "== WC FEATURES ==\n"; foreach(array("woocommerce_feature_order_attribution_enabled","woocommerce_feature_product_block_editor_enabled","woocommerce_feature_cart_checkout_blocks_enabled","woocommerce_coming_soon","woocommerce_store_pages_only","woocommerce_feature_email_improvements_enabled","woocommerce_feature_blueprint_enabled","woocommerce_feature_fulfillments_enabled","woocommerce_feature_cost_of_goods_sold_enabled") as $f) echo $f."=".var_export(get_option($f),true)."\n";
echo "== STORE SETTINGS ==\n"; foreach(array("woocommerce_store_address","woocommerce_store_address_2","woocommerce_store_city","woocommerce_store_postcode","woocommerce_default_country","woocommerce_email_from_name","woocommerce_email_from_address","woocommerce_weight_unit","woocommerce_dimension_unit","woocommerce_shipping_cost_requires_address","woocommerce_enable_shipping_calc","woocommerce_shipping_debug_mode","woocommerce_manage_stock","woocommerce_hold_stock_minutes","woocommerce_notify_low_stock_amount","woocommerce_hide_out_of_stock_items","woocommerce_stock_format","woocommerce_review_rating_verification_required","woocommerce_enable_review_rating","woocommerce_placeholder_image","woocommerce_single_image_width","woocommerce_thumbnail_image_width","woocommerce_thumbnail_cropping") as $f) echo $f."=".get_option($f)."\n";
echo "== VERSIONS ==\n"; echo "WC ".WC()->version." WP ".get_bloginfo("version")." PHP ".PHP_VERSION." theme=".wp_get_theme()->get("Name")." ".wp_get_theme()->get("Version")."\n";
echo "block checkout? ".(has_block("woocommerce/checkout", get_option("woocommerce_checkout_page_id")) ? "BLOCKS" : "CLASSIC shortcode")."\n";
echo "block cart? ".(has_block("woocommerce/cart", get_option("woocommerce_cart_page_id")) ? "BLOCKS" : "CLASSIC shortcode")."\n";
echo "== DB TABLES ==\n"; global $wpdb; foreach($wpdb->get_col("SHOW TABLES") as $t) echo $t." "; echo "\n";
echo "options rows: ".$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->options}")." autoload bytes: ".$wpdb->get_var("SELECT SUM(LENGTH(option_value)) FROM {$wpdb->options} WHERE autoload IN ('yes','on')")."\n";
echo "== MEDIA ==\n"; foreach(get_posts(array("post_type"=>"attachment","numberposts"=>-1,"post_status"=>"any","orderby"=>"ID","order"=>"ASC")) as $m){ $meta=wp_get_attachment_metadata($m->ID); echo "#".$m->ID." ".$m->post_title." ".basename(get_attached_file($m->ID))." ".($meta["width"]??"?")."x".($meta["height"]??"?")." alt=".get_post_meta($m->ID,"_wp_attachment_image_alt",true)."\n"; }
echo "== MENUS ==\n"; foreach(wp_get_nav_menus() as $menu){ echo "menu #".$menu->term_id." ".$menu->name.": "; foreach(wp_get_nav_menu_items($menu->term_id) as $it) echo "[".$it->title." -> ".$it->url."] "; echo "\n"; } echo "locations: ".json_encode(get_nav_menu_locations())."\n";
echo "== WIDGETS/SIDEBARS ==\n"; echo json_encode(array_keys($GLOBALS["wp_registered_sidebars"]))."\n";
echo "== REWRITE/HOME ==\n"; echo "front=".get_option("page_on_front")." posts=".get_option("page_for_posts")." permalinks=".get_option("permalink_structure")." product_base=".json_encode(get_option("woocommerce_permalinks"))."\n";
