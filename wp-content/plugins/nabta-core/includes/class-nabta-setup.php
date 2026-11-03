<?php
/**
 * Idempotent site setup. Every step checks before it writes, so `wp nabta setup` can run on a fresh install,
 * on this demo, or on a client clone without duplicating anything. Steps return human-readable log lines.
 *
 * Demo-only steps (catalogue data, coupons, customers, demo brand slides) run only with the `demo` option.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Setup {

	/** @var string[] */
	private static array $log = array();
	private static bool $dry = false;
	/** Overwrite pages even when they were customised since setup last wrote them. */
	private static bool $force = false;

	/**
	 * Ordered steps: key => [label, demo-only?].
	 */
	public static function steps(): array {
		return array(
			'languages' => array( __( 'Arabic language packs, site locale, timezone, admin locale', 'nabta-core' ), false ),
			'store'     => array( __( 'WooCommerce store settings (units, currency format, address, registration)', 'nabta-core' ), false ),
			'shipping'  => array( __( 'Shipping zone for Egypt (home delivery, free over threshold, pickup)', 'nabta-core' ), false ),
			'pages'     => array( __( 'Utility pages (about, contact, FAQ, policies, tracking) and homepage content', 'nabta-core' ), false ),
			'menus'     => array( __( 'Navigation menus and theme locations', 'nabta-core' ), false ),
			'catalog'   => array( __( 'Catalogue data: attributes, brands, category images, demo products', 'nabta-core' ), true ),
			'coupons'   => array( __( 'Demo coupons (valid, minimum spend, expired)', 'nabta-core' ), true ),
			'customers' => array( __( 'Local test customers and a labelled test order', 'nabta-core' ), true ),
			'brand'     => array( __( 'Demo brand settings (hero slides, contact details)', 'nabta-core' ), true ),
			'woochat'   => array( __( 'WooChat demo settings (Arabic texts, hours, quick replies) when the plugin is active', 'nabta-core' ), true ),
		);
	}

	/**
	 * @param array{demo?:bool,only?:string[],skip?:string[],dry?:bool} $opts
	 * @return string[] log lines
	 */
	public static function run( array $opts = array() ): array {
		self::$log = array();
		self::$dry   = ! empty( $opts['dry'] );
		self::$force = ! empty( $opts['force'] );
		$demo        = ! empty( $opts['demo'] );
		$only      = array_filter( (array) ( $opts['only'] ?? array() ) );
		$skip      = array_filter( (array) ( $opts['skip'] ?? array() ) );

		if ( ! class_exists( 'WooCommerce' ) ) {
			self::note( 'ERROR: WooCommerce is not active.' );
			return self::$log;
		}
		foreach ( self::steps() as $key => [ $label, $demo_only ] ) {
			if ( $only && ! in_array( $key, $only, true ) ) {
				continue;
			}
			if ( in_array( $key, $skip, true ) || ( $demo_only && ! $demo ) ) {
				self::note( "-- {$key}: skipped" );
				continue;
			}
			self::note( "== {$key}: {$label}" );
			call_user_func( array( __CLASS__, 'step_' . $key ) );
		}
		if ( ! self::$dry ) {
			flush_rewrite_rules();
			wc_delete_product_transients();
			delete_transient( 'wc_products_onsale' );
		}
		return self::$log;
	}

	private static function note( string $line ): void {
		self::$log[] = ( self::$dry && 0 !== strpos( $line, '==' ) && 0 !== strpos( $line, '--' ) ? '[dry] ' : '' ) . $line;
	}

	private static function set_option( string $name, $value ): void {
		$current = get_option( $name );
		if ( $current === $value || ( is_string( $value ) && (string) $current === $value ) ) {
			return;
		}
		self::note( "option {$name}: " . wp_json_encode( $current, JSON_UNESCAPED_UNICODE ) . ' -> ' . wp_json_encode( $value, JSON_UNESCAPED_UNICODE ) );
		if ( ! self::$dry ) {
			update_option( $name, $value );
		}
	}

	/* ---------------- languages ---------------- */

	private static function step_languages(): void {
		$lang_dir = defined( 'WP_LANG_DIR' ) ? WP_LANG_DIR : WP_CONTENT_DIR . '/languages';
		if ( ! file_exists( $lang_dir . '/ar.mo' ) && ! file_exists( $lang_dir . '/ar.l10n.php' ) ) {
			self::note( 'core ar language pack: downloading' );
			if ( ! self::$dry ) {
				require_once ABSPATH . 'wp-admin/includes/translation-install.php';
				$ok = wp_download_language_pack( 'ar' );
				self::note( 'core ar language pack: ' . ( $ok ? 'installed' : 'FAILED (check network)' ) );
			}
		} else {
			self::note( 'core ar language pack: present' );
		}
		$wc_mo = $lang_dir . '/plugins/woocommerce-ar.mo';
		if ( ! file_exists( $wc_mo ) && ! file_exists( $lang_dir . '/plugins/woocommerce-ar.l10n.php' ) ) {
			self::note( 'woocommerce ar language pack: downloading' );
			if ( ! self::$dry ) {
				require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
				require_once ABSPATH . 'wp-admin/includes/translation-install.php';
				$upgrader = new Language_Pack_Upgrader( new Automatic_Upgrader_Skin() );
				$updates  = array_filter( wp_get_translation_updates(), static fn( $u ) => 'plugin' === $u->type && 'woocommerce' === $u->slug && 'ar' === $u->language );
				$result   = $updates ? $upgrader->bulk_upgrade( array_values( $updates ) ) : array();
				self::note( 'woocommerce ar language pack: ' . ( $result ? 'installed' : 'not offered by the updates API; run `wp language plugin install woocommerce ar`' ) );
			}
		} else {
			self::note( 'woocommerce ar language pack: present' );
		}
		self::set_option( 'WPLANG', 'ar' );
		self::set_option( 'timezone_string', 'Africa/Cairo' );
		self::set_option( 'date_format', 'j F Y' );
		self::set_option( 'time_format', 'g:i a' );
		self::set_option( 'start_of_week', '6' );
		foreach ( get_users( array( 'role__in' => array( 'administrator', 'shop_manager' ) ) ) as $u ) {
			if ( '' === (string) get_user_meta( $u->ID, 'locale', true ) ) {
				self::note( "user {$u->user_login}: locale -> en_US (admin stays English)" );
				if ( ! self::$dry ) {
					update_user_meta( $u->ID, 'locale', 'en_US' );
				}
			}
		}
	}

	/* ---------------- store ---------------- */

	private static function step_store(): void {
		$b = Nabta_Brand::all();
		$opts = array(
			'woocommerce_default_country'                      => 'EG:EGC',
			'woocommerce_store_address'                        => '' !== $b['address'] ? $b['address'] : 'شارع تجريبي 1',
			'woocommerce_store_city'                           => 'القاهرة',
			'woocommerce_store_postcode'                       => '11511',
			'woocommerce_currency'                             => 'EGP',
			'woocommerce_currency_pos'                         => 'right_space',
			'woocommerce_price_thousand_sep'                   => ',',
			'woocommerce_price_decimal_sep'                    => '.',
			'woocommerce_price_num_decimals'                   => '0',
			'woocommerce_weight_unit'                          => 'kg',
			'woocommerce_dimension_unit'                       => 'cm',
			'woocommerce_calc_taxes'                           => 'no',
			'woocommerce_enable_coupons'                       => 'yes',
			'woocommerce_calc_discounts_sequentially'          => 'no',
			'woocommerce_enable_guest_checkout'                => 'yes',
			'woocommerce_enable_checkout_login_reminder'       => 'yes',
			'woocommerce_enable_signup_and_login_from_checkout'=> 'yes',
			'woocommerce_enable_myaccount_registration'        => 'yes',
			'woocommerce_registration_generate_username'       => 'yes',
			'woocommerce_registration_generate_password'       => 'no',
			'woocommerce_enable_reviews'                       => 'yes',
			'woocommerce_enable_review_rating'                 => 'yes',
			'woocommerce_review_rating_required'               => 'yes',
			'woocommerce_review_rating_verification_label'     => 'no',
			'woocommerce_review_rating_verification_required'  => 'no',
			'woocommerce_enable_ajax_add_to_cart'              => 'yes',
			'woocommerce_cart_redirect_after_add'              => 'no',
			'woocommerce_thumbnail_cropping'                   => 'uncropped',
			'woocommerce_thumbnail_image_width'                => '600',
			'woocommerce_single_image_width'                   => '1200',
			'woocommerce_email_from_name'                      => $b['name'],
			'woocommerce_demo_store'                           => 'no',
			'woocommerce_hold_stock_minutes'                   => '60',
			'woocommerce_notify_low_stock_amount'              => '3',
			'woocommerce_manage_stock'                         => 'yes',
			'woocommerce_default_catalog_orderby'              => 'menu_order',
			'woocommerce_shop_page_display'                    => '',
			'woocommerce_category_archive_display'             => '',
			'woocommerce_myaccount_page_id'                    => (string) wc_get_page_id( 'myaccount' ),
			'woocommerce_feature_customer_stock_notifications_enabled' => 'yes',
			'woocommerce_customer_stock_notifications_allow_signups'   => 'yes',
			// A fresh WooCommerce starts in "coming soon" mode (shop/cart/checkout show a placeholder): make the store live.
			'woocommerce_coming_soon'                          => 'no',
			// Phone is required for cash on delivery; the privacy/terms texts are Arabic and keep the WooCommerce placeholders.
			'woocommerce_checkout_phone_field'                 => 'required',
			'woocommerce_checkout_privacy_policy_text'         => 'تُستخدم بياناتك الشخصية لمعالجة طلبك ودعم تجربتك في هذا الموقع، وللأغراض الأخرى الموضحة في [privacy_policy].',
			'woocommerce_registration_privacy_policy_text'     => 'تُستخدم بياناتك الشخصية لدعم تجربتك في هذا الموقع وإدارة الوصول إلى حسابك، وللأغراض الأخرى الموضحة في [privacy_policy].',
			'woocommerce_checkout_terms_and_conditions_checkbox_text' => 'لقد قرأت [terms] وأوافق عليها',
		);
		if ( ! empty( $b['eg_only'] ) ) {
			// Egypt-only selling is also stored in WooCommerce's own options (the runtime filter alone would not survive a plugin swap).
			$opts['woocommerce_allowed_countries']           = 'specific';
			$opts['woocommerce_specific_allowed_countries']  = array( 'EG' );
			$opts['woocommerce_ship_to_countries']           = 'specific';
			$opts['woocommerce_specific_ship_to_countries']  = array( 'EG' );
		}
		foreach ( $opts as $k => $v ) {
			self::set_option( $k, $v );
		}
		if ( '' !== $b['contact_email'] ) {
			self::set_option( 'woocommerce_email_from_address', $b['contact_email'] );
		}
		// TI Wishlist: stay on the page after a heart click (its default redirects to the wishlist page on every add).
		$tinv = get_option( 'tinvwl-general', array() );
		if ( is_array( $tinv ) && ! empty( $tinv['redirect'] ) ) {
			self::note( 'option tinvwl-general.redirect: true -> false (no redirect after adding to the wishlist)' );
			if ( ! self::$dry ) {
				$tinv['redirect'] = false;
				update_option( 'tinvwl-general', $tinv );
			}
		}
		// Cash on delivery stays the only gateway; make its customer-facing wording honest.
		$cod = get_option( 'woocommerce_cod_settings', array() );
		$cod = is_array( $cod ) ? $cod : array();
		$new = array_merge(
			$cod,
			array(
				'enabled'            => 'yes',
				'title'              => 'الدفع عند الاستلام',
				'description'        => $b['demo_mode'] ? 'ادفع نقداً للمندوب عند استلام الطلب. (متجر تجريبي: لا يتم تحصيل أي مبلغ.)' : 'ادفع نقداً للمندوب عند استلام الطلب.',
				'instructions'       => 'يتم تحصيل قيمة الطلب نقداً عند التسليم.',
				'enable_for_virtual' => 'yes',
			)
		);
		if ( $new !== $cod ) {
			self::note( 'gateway cod: title/description updated' );
			if ( ! self::$dry ) {
				update_option( 'woocommerce_cod_settings', $new );
			}
		}
	}

	/* ---------------- shipping ---------------- */

	private static function step_shipping(): void {
		$zone = null;
		foreach ( WC_Shipping_Zones::get_zones() as $z ) {
			if ( 'مصر' === $z['zone_name'] ) {
				$zone = new WC_Shipping_Zone( $z['id'] );
				break;
			}
		}
		if ( ! $zone ) {
			self::note( 'shipping zone مصر: creating (EG, all governorates)' );
			if ( self::$dry ) {
				return;
			}
			$zone = new WC_Shipping_Zone();
			$zone->set_zone_name( 'مصر' );
			$zone->set_zone_order( 0 );
			$zone->add_location( 'EG', 'country' );
			$zone->save();
		} else {
			self::note( 'shipping zone مصر: present (#' . $zone->get_id() . ')' );
		}
		$have = array();
		foreach ( $zone->get_shipping_methods() as $m ) {
			$have[ $m->id ] = $m;
		}
		$wanted = array(
			'flat_rate'     => array( 'title' => 'توصيل للمنزل', 'cost' => '75', 'tax_status' => 'none' ),
			'free_shipping' => array( 'title' => 'توصيل مجاني للطلبات فوق 10,000 ج.م', 'requires' => 'min_amount', 'min_amount' => '10000', 'ignore_discounts' => 'no' ),
			'local_pickup'  => array( 'title' => 'استلام من الفرع', 'cost' => '0', 'tax_status' => 'none' ),
		);
		foreach ( $wanted as $id => $settings ) {
			if ( isset( $have[ $id ] ) ) {
				self::note( "shipping method {$id}: present" );
				continue;
			}
			self::note( "shipping method {$id}: adding ({$settings['title']})" );
			if ( self::$dry ) {
				continue;
			}
			$instance_id = $zone->add_shipping_method( $id );
			$method      = WC_Shipping_Zones::get_shipping_method( $instance_id );
			if ( $method ) {
				$option = $method->get_instance_option_key();
				update_option( $option, array_merge( (array) get_option( $option, array() ), $settings ) );
			}
		}
	}

	/* ---------------- pages ---------------- */

	private static function content( string $file ): string {
		$path = NABTA_CORE_DIR . 'templates/content/' . $file;
		return file_exists( $path ) ? (string) file_get_contents( $path ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}

	/**
	 * Create or update a page by slug without clobbering edits. An existing page is rewritten only when it still
	 * matches what setup last wrote (hash in `_nabta_setup_hash`, or content identical to the template) or with --force.
	 */
	private static function ensure_page( string $slug, string $title, string $content, array $extra = array() ): int {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			$pages = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1 ) );
			$page  = $pages[0] ?? null;
		}
		$data = array_merge(
			array( 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content, 'post_status' => 'publish', 'post_type' => 'page', 'comment_status' => 'closed' ),
			$extra
		);
		if ( $page ) {
			self::update_page( $page, $data, "page {$slug} (#{$page->ID})" );
			return (int) $page->ID;
		}
		self::note( "page {$slug}: creating" );
		if ( self::$dry ) {
			return 0;
		}
		$id = (int) wp_insert_post( $data );
		self::remember_page( $id );
		return $id;
	}

	private static function page_hash( string $title, string $content ): string {
		return md5( $title . "\n" . str_replace( "\r\n", "\n", $content ) );
	}

	/** Remember what setup wrote (after WordPress' own save filters) so a later run can tell untouched pages from edited ones. */
	private static function remember_page( int $id ): void {
		$saved = $id ? get_post( $id ) : null;
		if ( $saved ) {
			update_post_meta( $id, '_nabta_setup_hash', self::page_hash( $saved->post_title, $saved->post_content ) );
		}
	}

	/**
	 * Update an existing page only when it is untouched since setup (or --force); otherwise leave it and say so.
	 */
	private static function update_page( WP_Post $page, array $data, string $label ): void {
		$target    = self::page_hash( (string) $data['post_title'], (string) $data['post_content'] );
		$current   = self::page_hash( $page->post_title, $page->post_content );
		$stored    = (string) get_post_meta( $page->ID, '_nabta_setup_hash', true );
		$status_ok = ( $data['post_status'] ?? 'publish' ) === $page->post_status;
		if ( $current === $target && $status_ok ) {
			self::note( "{$label}: present" );
			if ( '' === $stored && ! self::$dry ) {
				self::remember_page( (int) $page->ID );
			}
			return;
		}
		$untouched = '' !== $stored ? hash_equals( $stored, $current ) : $current === $target;
		if ( ! self::$force && ! $untouched ) {
			self::note( "{$label}: customised since setup, left unchanged (use --force to overwrite)" );
			return;
		}
		self::note( "{$label}: updating title/content/status" . ( self::$force && ! $untouched ? ' (forced)' : '' ) );
		if ( ! self::$dry ) {
			wp_update_post( array_merge( $data, array( 'ID' => $page->ID ) ) );
			self::remember_page( (int) $page->ID );
		}
	}

	private static function step_pages(): void {
		$name = Nabta_Brand::get( 'name' );
		$pages = array(
			array( 'about', 'عن ' . $name, str_replace( '{brand}', $name, self::content( 'about.html' ) ) ),
			array( 'contact', 'اتصل بنا', self::content( 'contact.html' ) ),
			array( 'faq', 'الأسئلة الشائعة', str_replace( '{brand}', $name, self::content( 'faq.html' ) ) ),
			array( 'privacy-policy', 'سياسة الخصوصية', str_replace( '{brand}', $name, self::content( 'privacy.html' ) ) ),
			array( 'refund_returns', 'سياسة الاسترجاع والاستبدال', str_replace( '{brand}', $name, self::content( 'returns.html' ) ) ),
			array( 'terms', 'الشروط والأحكام', str_replace( '{brand}', $name, self::content( 'terms.html' ) ) ),
			array( 'order-tracking', 'تتبع الطلب', self::content( 'tracking.html' ) ),
		);
		$ids = array();
		foreach ( $pages as [ $slug, $title, $content ] ) {
			$ids[ $slug ] = self::ensure_page( $slug, $title, $content );
		}
		if ( ! empty( $ids['privacy-policy'] ) ) {
			self::set_option( 'wp_page_for_privacy_policy', (string) $ids['privacy-policy'] );
		}
		if ( ! empty( $ids['terms'] ) ) {
			self::set_option( 'woocommerce_terms_page_id', (string) $ids['terms'] );
		}
		// Homepage: the page WordPress already uses as the front page keeps its ID; its content becomes the section shortcodes.
		$front = (int) get_option( 'page_on_front' );
		$home  = self::content( 'home.html' );
		if ( $front && 'page' === get_option( 'show_on_front' ) ) {
			$p = get_post( $front );
			if ( $p ) {
				self::update_page( $p, array( 'post_content' => $home, 'post_title' => 'الرئيسية', 'post_status' => 'publish' ), "front page #{$front}" );
			}
		} else {
			$id = self::ensure_page( 'home', 'الرئيسية', $home );
			self::set_option( 'show_on_front', 'page' );
			self::set_option( 'page_on_front', (string) $id );
		}
		// WordPress' sample page is not deleted (preservation rule), only unpublished.
		$sample = get_page_by_path( 'sample-page' );
		if ( $sample && 'publish' === $sample->post_status ) {
			self::note( 'page sample-page: set to draft' );
			if ( ! self::$dry ) {
				wp_update_post( array( 'ID' => $sample->ID, 'post_status' => 'draft' ) );
			}
		}
		// WooCommerce pages get Arabic titles if they still carry English defaults.
		foreach ( array( 'shop' => 'المتجر', 'cart' => 'السلة', 'checkout' => 'إتمام الطلب', 'myaccount' => 'حسابي' ) as $key => $title ) {
			$id = wc_get_page_id( $key );
			if ( $id > 0 && get_the_title( $id ) !== $title ) {
				self::note( "woocommerce page {$key} (#{$id}): title -> {$title}" );
				if ( ! self::$dry ) {
					wp_update_post( array( 'ID' => $id, 'post_title' => $title ) );
				}
			}
		}
	}

	/* ---------------- menus ---------------- */

	private static function ensure_menu( string $name, array $items ): int {
		$menu = wp_get_nav_menu_object( $name );
		if ( ! $menu ) {
			self::note( "menu {$name}: creating with " . count( $items ) . ' items' );
			if ( self::$dry ) {
				return 0;
			}
			$id = wp_create_nav_menu( $name );
			if ( is_wp_error( $id ) ) {
				self::note( 'menu error: ' . $id->get_error_message() );
				return 0;
			}
		} else {
			$id       = (int) $menu->term_id;
			$existing = wp_get_nav_menu_items( $id ) ?: array();
			if ( $existing ) {
				self::note( "menu {$name}: present (" . count( $existing ) . ' items), left unchanged' );
				return $id;
			}
			self::note( "menu {$name}: present but empty, filling" );
		}
		$pos = 1;
		foreach ( $items as $item ) {
			$args = array( 'menu-item-status' => 'publish', 'menu-item-position' => $pos++, 'menu-item-title' => $item['title'] );
			if ( isset( $item['page'] ) ) {
				$page = get_page_by_path( $item['page'] );
				if ( ! $page ) {
					continue;
				}
				$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID );
			} elseif ( isset( $item['term'] ) ) {
				$term = get_term_by( 'slug', $item['term'], 'product_cat' );
				if ( ! $term ) {
					continue;
				}
				$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $term->term_id );
			} else {
				$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => $item['url'] );
			}
			if ( ! empty( $item['classes'] ) ) {
				$args['menu-item-classes'] = $item['classes'];
			}
			wp_update_nav_menu_item( $id, 0, $args );
		}
		return $id;
	}

	private static function step_menus(): void {
		$shop   = wc_get_page_permalink( 'shop' );
		$acct   = wc_get_page_permalink( 'myaccount' );
		$primary = self::ensure_menu(
			'القائمة الرئيسية',
			array(
				array( 'title' => 'الرئيسية', 'url' => home_url( '/' ) ),
				array( 'title' => 'الموبايلات', 'term' => 'mobiles' ),
				array( 'title' => 'اللابتوبات', 'term' => 'laptops' ),
				array( 'title' => 'السماعات', 'term' => 'headphones' ),
				array( 'title' => 'الإكسسوارات', 'term' => 'accessories' ),
				array( 'title' => 'العروض', 'url' => add_query_arg( 'on_sale', '1', $shop ), 'classes' => 'menu-item--offers' ),
				array( 'title' => 'كل المنتجات', 'url' => $shop ),
			)
		);
		$footer_shop = self::ensure_menu(
			'تذييل: تسوق',
			array(
				array( 'title' => 'كل المنتجات', 'url' => $shop ),
				array( 'title' => 'العروض', 'url' => add_query_arg( 'on_sale', '1', $shop ) ),
				array( 'title' => 'الموبايلات', 'term' => 'mobiles' ),
				array( 'title' => 'اللابتوبات', 'term' => 'laptops' ),
				array( 'title' => 'السماعات', 'term' => 'headphones' ),
				array( 'title' => 'الإكسسوارات', 'term' => 'accessories' ),
			)
		);
		$footer_help = self::ensure_menu(
			'تذييل: المساعدة',
			array(
				array( 'title' => 'تتبع الطلب', 'page' => 'order-tracking' ),
				array( 'title' => 'الأسئلة الشائعة', 'page' => 'faq' ),
				array( 'title' => 'اتصل بنا', 'page' => 'contact' ),
				array( 'title' => 'سياسة الاسترجاع والاستبدال', 'page' => 'refund_returns' ),
				array( 'title' => 'سياسة الخصوصية', 'page' => 'privacy-policy' ),
				array( 'title' => 'الشروط والأحكام', 'page' => 'terms' ),
				array( 'title' => 'عن المتجر', 'page' => 'about' ),
			)
		);
		$footer_account = self::ensure_menu(
			'تذييل: حسابي',
			array(
				array( 'title' => 'حسابي', 'url' => $acct ),
				array( 'title' => 'طلباتي', 'url' => wc_get_account_endpoint_url( 'orders' ) ),
				array( 'title' => 'عناويني', 'url' => wc_get_account_endpoint_url( 'edit-address' ) ),
				array( 'title' => 'المفضلة', 'url' => home_url( '/wishlist/' ) ),
				array( 'title' => 'السلة', 'url' => wc_get_cart_url() ),
			)
		);
		$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
		$wanted    = array( 'primary' => $primary, 'footer-shop' => $footer_shop, 'footer-help' => $footer_help, 'footer-account' => $footer_account );
		$changed   = false;
		foreach ( $wanted as $loc => $id ) {
			if ( $id && ( $locations[ $loc ] ?? 0 ) !== $id ) {
				$locations[ $loc ] = $id;
				$changed           = true;
			}
		}
		if ( $changed ) {
			self::note( 'menu locations: assigning primary/footer-shop/footer-help/footer-account' );
			if ( ! self::$dry ) {
				set_theme_mod( 'nav_menu_locations', $locations );
			}
		} else {
			self::note( 'menu locations: present' );
		}
	}

	/* ---------------- catalog (demo) ---------------- */

	private static function product_by_slug( string $slug ): ?WC_Product {
		$posts = get_posts( array( 'post_type' => 'product', 'name' => $slug, 'numberposts' => 1, 'post_status' => 'any' ) );
		$p     = $posts ? wc_get_product( $posts[0]->ID ) : null;
		return $p instanceof WC_Product ? $p : null;
	}

	private static function product_by_title( string $title ): ?WC_Product {
		$posts = get_posts( array( 'post_type' => 'product', 'title' => $title, 'numberposts' => 1, 'post_status' => 'any' ) );
		$p     = $posts ? wc_get_product( $posts[0]->ID ) : null;
		return $p instanceof WC_Product ? $p : null;
	}

	private static function media_by_file( string $file ): int {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1", '%' . $wpdb->esc_like( $file ) ) );
	}

	private static function ensure_attribute( string $slug, string $label, array $terms ): int {
		$id = wc_attribute_taxonomy_id_by_name( $slug );
		if ( ! $id ) {
			self::note( "attribute pa_{$slug} ({$label}): creating" );
			if ( self::$dry ) {
				return 0;
			}
			$id = wc_create_attribute( array( 'name' => $label, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false ) );
			if ( is_wp_error( $id ) ) {
				self::note( 'attribute error: ' . $id->get_error_message() );
				return 0;
			}
			delete_transient( 'wc_attribute_taxonomies' );
			register_taxonomy( 'pa_' . $slug, 'product', array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
		}
		$tax = 'pa_' . $slug;
		if ( ! taxonomy_exists( $tax ) ) {
			register_taxonomy( $tax, 'product', array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
		}
		foreach ( $terms as $i => $name ) {
			if ( ! term_exists( $name, $tax ) ) {
				self::note( "term {$tax}/{$name}: creating" );
				if ( ! self::$dry ) {
					$t = wp_insert_term( $name, $tax );
					if ( ! is_wp_error( $t ) ) {
						update_term_meta( $t['term_id'], 'order', $i );
					}
				}
			}
		}
		return (int) $id;
	}

	private static function set_product_attribute( WC_Product $product, string $tax, array $values, bool $variation = false, bool $visible = true ): void {
		$attrs = $product->get_attributes();
		if ( isset( $attrs[ $tax ] ) ) {
			return;
		}
		$ids = array();
		foreach ( $values as $v ) {
			$t = get_term_by( 'name', $v, $tax );
			if ( $t ) {
				$ids[] = (int) $t->term_id;
			}
		}
		if ( ! $ids ) {
			return;
		}
		$a = new WC_Product_Attribute();
		$a->set_id( wc_attribute_taxonomy_id_by_name( substr( $tax, 3 ) ) );
		$a->set_name( $tax );
		$a->set_options( $ids );
		$a->set_position( count( $attrs ) );
		$a->set_visible( $visible );
		$a->set_variation( $variation );
		$attrs[ $tax ] = $a;
		$product->set_attributes( $attrs );
		self::note( "product #{$product->get_id()}: attribute {$tax} = " . implode( ', ', $values ) );
	}

	private static function step_catalog(): void {
		self::ensure_attribute( 'storage', 'السعة', array( '64GB', '128GB', '256GB', '512GB', '1TB' ) );
		self::ensure_attribute( 'ram', 'الرامات', array( '4GB', '6GB', '8GB', '12GB', '16GB', '32GB' ) );

		// Brands (fictional demo brands; never real manufacturers).
		$brands = array();
		if ( taxonomy_exists( 'product_brand' ) ) {
			foreach ( array( 'نَبْضة' => 'nabta', 'تيك ديمو' => 'tech-demo', 'أوديو ديمو' => 'audio-demo', 'باور ديمو' => 'power-demo' ) as $name => $slug ) {
				$t = get_term_by( 'slug', $slug, 'product_brand' );
				if ( ! $t ) {
					self::note( "brand {$name}: creating" );
					if ( ! self::$dry ) {
						$r = wp_insert_term( $name, 'product_brand', array( 'slug' => $slug, 'description' => 'ماركة تجريبية للعرض فقط.' ) );
						$t = is_wp_error( $r ) ? null : get_term( $r['term_id'], 'product_brand' );
					}
				}
				if ( $t ) {
					$brands[ $slug ] = (int) $t->term_id;
				}
			}
		}

		// Category images and descriptions from existing media.
		$cats = array(
			'mobiles'     => array( 'nabta-phone-a-demo.jpg', 'موبايلات بخيارات ألوان وسعات مختلفة.' ),
			'laptops'     => array( 'nabta-laptop-illustrative.jpg', 'لابتوبات للعمل والدراسة والاستخدام اليومي.' ),
			'headphones'  => array( 'nabta-headphones-demo.jpg', 'سماعات لاسلكية وسلكية.' ),
			'accessories' => array( 'nabta-case-demo.jpg', 'شواحن وحافظات وإكسسوارات.' ),
		);
		foreach ( $cats as $slug => [ $file, $desc ] ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( ! $term ) {
				continue;
			}
			$thumb = self::media_by_file( $file );
			if ( $thumb && (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) !== $thumb ) {
				self::note( "category {$slug}: thumbnail -> media #{$thumb}" );
				if ( ! self::$dry ) {
					update_term_meta( $term->term_id, 'thumbnail_id', $thumb );
				}
			}
			if ( '' === $term->description ) {
				self::note( "category {$slug}: description set" );
				if ( ! self::$dry ) {
					wp_update_term( $term->term_id, 'product_cat', array( 'description' => $desc ) );
				}
			}
		}

		// Existing products: physical, weighed, labelled illustrative, with attributes and brands.
		$rows = array(
			// slug fragment (post_name), weight kg, dims cm, storage, ram, brand
			'one'        => array( 0.25, array( 16, 8, 1 ), array( '128GB' ), array( '8GB' ), 'nabta' ),
			'lite'       => array( 0.22, array( 16, 8, 1 ), array( '64GB' ), array( '4GB' ), 'nabta' ),
			'للعمل'      => array( 1.80, array( 36, 25, 2 ), array( '512GB' ), array( '16GB' ), 'tech-demo' ),
			'المحمول'    => array( 1.60, array( 35, 24, 2 ), array( '256GB' ), array( '8GB' ), 'tech-demo' ),
			'اللاسلكية'  => array( 0.30, array( 20, 18, 8 ), array(), array(), 'nabta' ),
			'اليومية'    => array( 0.25, array( 20, 18, 8 ), array(), array(), 'audio-demo' ),
			'تجريبي'     => array( 0.10, array( 8, 5, 3 ), array(), array(), 'power-demo' ),
			'حافظة'      => array( 0.05, array( 16, 8, 1 ), array(), array(), 'nabta' ),
			'برو'        => array( 0.25, array( 16, 8, 1 ), array( '256GB' ), array( '8GB' ), 'nabta' ),
		);
		foreach ( wc_get_products( array( 'limit' => -1, 'status' => 'any', 'type' => array( 'simple', 'variable' ) ) ) as $product ) {
			$slug = urldecode( $product->get_slug() );
			$row  = null;
			foreach ( $rows as $needle => $r ) {
				if ( false !== mb_strpos( $slug, $needle ) ) {
					$row = $r;
					break;
				}
			}
			if ( ! $row || false !== mb_strpos( $product->get_name(), '(تجريبي)' ) ) {
				continue; // unknown product or one of the test products created below
			}
			[ $weight, $dims, $storage, $ram, $brand ] = $row;
			$changed = array();
			if ( $product->get_virtual() ) {
				$product->set_virtual( false );
				$changed[] = 'virtual->no';
			}
			if ( '' === (string) $product->get_weight() ) {
				$product->set_weight( (string) $weight );
				$product->set_length( (string) $dims[0] );
				$product->set_width( (string) $dims[1] );
				$product->set_height( (string) $dims[2] );
				$changed[] = "weight {$weight}kg";
			}
			if ( 'yes' !== $product->get_meta( Nabta_Commerce::META_ILLUSTRATIVE ) ) {
				$product->update_meta_data( Nabta_Commerce::META_ILLUSTRATIVE, 'yes' );
				$changed[] = 'illustrative=yes';
			}
			if ( $storage ) {
				self::set_product_attribute( $product, 'pa_storage', $storage );
			}
			if ( $ram ) {
				self::set_product_attribute( $product, 'pa_ram', $ram );
			}
			// A real sale end date on the wireless headphones so the countdown is honest (two weeks from setup, kept once set).
			if ( false !== mb_strpos( $slug, 'اللاسلكية' ) && $product->is_on_sale() && ! $product->get_date_on_sale_to() ) {
				$product->set_date_on_sale_to( strtotime( '+14 days', current_time( 'timestamp' ) ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
				$changed[] = 'date_on_sale_to +14d';
			}
			if ( $changed || $storage || $ram ) {
				self::note( "product #{$product->get_id()} {$product->get_name()}: " . implode( ', ', $changed ?: array( 'attributes' ) ) );
				if ( ! self::$dry ) {
					$product->save();
				}
			}
			if ( $brand && isset( $brands[ $brand ] ) && ! has_term( $brands[ $brand ], 'product_brand', $product->get_id() ) ) {
				self::note( "product #{$product->get_id()}: brand {$brand}" );
				if ( ! self::$dry ) {
					wp_set_object_terms( $product->get_id(), array( $brands[ $brand ] ), 'product_brand' );
				}
			}
			// Variations of the variable phone become physical and weighed too.
			if ( $product->is_type( 'variable' ) ) {
				foreach ( $product->get_children() as $vid ) {
					$v = wc_get_product( $vid );
					if ( $v && ( $v->get_virtual() || '' === (string) $v->get_weight() ) ) {
						$v->set_virtual( false );
						$v->set_weight( (string) $weight );
						self::note( "variation #{$vid}: physical, weight {$weight}kg" );
						if ( ! self::$dry ) {
							$v->save();
						}
					}
				}
			}
		}

		// Two labelled test products: an out-of-stock simple product and a variable product with one out-of-stock capacity.
		$cat_head = get_term_by( 'slug', 'headphones', 'product_cat' );
		$cat_mob  = get_term_by( 'slug', 'mobiles', 'product_cat' );
		if ( ! self::product_by_title( 'سماعة نَبْضة Air (تجريبي)' ) ) {
			self::note( 'test product: creating out-of-stock headset' );
			if ( ! self::$dry ) {
				$p = new WC_Product_Simple();
				$p->set_name( 'سماعة نَبْضة Air (تجريبي)' );
				$p->set_slug( 'nabta-air-demo' );
				$p->set_regular_price( '2499' );
				$p->set_short_description( 'سماعة لاسلكية خفيفة؛ منتج تجريبي لاختبار حالة «غير متوفر» وطلب التنبيه عند التوفر.' );
				$p->set_description( '<p>منتج تجريبي أُنشئ لاختبار حالة نفاد المخزون. الصورة توضيحية والسعر للعرض فقط.</p>' );
				$p->set_manage_stock( true );
				$p->set_stock_quantity( 0 );
				$p->set_stock_status( 'outofstock' );
				$p->set_weight( '0.2' );
				$p->set_image_id( self::media_by_file( 'nabta-headphones-demo.jpg' ) );
				$p->set_category_ids( $cat_head ? array( $cat_head->term_id ) : array() );
				$p->update_meta_data( Nabta_Commerce::META_ILLUSTRATIVE, 'yes' );
				$p->save();
				if ( isset( $brands['nabta'] ) ) {
					wp_set_object_terms( $p->get_id(), array( $brands['nabta'] ), 'product_brand' );
				}
			}
		}
		if ( ! self::product_by_title( 'هاتف نَبْضة Max (تجريبي)' ) ) {
			self::note( 'test product: creating variable phone with an out-of-stock capacity' );
			if ( ! self::$dry ) {
				$p = new WC_Product_Variable();
				$p->set_name( 'هاتف نَبْضة Max (تجريبي)' );
				$p->set_slug( 'nabta-max-demo' );
				$p->set_short_description( 'هاتف بسعتين؛ منتج تجريبي لاختبار اختيار السعة ونفاد أحد الخيارات.' );
				$p->set_description( '<p>منتج تجريبي أُنشئ لاختبار المنتجات المتغيرة. الصورة توضيحية والأسعار للعرض فقط.</p>' );
				$p->set_weight( '0.25' );
				$p->set_image_id( self::media_by_file( 'nabta-phone-c-demo.jpg' ) );
				$p->set_category_ids( $cat_mob ? array( $cat_mob->term_id ) : array() );
				$p->update_meta_data( Nabta_Commerce::META_ILLUSTRATIVE, 'yes' );
				self::set_product_attribute( $p, 'pa_storage', array( '128GB', '256GB' ), true );
				self::set_product_attribute( $p, 'pa_ram', array( '8GB' ) );
				$p->save();
				foreach ( array( array( '128GB', '21999', 3 ), array( '256GB', '23999', 0 ) ) as [ $cap, $price, $stock ] ) {
					$term = get_term_by( 'name', $cap, 'pa_storage' );
					$v    = new WC_Product_Variation();
					$v->set_parent_id( $p->get_id() );
					$v->set_attributes( array( 'pa_storage' => $term ? $term->slug : sanitize_title( $cap ) ) );
					$v->set_regular_price( $price );
					$v->set_manage_stock( true );
					$v->set_stock_quantity( $stock );
					$v->set_stock_status( $stock ? 'instock' : 'outofstock' );
					$v->set_weight( '0.25' );
					$v->save();
				}
				if ( isset( $brands['nabta'] ) ) {
					wp_set_object_terms( $p->get_id(), array( $brands['nabta'] ), 'product_brand' );
				}
				WC_Product_Variable::sync( $p->get_id() );
			}
		}

		// Labelled demo reviews (never presented as real customer feedback).
		$reviews = array(
			array( 'اللاسلكية', 5, 'مراجعة تجريبية: جودة الصوت ممتازة والبطارية كفت أسبوعاً من الاستخدام اليومي.' ),
			array( 'اللاسلكية', 4, 'مراجعة تجريبية: مريحة للأذن، لكن الحافظة كبيرة بعض الشيء.' ),
			array( 'برو', 5, 'مراجعة تجريبية: الشاشة والكاميرا أفضل مما توقعت، والتوصيل كان في الموعد.' ),
		);
		foreach ( $reviews as [ $needle, $rating, $text ] ) {
			$product = null;
			foreach ( wc_get_products( array( 'limit' => -1, 'status' => 'publish' ) ) as $cand ) {
				if ( false !== mb_strpos( urldecode( $cand->get_slug() ), $needle ) && false === mb_strpos( $cand->get_name(), '(تجريبي)' ) ) {
					$product = $cand;
					break;
				}
			}
			if ( ! $product ) {
				continue;
			}
			$exists = get_comments( array( 'post_id' => $product->get_id(), 'search' => mb_substr( $text, 0, 30 ), 'count' => true, 'status' => 'all' ) );
			if ( $exists ) {
				continue;
			}
			self::note( "review on #{$product->get_id()}: adding ({$rating}/5)" );
			if ( ! self::$dry ) {
				$cid = wp_insert_comment(
					array(
						'comment_post_ID'      => $product->get_id(),
						'comment_author'       => 'عميل تجريبي',
						'comment_author_email' => 'reviews@example.test',
						'comment_content'      => $text,
						'comment_type'         => 'review',
						'comment_approved'     => 1,
						'comment_date'         => gmdate( 'Y-m-d H:i:s', time() - wp_rand( 2, 20 ) * DAY_IN_SECONDS ),
					)
				);
				if ( $cid ) {
					update_comment_meta( $cid, 'rating', $rating );
					update_comment_meta( $cid, 'verified', 0 );
				}
			}
		}
		if ( ! self::$dry ) {
			foreach ( wc_get_products( array( 'limit' => -1 ) ) as $p ) {
				WC_Comments::clear_transients( $p->get_id() );
			}
		}
	}

	/* ---------------- coupons (demo) ---------------- */

	private static function step_coupons(): void {
		$coupons = array(
			'NABDA10'    => array( 'discount_type' => 'percent', 'amount' => '10', 'description' => 'قسيمة تجريبية: خصم 10% على كل السلة.', 'usage_limit' => 0 ),
			'WELCOME100' => array( 'discount_type' => 'fixed_cart', 'amount' => '100', 'description' => 'قسيمة تجريبية: خصم 100 ج.م للطلبات فوق 2,000 ج.م.', 'minimum_amount' => '2000' ),
			'OLDPROMO'   => array( 'discount_type' => 'percent', 'amount' => '20', 'description' => 'قسيمة تجريبية منتهية الصلاحية (لاختبار رسالة الخطأ).', 'date_expires' => '2026-10-01' ),
		);
		foreach ( $coupons as $code => $data ) {
			if ( wc_get_coupon_id_by_code( $code ) ) {
				self::note( "coupon {$code}: present" );
				continue;
			}
			self::note( "coupon {$code}: creating" );
			if ( self::$dry ) {
				continue;
			}
			$c = new WC_Coupon();
			$c->set_code( $code );
			$c->set_discount_type( $data['discount_type'] );
			$c->set_amount( $data['amount'] );
			$c->set_description( $data['description'] );
			$c->set_individual_use( true );
			if ( ! empty( $data['minimum_amount'] ) ) {
				$c->set_minimum_amount( $data['minimum_amount'] );
			}
			if ( ! empty( $data['date_expires'] ) ) {
				$c->set_date_expires( strtotime( $data['date_expires'] . ' 23:59:59' ) );
			}
			$c->save();
		}
	}

	/* ---------------- customers (demo) ---------------- */

	public static function demo_customers(): array {
		return array(
			array( 'customer-a@example.test', 'سارة', 'محمود', '01000000011', 'EGC', 'القاهرة', 'شارع التحرير 12، الدور 3' ),
			array( 'customer-b@example.test', 'كريم', 'عادل', '01200000022', 'EGALX', 'الإسكندرية', 'شارع الحرية 45' ),
		);
	}

	/** One random password per setup run for the demo customers; printed in the setup log, never stored in code. */
	public static function demo_password(): string {
		static $pw = '';
		if ( '' === $pw ) {
			$pw = wp_generate_password( 14, false );
			self::note( 'demo customers password (this run only, shown once): ' . $pw );
		}
		return $pw;
	}

	private static function step_customers(): void {
		$first_customer = 0;
		foreach ( self::demo_customers() as [ $email, $first, $last, $phone, $state, $city, $address ] ) {
			$user = get_user_by( 'email', $email );
			if ( $user ) {
				self::note( "customer {$email}: present (#{$user->ID})" );
				$first_customer = $first_customer ?: (int) $user->ID;
				continue;
			}
			self::note( "customer {$email}: creating" );
			if ( self::$dry ) {
				continue;
			}
			$id = wc_create_new_customer( $email, '', self::demo_password(), array( 'first_name' => $first, 'last_name' => $last, 'display_name' => $first . ' ' . $last ) );
			if ( is_wp_error( $id ) ) {
				self::note( 'customer error: ' . $id->get_error_message() );
				continue;
			}
			$c = new WC_Customer( $id );
			$c->set_billing_first_name( $first );
			$c->set_billing_last_name( $last );
			$c->set_billing_phone( $phone );
			$c->set_billing_email( $email );
			$c->set_billing_country( 'EG' );
			$c->set_billing_state( $state );
			$c->set_billing_city( $city );
			$c->set_billing_address_1( $address );
			$c->set_shipping_first_name( $first );
			$c->set_shipping_last_name( $last );
			$c->set_shipping_country( 'EG' );
			$c->set_shipping_state( $state );
			$c->set_shipping_city( $city );
			$c->set_shipping_address_1( $address );
			$c->save();
			$first_customer = $first_customer ?: (int) $id;
		}
		// One labelled test order for the first customer, so the account "orders" page and WooChat's order sidebar have data.
		if ( $first_customer && ! self::$dry ) {
			$existing = wc_get_orders( array( 'customer_id' => $first_customer, 'limit' => 1, 'return' => 'ids' ) );
			if ( ! $existing ) {
				$product = null;
				foreach ( wc_get_products( array( 'limit' => -1, 'status' => 'publish', 'type' => 'simple' ) ) as $cand ) {
					if ( $cand->is_in_stock() && false !== mb_strpos( urldecode( $cand->get_slug() ), 'حافظة' ) ) {
						$product = $cand;
						break;
					}
				}
				if ( $product ) {
					self::note( "test order for customer #{$first_customer}: creating (1 × {$product->get_name()})" );
					$c     = new WC_Customer( $first_customer );
					$order = wc_create_order( array( 'customer_id' => $first_customer, 'created_via' => 'nabta-setup' ) );
					$order->add_product( $product, 1 );
					$order->set_address( array( 'first_name' => $c->get_billing_first_name(), 'last_name' => $c->get_billing_last_name(), 'email' => $c->get_billing_email(), 'phone' => $c->get_billing_phone(), 'country' => 'EG', 'state' => $c->get_billing_state(), 'city' => $c->get_billing_city(), 'address_1' => $c->get_billing_address_1() ), 'billing' );
					$order->set_address( array( 'first_name' => $c->get_shipping_first_name(), 'last_name' => $c->get_shipping_last_name(), 'country' => 'EG', 'state' => $c->get_shipping_state(), 'city' => $c->get_shipping_city(), 'address_1' => $c->get_shipping_address_1() ), 'shipping' );
					$item = new WC_Order_Item_Shipping();
					$item->set_method_title( 'توصيل للمنزل' );
					$item->set_method_id( 'flat_rate' );
					$item->set_total( 75 );
					$order->add_item( $item );
					$order->set_payment_method( 'cod' );
					$order->set_payment_method_title( 'الدفع عند الاستلام' );
					$order->set_customer_note( 'طلب تجريبي أنشأه أمر الإعداد لاختبار صفحة الطلبات وسياق الدردشة.' );
					$order->calculate_totals();
					$order->update_status( 'completed', 'طلب تجريبي (nabta setup).' );
				}
			} else {
				self::note( "test order for customer #{$first_customer}: present" );
			}
		}
	}

	/* ---------------- woochat (demo) ---------------- */

	private static function step_woochat(): void {
		if ( self::$dry ) {
			self::note( class_exists( 'WooCHAT_Activator' ) ? 'woochat settings: would apply demo values' : 'woochat: plugin not active, skipped' );
			return;
		}
		foreach ( Nabta_WooChat::apply_demo_settings() as $line ) {
			self::note( $line );
		}
	}

	/* ---------------- brand (demo) ---------------- */

	private static function step_brand(): void {
		$b = Nabta_Brand::all();
		$configured = array_filter( $b['hero'], static fn( $s ) => '' !== $s['title'] || '' !== $s['product'] );
		if ( $configured ) {
			self::note( 'brand hero slides: present, left unchanged' );
		} else {
			$slides = array();
			$picks  = array(
				array( 'اللاسلكية', 'سماعات لاسلكية بخصم حقيقي', 'صوت نقي وبطارية تدوم، بسعر العرض حتى نهاية المدة المعلنة.' ),
				array( 'للعمل', 'لابتوب للعمل والدراسة', 'أداء يكفي الاجتماعات والمشاريع، ببطارية تدوم يوم العمل.' ),
				array( 'برو', 'هاتف نَبْضة برو بلونين', 'اختر اللون الذي يناسبك؛ السعر يظهر بحسب الخيار.' ),
			);
			foreach ( $picks as [ $needle, $title, $text ] ) {
				foreach ( wc_get_products( array( 'limit' => -1, 'status' => 'publish' ) ) as $cand ) {
					if ( false !== mb_strpos( urldecode( $cand->get_slug() ), $needle ) && false === mb_strpos( $cand->get_name(), '(تجريبي)' ) ) {
						$slides[] = array_merge( Nabta_Brand::empty_slide(), array( 'title' => $title, 'text' => $text, 'label' => 'تسوق الآن', 'product' => $cand->get_slug() ) );
						break;
					}
				}
			}
			self::note( 'brand hero slides: seeding ' . count( $slides ) . ' slides from real products' );
			if ( ! self::$dry && $slides ) {
				Nabta_Brand::update( array( 'hero' => $slides ) );
			}
		}
		if ( '' === $b['contact_phone'] && '' === $b['contact_email'] ) {
			self::note( 'brand contact: seeding demo contact details (clearly fictional)' );
			if ( ! self::$dry ) {
				Nabta_Brand::update(
					array(
						'contact_email' => 'support@example.test',
						'contact_phone' => '01000000000',
						'address'       => 'شارع تجريبي 1، القاهرة (عنوان للعرض فقط)',
						'hours'         => 'السبت إلى الخميس، 10 صباحاً إلى 10 مساءً',
					)
				);
			}
		}
	}
}
