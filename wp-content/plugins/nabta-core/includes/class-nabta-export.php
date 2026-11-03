<?php
/**
 * Sanitised client pack: brand, store settings, pages, menus, taxonomy terms and catalogue (with optional media files).
 * Never exports users, customers, orders, sessions, logs, API keys or e-mail addresses other than the brand contact.
 * Import upserts by slug and never deletes.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Export {

	private const WC_OPTIONS = array(
		'woocommerce_currency', 'woocommerce_currency_pos', 'woocommerce_price_thousand_sep', 'woocommerce_price_decimal_sep', 'woocommerce_price_num_decimals',
		'woocommerce_weight_unit', 'woocommerce_dimension_unit', 'woocommerce_calc_taxes', 'woocommerce_enable_coupons',
		'woocommerce_enable_guest_checkout', 'woocommerce_enable_checkout_login_reminder', 'woocommerce_enable_signup_and_login_from_checkout',
		'woocommerce_enable_myaccount_registration', 'woocommerce_registration_generate_username', 'woocommerce_registration_generate_password',
		'woocommerce_enable_reviews', 'woocommerce_enable_review_rating', 'woocommerce_review_rating_required', 'woocommerce_review_rating_verification_required',
		'woocommerce_enable_ajax_add_to_cart', 'woocommerce_cart_redirect_after_add', 'woocommerce_thumbnail_cropping', 'woocommerce_thumbnail_image_width',
		'woocommerce_single_image_width', 'woocommerce_default_country', 'woocommerce_store_address', 'woocommerce_store_address_2', 'woocommerce_store_city',
		'woocommerce_store_postcode', 'woocommerce_manage_stock', 'woocommerce_notify_low_stock_amount', 'woocommerce_hold_stock_minutes',
		'woocommerce_default_catalog_orderby', 'woocommerce_email_from_name', 'woocommerce_cod_settings',
	);
	private const WP_OPTIONS = array( 'blogname', 'blogdescription', 'timezone_string', 'WPLANG', 'date_format', 'time_format', 'start_of_week', 'permalink_structure', 'show_on_front' );

	/** @var string[] */
	private static array $log = array();

	private static function note( string $l ): void {
		self::$log[] = $l;
	}

	private static function file_of( int $attachment_id ): string {
		return $attachment_id ? basename( (string) get_attached_file( $attachment_id ) ) : '';
	}

	private static function write( string $dir, string $name, $data ): void {
		file_put_contents( trailingslashit( $dir ) . $name, wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		self::note( 'wrote ' . $name );
	}

	/* ====================== EXPORT ====================== */

	public static function run( string $dir, bool $with_media ): array|WP_Error {
		self::$log = array();
		if ( ! class_exists( 'WooCommerce' ) ) {
			return new WP_Error( 'nabta_no_wc', 'WooCommerce is not active.' );
		}
		if ( ! wp_mkdir_p( $dir ) ) {
			return new WP_Error( 'nabta_dir', 'Cannot create ' . $dir );
		}
		$media = array();

		// brand.json
		file_put_contents( trailingslashit( $dir ) . 'brand.json', Nabta_Brand::export_json() ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		self::note( 'wrote brand.json' );
		$b = Nabta_Brand::all();
		if ( $b['logo_id'] ) {
			$media[] = $b['logo_id'];
		}
		foreach ( $b['hero'] as $s ) {
			if ( $s['image'] ) {
				$media[] = $s['image'];
			}
		}

		// settings.json
		$settings = array( 'wp' => array(), 'woocommerce' => array(), 'pages' => array(), 'shipping_zones' => array() );
		foreach ( self::WP_OPTIONS as $o ) {
			$settings['wp'][ $o ] = get_option( $o );
		}
		foreach ( self::WC_OPTIONS as $o ) {
			$settings['woocommerce'][ $o ] = get_option( $o );
		}
		foreach ( array( 'shop', 'cart', 'checkout', 'myaccount', 'terms' ) as $key ) {
			$id = wc_get_page_id( $key );
			$settings['pages'][ $key ] = $id > 0 ? get_post_field( 'post_name', $id ) : '';
		}
		$front = (int) get_option( 'page_on_front' );
		$settings['pages']['front']   = $front ? get_post_field( 'post_name', $front ) : '';
		$settings['pages']['privacy'] = (int) get_option( 'wp_page_for_privacy_policy' ) ? get_post_field( 'post_name', (int) get_option( 'wp_page_for_privacy_policy' ) ) : '';
		foreach ( WC_Shipping_Zones::get_zones() as $z ) {
			$zone    = new WC_Shipping_Zone( $z['id'] );
			$methods = array();
			foreach ( $zone->get_shipping_methods() as $m ) {
				$methods[] = array( 'id' => $m->id, 'enabled' => $m->enabled, 'settings' => (array) get_option( $m->get_instance_option_key(), array() ) );
			}
			$settings['shipping_zones'][] = array( 'name' => $zone->get_zone_name(), 'locations' => array_map( static fn( $l ) => array( 'code' => $l->code, 'type' => $l->type ), $zone->get_zone_locations() ), 'methods' => $methods );
		}
		self::write( $dir, 'settings.json', $settings );

		// pages.json (published and draft pages; no revisions, no attachments)
		$pages = array();
		foreach ( get_pages( array( 'post_status' => 'publish,draft,private', 'sort_column' => 'menu_order,post_title' ) ) as $p ) {
			$pages[] = array(
				'slug'       => $p->post_name,
				'title'      => $p->post_title,
				'content'    => $p->post_content,
				'status'     => $p->post_status,
				'template'   => get_page_template_slug( $p->ID ),
				'menu_order' => $p->menu_order,
				'parent'     => $p->post_parent ? get_post_field( 'post_name', $p->post_parent ) : '',
				'setup_hash' => (string) get_post_meta( $p->ID, '_nabta_setup_hash', true ),
			);
		}
		self::write( $dir, 'pages.json', $pages );

		// menus.json
		$menus     = array();
		$locations = array_flip( array_filter( (array) get_theme_mod( 'nav_menu_locations', array() ) ) );
		foreach ( wp_get_nav_menus() as $menu ) {
			$items = array();
			foreach ( wp_get_nav_menu_items( $menu->term_id ) ?: array() as $it ) {
				$row = array( 'title' => $it->title, 'type' => $it->type, 'position' => (int) $it->menu_order, 'parent' => (int) $it->menu_item_parent, 'id' => (int) $it->ID, 'classes' => implode( ' ', array_filter( (array) $it->classes ) ) );
				if ( 'post_type' === $it->type ) {
					$row['object'] = $it->object;
					$row['slug']   = get_post_field( 'post_name', (int) $it->object_id );
				} elseif ( 'taxonomy' === $it->type ) {
					$term          = get_term( (int) $it->object_id, $it->object );
					$row['object'] = $it->object;
					$row['slug']   = $term && ! is_wp_error( $term ) ? $term->slug : '';
				} else {
					$row['url'] = str_replace( home_url(), '{home}', (string) $it->url );
				}
				$items[] = $row;
			}
			$menus[] = array( 'name' => $menu->name, 'location' => $locations[ $menu->term_id ] ?? '', 'items' => $items );
		}
		self::write( $dir, 'menus.json', $menus );

		// terms.json: categories, brands, attributes
		$terms = array( 'product_cat' => array(), 'product_brand' => array(), 'attributes' => array() );
		foreach ( array( 'product_cat', 'product_brand' ) as $tax ) {
			if ( ! taxonomy_exists( $tax ) ) {
				continue;
			}
			foreach ( get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) ) as $t ) {
				$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
				if ( $thumb ) {
					$media[] = $thumb;
				}
				$terms[ $tax ][] = array( 'slug' => $t->slug, 'name' => $t->name, 'description' => $t->description, 'parent' => $t->parent ? get_term( $t->parent, $tax )->slug : '', 'thumbnail_file' => self::file_of( $thumb ), 'order' => (int) get_term_meta( $t->term_id, 'order', true ) );
			}
		}
		foreach ( wc_get_attribute_taxonomies() as $a ) {
			$tax   = 'pa_' . $a->attribute_name;
			$list  = taxonomy_exists( $tax ) ? get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) ) : array();
			$terms['attributes'][] = array(
				'slug'  => $a->attribute_name,
				'label' => $a->attribute_label,
				'type'  => $a->attribute_type,
				'terms' => array_map( static fn( $t ) => array( 'slug' => $t->slug, 'name' => $t->name, 'order' => (int) get_term_meta( $t->term_id, 'order', true ) ), is_array( $list ) ? $list : array() ),
			);
		}
		self::write( $dir, 'terms.json', $terms );

		// products.json
		$products = array();
		foreach ( wc_get_products( array( 'limit' => -1, 'status' => array( 'publish', 'draft', 'private' ), 'orderby' => 'ID', 'order' => 'ASC' ) ) as $p ) {
			$row = self::product_row( $p );
			foreach ( array_merge( array( $p->get_image_id() ), $p->get_gallery_image_ids() ) as $m ) {
				if ( $m ) {
					$media[] = (int) $m;
				}
			}
			if ( $p->is_type( 'variable' ) ) {
				$row['variations'] = array();
				foreach ( $p->get_children() as $vid ) {
					$v = wc_get_product( $vid );
					if ( ! $v ) {
						continue;
					}
					if ( $v->get_image_id() ) {
						$media[] = (int) $v->get_image_id();
					}
					$row['variations'][] = array(
						'attributes'    => $v->get_attributes(),
						'sku'           => $v->get_sku(),
						'regular_price' => $v->get_regular_price(),
						'sale_price'    => $v->get_sale_price(),
						'manage_stock'  => $v->get_manage_stock(),
						'stock'         => $v->get_stock_quantity(),
						'stock_status'  => $v->get_stock_status(),
						'weight'        => $v->get_weight(),
						'image_file'    => self::file_of( (int) $v->get_image_id() ),
						'status'        => $v->get_status(),
					);
				}
			}
			$products[] = $row;
		}
		self::write( $dir, 'products.json', $products );

		// media
		$media = array_values( array_unique( array_filter( $media ) ) );
		$index = array();
		foreach ( $media as $id ) {
			$file = (string) get_attached_file( $id );
			if ( ! $file || ! file_exists( $file ) ) {
				continue;
			}
			$index[] = array( 'file' => basename( $file ), 'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ), 'title' => get_the_title( $id ), 'mime' => get_post_mime_type( $id ) );
			if ( $with_media ) {
				wp_mkdir_p( trailingslashit( $dir ) . 'media' );
				copy( $file, trailingslashit( $dir ) . 'media/' . basename( $file ) );
			}
		}
		self::write( $dir, 'media.json', $index );
		self::note( $with_media ? 'copied ' . count( $index ) . ' media files' : 'media index only (use --with-media to copy files)' );

		file_put_contents( // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			trailingslashit( $dir ) . 'README.md',
			"# Nabta client pack\n\nExported " . gmdate( 'c' ) . " from " . home_url() . " (nabta-core " . NABTA_CORE_VERSION . ").\n\nContains brand.json, settings.json, pages.json, menus.json, terms.json, products.json, media.json" . ( $with_media ? ' and media/' : '' ) . ".\nNo users, customers, orders, sessions, logs or API keys are included.\n\nImport on a fresh WordPress + WooCommerce + nabta-core + nabta theme install:\n\n    wp nabta import --from=<this directory>\n    wp nabta setup --activate\n"
		);
		self::note( 'wrote README.md' );
		return self::$log;
	}

	private static function product_row( WC_Product $p ): array {
		$attrs = array();
		foreach ( $p->get_attributes() as $key => $a ) {
			if ( ! $a instanceof WC_Product_Attribute ) {
				continue;
			}
			$attrs[] = array(
				'name'      => $a->get_name(),
				'taxonomy'  => $a->is_taxonomy(),
				'options'   => $a->is_taxonomy() ? array_map( static fn( $t ) => $t->name, (array) $a->get_terms() ) : $a->get_options(),
				'visible'   => $a->get_visible(),
				'variation' => $a->get_variation(),
				'position'  => $a->get_position(),
			);
		}
		return array(
			'type'               => $p->get_type(),
			'name'               => $p->get_name(),
			'slug'               => $p->get_slug(),
			'status'             => $p->get_status(),
			'sku'                => $p->get_sku(),
			'regular_price'      => $p->get_regular_price(),
			'sale_price'         => $p->get_sale_price(),
			'date_on_sale_to'    => $p->get_date_on_sale_to() ? $p->get_date_on_sale_to()->date( 'Y-m-d' ) : '',
			'manage_stock'       => $p->get_manage_stock(),
			'stock'              => $p->get_stock_quantity(),
			'stock_status'       => $p->get_stock_status(),
			'virtual'            => $p->get_virtual(),
			'weight'             => $p->get_weight(),
			'length'             => $p->get_length(),
			'width'              => $p->get_width(),
			'height'             => $p->get_height(),
			'featured'           => $p->get_featured(),
			'catalog_visibility' => $p->get_catalog_visibility(),
			'menu_order'         => $p->get_menu_order(),
			'short_description'  => $p->get_short_description(),
			'description'        => $p->get_description(),
			'categories'         => wp_list_pluck( get_the_terms( $p->get_id(), 'product_cat' ) ?: array(), 'slug' ),
			'brands'             => taxonomy_exists( 'product_brand' ) ? wp_list_pluck( get_the_terms( $p->get_id(), 'product_brand' ) ?: array(), 'slug' ) : array(),
			'tags'               => wp_list_pluck( get_the_terms( $p->get_id(), 'product_tag' ) ?: array(), 'slug' ),
			'attributes'         => $attrs,
			'image_file'         => self::file_of( (int) $p->get_image_id() ),
			'gallery_files'      => array_map( static fn( $id ) => self::file_of( (int) $id ), $p->get_gallery_image_ids() ),
			'illustrative'       => 'yes' === $p->get_meta( Nabta_Commerce::META_ILLUSTRATIVE ),
			'upsell_slugs'       => array_map( static fn( $id ) => get_post_field( 'post_name', $id ), $p->get_upsell_ids() ),
			'cross_sell_slugs'   => array_map( static fn( $id ) => get_post_field( 'post_name', $id ), $p->get_cross_sell_ids() ),
		);
	}

	/* ====================== IMPORT ====================== */

	private static function read( string $dir, string $name ) {
		$path = trailingslashit( $dir ) . $name;
		if ( ! file_exists( $path ) ) {
			return null;
		}
		return json_decode( (string) file_get_contents( $path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}

	private static function media_id_by_file( string $file ): int {
		global $wpdb;
		if ( '' === $file ) {
			return 0;
		}
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1", '%' . $wpdb->esc_like( $file ) ) );
	}

	/**
	 * Find an attachment by file name, importing it from the pack's media/ folder when missing.
	 */
	private static function ensure_media( string $dir, string $file, array $index ): int {
		if ( '' === $file ) {
			return 0;
		}
		$id = self::media_id_by_file( $file );
		if ( $id ) {
			return $id;
		}
		$src = trailingslashit( $dir ) . 'media/' . $file;
		if ( ! file_exists( $src ) ) {
			self::note( "media {$file}: not found in pack, skipped" );
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = wp_tempnam( $file );
		copy( $src, $tmp );
		$meta = array();
		foreach ( $index as $m ) {
			if ( $m['file'] === $file ) {
				$meta = $m;
				break;
			}
		}
		$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $meta['title'] ?? '' );
		if ( is_wp_error( $id ) ) {
			self::note( "media {$file}: " . $id->get_error_message() );
			return 0;
		}
		if ( ! empty( $meta['alt'] ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $meta['alt'] );
		}
		self::note( "media {$file}: imported as #{$id}" );
		return (int) $id;
	}

	public static function import( string $dir ): array|WP_Error {
		self::$log = array();
		if ( ! class_exists( 'WooCommerce' ) ) {
			return new WP_Error( 'nabta_no_wc', 'WooCommerce is not active.' );
		}
		if ( ! is_dir( $dir ) ) {
			return new WP_Error( 'nabta_dir', 'Pack directory not found: ' . $dir );
		}
		$media_index = (array) ( self::read( $dir, 'media.json' ) ?? array() );

		// brand
		$brand_json = trailingslashit( $dir ) . 'brand.json';
		if ( file_exists( $brand_json ) ) {
			$r = Nabta_Brand::import_json( (string) file_get_contents( $brand_json ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			self::note( is_wp_error( $r ) ? 'brand: ' . $r->get_error_message() : 'brand: imported ' . $r['name'] );
			if ( ! is_wp_error( $r ) ) {
				$b = Nabta_Brand::all();
				$fix = array();
				$decoded = json_decode( (string) file_get_contents( $brand_json ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$src = $decoded['nabta_brand'] ?? array();
				if ( ! empty( $src['logo_file'] ) ) {
					$fix['logo_id'] = self::ensure_media( $dir, (string) $src['logo_file'], $media_index );
				}
				foreach ( (array) ( $src['hero'] ?? array() ) as $i => $s ) {
					if ( ! empty( $s['image_file'] ) ) {
						$fix['hero'][ $i ]          = $b['hero'][ $i ] ?? Nabta_Brand::empty_slide();
						$fix['hero'][ $i ]['image'] = self::ensure_media( $dir, (string) $s['image_file'], $media_index );
					}
				}
				if ( $fix ) {
					if ( isset( $fix['hero'] ) ) {
						$fix['hero'] = array_replace( $b['hero'], $fix['hero'] );
					}
					Nabta_Brand::update( $fix );
				}
			}
		}

		// settings
		$settings = self::read( $dir, 'settings.json' );
		if ( is_array( $settings ) ) {
			foreach ( (array) ( $settings['wp'] ?? array() ) as $k => $v ) {
				if ( in_array( $k, self::WP_OPTIONS, true ) ) {
					update_option( $k, $v );
				}
			}
			foreach ( (array) ( $settings['woocommerce'] ?? array() ) as $k => $v ) {
				if ( in_array( $k, self::WC_OPTIONS, true ) ) {
					update_option( $k, $v );
				}
			}
			self::note( 'settings: applied' );
		}

		// terms
		$terms = self::read( $dir, 'terms.json' );
		if ( is_array( $terms ) ) {
			foreach ( (array) ( $terms['attributes'] ?? array() ) as $a ) {
				$tax = 'pa_' . $a['slug'];
				if ( ! wc_attribute_taxonomy_id_by_name( $a['slug'] ) ) {
					wc_create_attribute( array( 'name' => $a['label'], 'slug' => $a['slug'], 'type' => $a['type'] ?: 'select', 'order_by' => 'menu_order', 'has_archives' => false ) );
					delete_transient( 'wc_attribute_taxonomies' );
				}
				if ( ! taxonomy_exists( $tax ) ) {
					register_taxonomy( $tax, 'product', array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
				}
				foreach ( (array) $a['terms'] as $t ) {
					if ( ! term_exists( $t['slug'], $tax ) ) {
						$r = wp_insert_term( $t['name'], $tax, array( 'slug' => $t['slug'] ) );
						if ( ! is_wp_error( $r ) ) {
							update_term_meta( $r['term_id'], 'order', (int) ( $t['order'] ?? 0 ) );
						}
					}
				}
				self::note( "attribute {$tax}: ok" );
			}
			foreach ( array( 'product_cat', 'product_brand' ) as $tax ) {
				if ( ! taxonomy_exists( $tax ) ) {
					continue;
				}
				// Parents first.
				$list = (array) ( $terms[ $tax ] ?? array() );
				usort( $list, static fn( $x, $y ) => strcmp( (string) $x['parent'], (string) $y['parent'] ) );
				foreach ( $list as $t ) {
					$parent = '' !== $t['parent'] ? get_term_by( 'slug', $t['parent'], $tax ) : null;
					$exist  = get_term_by( 'slug', $t['slug'], $tax );
					$args   = array( 'description' => $t['description'], 'parent' => $parent ? $parent->term_id : 0, 'slug' => $t['slug'] );
					if ( $exist ) {
						wp_update_term( $exist->term_id, $tax, array( 'name' => $t['name'] ) + $args );
						$tid = $exist->term_id;
					} else {
						$r = wp_insert_term( $t['name'], $tax, $args );
						if ( is_wp_error( $r ) ) {
							self::note( "{$tax}/{$t['slug']}: " . $r->get_error_message() );
							continue;
						}
						$tid = $r['term_id'];
					}
					if ( ! empty( $t['thumbnail_file'] ) ) {
						$mid = self::ensure_media( $dir, (string) $t['thumbnail_file'], $media_index );
						if ( $mid ) {
							update_term_meta( $tid, 'thumbnail_id', $mid );
						}
					}
					update_term_meta( $tid, 'order', (int) ( $t['order'] ?? 0 ) );
				}
				self::note( "{$tax}: " . count( $list ) . ' terms upserted' );
			}
		}

		// pages
		$pages = self::read( $dir, 'pages.json' );
		if ( is_array( $pages ) ) {
			$done = array();
			foreach ( $pages as $pg ) {
				$existing = get_posts( array( 'post_type' => 'page', 'name' => $pg['slug'], 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1 ) );
				$parent   = '' !== (string) $pg['parent'] ? get_page_by_path( $pg['parent'] ) : null;
				$data     = array( 'post_type' => 'page', 'post_title' => $pg['title'], 'post_name' => $pg['slug'], 'post_content' => $pg['content'], 'post_status' => $pg['status'], 'menu_order' => (int) $pg['menu_order'], 'post_parent' => $parent ? $parent->ID : 0, 'comment_status' => 'closed' );
				$id       = $existing ? wp_update_post( array_merge( $data, array( 'ID' => $existing[0]->ID ) ) ) : wp_insert_post( $data );
				if ( $id && ! is_wp_error( $id ) ) {
					if ( ! empty( $pg['template'] ) ) {
						update_post_meta( $id, '_wp_page_template', $pg['template'] );
					}
					if ( ! empty( $pg['setup_hash'] ) ) {
						// Keeps "untouched template" status so `wp nabta setup` may rebrand the page on the clone.
						update_post_meta( $id, '_nabta_setup_hash', sanitize_text_field( (string) $pg['setup_hash'] ) );
					}
					$done[ $pg['slug'] ] = (int) $id;
				}
			}
			self::note( 'pages: ' . count( $done ) . ' upserted' );
			$map = (array) ( $settings['pages'] ?? array() );
			foreach ( array( 'shop' => 'woocommerce_shop_page_id', 'cart' => 'woocommerce_cart_page_id', 'checkout' => 'woocommerce_checkout_page_id', 'myaccount' => 'woocommerce_myaccount_page_id', 'terms' => 'woocommerce_terms_page_id', 'privacy' => 'wp_page_for_privacy_policy', 'front' => 'page_on_front' ) as $key => $opt ) {
				if ( ! empty( $map[ $key ] ) && isset( $done[ $map[ $key ] ] ) ) {
					update_option( $opt, $done[ $map[ $key ] ] );
				}
			}
		}

		// products
		$products = self::read( $dir, 'products.json' );
		if ( is_array( $products ) ) {
			$n = 0;
			foreach ( $products as $row ) {
				$existing = get_posts( array( 'post_type' => 'product', 'name' => $row['slug'], 'post_status' => 'any', 'numberposts' => 1 ) );
				$product  = $existing ? wc_get_product( $existing[0]->ID ) : ( 'variable' === $row['type'] ? new WC_Product_Variable() : new WC_Product_Simple() );
				if ( ! $product ) {
					continue;
				}
				$product->set_name( $row['name'] );
				$product->set_slug( $row['slug'] );
				$product->set_status( $row['status'] );
				$product->set_sku( (string) $row['sku'] );
				if ( ! $product->is_type( 'variable' ) ) {
					$product->set_regular_price( (string) $row['regular_price'] );
					$product->set_sale_price( (string) $row['sale_price'] );
					$product->set_date_on_sale_to( '' !== (string) $row['date_on_sale_to'] ? strtotime( $row['date_on_sale_to'] . ' 23:59:59' ) : null );
					$product->set_manage_stock( (bool) $row['manage_stock'] );
					if ( $row['manage_stock'] ) {
						$product->set_stock_quantity( (int) $row['stock'] );
					}
					$product->set_stock_status( $row['stock_status'] );
				}
				$product->set_virtual( (bool) $row['virtual'] );
				$product->set_weight( (string) $row['weight'] );
				$product->set_length( (string) $row['length'] );
				$product->set_width( (string) $row['width'] );
				$product->set_height( (string) $row['height'] );
				$product->set_featured( (bool) $row['featured'] );
				$product->set_catalog_visibility( $row['catalog_visibility'] );
				$product->set_menu_order( (int) $row['menu_order'] );
				$product->set_short_description( $row['short_description'] );
				$product->set_description( $row['description'] );
				$product->set_category_ids( array_filter( array_map( static fn( $s ) => ( $t = get_term_by( 'slug', $s, 'product_cat' ) ) ? $t->term_id : 0, (array) $row['categories'] ) ) );
				$product->set_image_id( self::ensure_media( $dir, (string) $row['image_file'], $media_index ) );
				$product->set_gallery_image_ids( array_filter( array_map( static fn( $f ) => self::ensure_media( $dir, (string) $f, $media_index ), (array) $row['gallery_files'] ) ) );
				$product->update_meta_data( Nabta_Commerce::META_ILLUSTRATIVE, ! empty( $row['illustrative'] ) ? 'yes' : 'no' );
				$attrs = array();
				foreach ( (array) $row['attributes'] as $i => $a ) {
					$obj = new WC_Product_Attribute();
					if ( ! empty( $a['taxonomy'] ) ) {
						$tax = $a['name'];
						$ids = array();
						foreach ( (array) $a['options'] as $name ) {
							$t = get_term_by( 'name', $name, $tax );
							if ( $t ) {
								$ids[] = (int) $t->term_id;
							}
						}
						$obj->set_id( wc_attribute_taxonomy_id_by_name( substr( $tax, 3 ) ) );
						$obj->set_name( $tax );
						$obj->set_options( $ids );
					} else {
						$obj->set_id( 0 );
						$obj->set_name( $a['name'] );
						$obj->set_options( (array) $a['options'] );
					}
					$obj->set_position( (int) ( $a['position'] ?? $i ) );
					$obj->set_visible( ! empty( $a['visible'] ) );
					$obj->set_variation( ! empty( $a['variation'] ) );
					$attrs[ sanitize_title( $a['name'] ) ] = $obj;
				}
				$product->set_attributes( $attrs );
				$pid = $product->save();
				if ( taxonomy_exists( 'product_brand' ) ) {
					wp_set_object_terms( $pid, array_filter( array_map( static fn( $s ) => ( $t = get_term_by( 'slug', $s, 'product_brand' ) ) ? (int) $t->term_id : 0, (array) $row['brands'] ) ), 'product_brand' );
				}
				if ( $product->is_type( 'variable' ) ) {
					$children = array();
					foreach ( $product->get_children() as $cid ) {
						$c = wc_get_product( $cid );
						if ( $c ) {
							$children[ wp_json_encode( $c->get_attributes() ) ] = $c;
						}
					}
					foreach ( (array) ( $row['variations'] ?? array() ) as $vr ) {
						$key = wp_json_encode( $vr['attributes'] );
						$v   = $children[ $key ] ?? new WC_Product_Variation();
						$v->set_parent_id( $pid );
						$v->set_attributes( (array) $vr['attributes'] );
						$v->set_sku( (string) $vr['sku'] );
						$v->set_regular_price( (string) $vr['regular_price'] );
						$v->set_sale_price( (string) $vr['sale_price'] );
						$v->set_manage_stock( (bool) $vr['manage_stock'] );
						if ( $vr['manage_stock'] ) {
							$v->set_stock_quantity( (int) $vr['stock'] );
						}
						$v->set_stock_status( $vr['stock_status'] );
						$v->set_weight( (string) $vr['weight'] );
						$v->set_status( $vr['status'] ?: 'publish' );
						$v->set_image_id( self::ensure_media( $dir, (string) $vr['image_file'], $media_index ) );
						$v->save();
					}
					WC_Product_Variable::sync( $pid );
				}
				$n++;
			}
			// Second pass for upsells/cross-sells now that every slug exists.
			foreach ( $products as $row ) {
				$existing = get_posts( array( 'post_type' => 'product', 'name' => $row['slug'], 'post_status' => 'any', 'numberposts' => 1 ) );
				if ( ! $existing ) {
					continue;
				}
				$p    = wc_get_product( $existing[0]->ID );
				$find = static function ( array $slugs ): array {
					$ids = array();
					foreach ( $slugs as $s ) {
						$f = get_posts( array( 'post_type' => 'product', 'name' => $s, 'post_status' => 'any', 'numberposts' => 1 ) );
						if ( $f ) {
							$ids[] = (int) $f[0]->ID;
						}
					}
					return $ids;
				};
				$p->set_upsell_ids( $find( (array) $row['upsell_slugs'] ) );
				$p->set_cross_sell_ids( $find( (array) $row['cross_sell_slugs'] ) );
				$p->save();
			}
			self::note( "products: {$n} upserted" );
		}

		// shipping zones
		if ( is_array( $settings ) && ! empty( $settings['shipping_zones'] ) ) {
			$existing = array();
			foreach ( WC_Shipping_Zones::get_zones() as $z ) {
				$existing[ $z['zone_name'] ] = $z['id'];
			}
			foreach ( $settings['shipping_zones'] as $zr ) {
				if ( isset( $existing[ $zr['name'] ] ) ) {
					continue;
				}
				$zone = new WC_Shipping_Zone();
				$zone->set_zone_name( $zr['name'] );
				foreach ( (array) $zr['locations'] as $l ) {
					$zone->add_location( $l['code'], $l['type'] );
				}
				$zone->save();
				foreach ( (array) $zr['methods'] as $m ) {
					$iid    = $zone->add_shipping_method( $m['id'] );
					$method = WC_Shipping_Zones::get_shipping_method( $iid );
					if ( $method ) {
						update_option( $method->get_instance_option_key(), (array) $m['settings'] );
					}
				}
				self::note( "shipping zone {$zr['name']}: created" );
			}
		}

		// menus (created only when missing; existing menus are left alone)
		$menus = self::read( $dir, 'menus.json' );
		if ( is_array( $menus ) ) {
			$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
			foreach ( $menus as $mr ) {
				$menu = wp_get_nav_menu_object( $mr['name'] );
				if ( ! $menu ) {
					$mid = wp_create_nav_menu( $mr['name'] );
					if ( is_wp_error( $mid ) ) {
						continue;
					}
					$idmap = array();
					usort( $mr['items'], static fn( $x, $y ) => $x['position'] <=> $y['position'] );
					foreach ( $mr['items'] as $it ) {
						$args = array( 'menu-item-status' => 'publish', 'menu-item-position' => $it['position'], 'menu-item-title' => $it['title'], 'menu-item-classes' => $it['classes'] ?? '', 'menu-item-parent-id' => $idmap[ $it['parent'] ] ?? 0 );
						if ( 'post_type' === $it['type'] ) {
							$obj = get_posts( array( 'post_type' => $it['object'], 'name' => $it['slug'], 'numberposts' => 1 ) );
							if ( ! $obj ) {
								continue;
							}
							$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => $it['object'], 'menu-item-object-id' => $obj[0]->ID );
						} elseif ( 'taxonomy' === $it['type'] ) {
							$term = get_term_by( 'slug', $it['slug'], $it['object'] );
							if ( ! $term ) {
								continue;
							}
							$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => $it['object'], 'menu-item-object-id' => $term->term_id );
						} else {
							$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => str_replace( '{home}', home_url(), (string) $it['url'] ) );
						}
						$new = wp_update_nav_menu_item( $mid, 0, $args );
						if ( ! is_wp_error( $new ) ) {
							$idmap[ $it['id'] ] = (int) $new;
						}
					}
					self::note( "menu {$mr['name']}: created" );
					$menu = wp_get_nav_menu_object( $mid );
				}
				if ( $menu && ! empty( $mr['location'] ) ) {
					$locations[ $mr['location'] ] = (int) $menu->term_id;
				}
			}
			set_theme_mod( 'nav_menu_locations', $locations );
		}
		flush_rewrite_rules();
		wc_delete_product_transients();
		return self::$log;
	}
}
