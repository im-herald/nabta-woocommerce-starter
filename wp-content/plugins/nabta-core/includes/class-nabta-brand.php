<?php
/**
 * Brand configuration: one option, typed defaults, sanitisation, JSON import/export, CSS variables.
 *
 * Everything a reseller changes to rebrand the store lives here. The theme reads values through
 * nabta_brand(); it never stores brand data of its own.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Brand {

	public const OPTION = 'nabta_brand';

	/** @var array|null Runtime cache. */
	private static ?array $cache = null;

	/**
	 * Default configuration. Name and tagline fall back to the site title and tagline so a fresh install never shows
	 * the demo brand; colours are the design-system defaults. No product IDs, no page IDs: references use slugs or are empty.
	 */
	public static function defaults(): array {
		return array(
			'name'                 => (string) get_option( 'blogname', '' ),
			'tagline'              => (string) get_option( 'blogdescription', '' ),
			'logo_id'              => 0,
			'color_primary'        => '#1446a0',
			'color_primary_ink'    => '#ffffff',
			'color_accent'         => '#d81e3c',
			'color_accent_ink'     => '#ffffff',
			'contact_email'        => '',
			'contact_phone'        => '',
			'whatsapp'             => '',
			'address'              => '',
			'hours'                => '',
			'social'               => array(
				'facebook'  => '',
				'instagram' => '',
				'x'         => '',
				'tiktok'    => '',
				'youtube'   => '',
			),
			'announcement_enabled' => true,
			'announcement'         => 'الدفع عند الاستلام · التوصيل لكل محافظات مصر',
			'demo_mode'            => true,
			'demo_notice'          => 'متجر تجريبي: المنتجات والأسعار والصور للعرض فقط، ولا تتم أي عمليات بيع حقيقية.',
			'eg_only'              => true,
			'coupons'              => true,
			'products_per_page'    => 8,
			'hero'                 => array(
				self::empty_slide(),
				self::empty_slide(),
				self::empty_slide(),
			),
			'trust'                => array(
				array(
					'icon'  => 'truck',
					'title' => 'التوصيل لكل المحافظات',
					'text'  => 'نوصّل لجميع محافظات مصر حسب منطقة الشحن المحددة في الطلب.',
				),
				array(
					'icon'  => 'cash',
					'title' => 'الدفع عند الاستلام',
					'text'  => 'ادفع نقداً عند استلام طلبك من المندوب.',
				),
				array(
					'icon'  => 'chat',
					'title' => 'دعم من داخل المتجر',
					'text'  => 'فريق الدعم يرد على استفساراتك عبر الدردشة في المتجر.',
				),
			),
			'whyus'                => array(
				array(
					'icon'  => 'badge',
					'title' => 'أسعار واضحة',
					'text'  => 'السعر الذي تراه هو السعر الذي تدفعه، بالجنيه المصري.',
				),
				array(
					'icon'  => 'package',
					'title' => 'مخزون حقيقي',
					'text'  => 'حالة التوفر تُعرض من المخزون الفعلي لكل منتج.',
				),
				array(
					'icon'  => 'returns',
					'title' => 'سياسة استرجاع معلنة',
					'text'  => 'اقرأ سياسة الاسترجاع والاستبدال قبل الشراء من صفحة السياسات.',
				),
				array(
					'icon'  => 'shield',
					'title' => 'بياناتك محفوظة',
					'text'  => 'نستخدم بيانات الطلب لإتمام طلبك فقط كما توضح سياسة الخصوصية.',
				),
			),
			'footer_about'         => 'متجر إلكترونيات للسوق المصري: موبايلات ولابتوبات وسماعات وإكسسوارات.',
			'copyright'            => '',
			'swatches'             => array(
				'أزرق' => '#294f7e',
				'أسود' => '#252525',
				'أبيض' => '#f2f2f2',
				'أحمر' => '#b3261e',
				'أخضر' => '#2e7d4f',
				'ذهبي' => '#c9a227',
			),
		);
	}

	public static function empty_slide(): array {
		return array(
			'title'  => '',
			'text'   => '',
			'label'  => '',
			'url'    => '',
			'image'  => 0,
			'product'=> '',
		);
	}

	/**
	 * Whole configuration, defaults merged in.
	 */
	public static function all(): array {
		if ( null === self::$cache ) {
			$stored      = get_option( self::OPTION, array() );
			self::$cache = self::merge( self::defaults(), is_array( $stored ) ? $stored : array() );
		}
		return self::$cache;
	}

	/**
	 * Single value with dot notation ("social.facebook", "hero.0.title").
	 */
	public static function get( string $key, $fallback = null ) {
		$value = self::all();
		foreach ( explode( '.', $key ) as $part ) {
			if ( is_array( $value ) && array_key_exists( $part, $value ) ) {
				$value = $value[ $part ];
			} else {
				return $fallback;
			}
		}
		return $value;
	}

	/**
	 * Persist a (partial) configuration after sanitising it.
	 */
	public static function update( array $input ): array {
		$clean = self::sanitize( self::merge( self::all(), $input ) );
		update_option( self::OPTION, $clean, false );
		self::$cache = null;
		do_action( 'nabta_brand_updated', $clean );
		return $clean;
	}

	public static function reset(): void {
		update_option( self::OPTION, self::defaults(), false );
		self::$cache = null;
	}

	/**
	 * Recursive merge that keeps the defaults' shape (unknown keys are dropped).
	 */
	private static function merge( array $base, array $over ): array {
		foreach ( $base as $k => $v ) {
			if ( ! array_key_exists( $k, $over ) ) {
				continue;
			}
			if ( is_array( $v ) && is_array( $over[ $k ] ) && self::is_assoc( $v ) ) {
				$base[ $k ] = self::merge( $v, $over[ $k ] );
			} elseif ( is_array( $v ) && is_array( $over[ $k ] ) ) {
				// Numeric lists (hero, trust, whyus): take the override list, shaped by the first default item.
				$shape      = $v[0] ?? array();
				$base[ $k ] = array_values(
					array_map(
						static fn( $item ) => is_array( $shape ) && is_array( $item ) ? array_merge( $shape, array_intersect_key( $item, $shape ) ) : $item,
						$over[ $k ]
					)
				);
			} else {
				$base[ $k ] = $over[ $k ];
			}
		}
		// 'swatches' is a free map, keep whatever was given.
		if ( isset( $over['swatches'] ) && is_array( $over['swatches'] ) ) {
			$base['swatches'] = $over['swatches'];
		}
		return $base;
	}

	private static function is_assoc( array $a ): bool {
		return array_keys( $a ) !== range( 0, count( $a ) - 1 );
	}

	/**
	 * Sanitise every field by type.
	 */
	public static function sanitize( array $in ): array {
		$d   = self::defaults();
		$out = array();

		foreach ( array( 'name', 'tagline', 'announcement', 'demo_notice', 'footer_about', 'copyright', 'address', 'hours', 'contact_phone', 'whatsapp' ) as $k ) {
			$out[ $k ] = sanitize_text_field( (string) ( $in[ $k ] ?? $d[ $k ] ) );
		}
		$out['name']          = '' === $out['name'] ? $d['name'] : $out['name'];
		$out['contact_email'] = sanitize_email( (string) ( $in['contact_email'] ?? '' ) );
		$out['whatsapp']      = preg_replace( '/[^0-9+]/', '', $out['whatsapp'] );
		$out['logo_id']       = absint( $in['logo_id'] ?? 0 );

		foreach ( array( 'color_primary', 'color_primary_ink', 'color_accent', 'color_accent_ink' ) as $k ) {
			$c         = sanitize_hex_color( (string) ( $in[ $k ] ?? '' ) );
			$out[ $k ] = $c ? $c : $d[ $k ];
		}

		$out['social'] = array();
		foreach ( $d['social'] as $net => $unused ) {
			$out['social'][ $net ] = esc_url_raw( (string) ( $in['social'][ $net ] ?? '' ) );
		}

		foreach ( array( 'announcement_enabled', 'demo_mode', 'eg_only', 'coupons' ) as $k ) {
			$out[ $k ] = ! empty( $in[ $k ] ) && 'false' !== $in[ $k ] && '0' !== $in[ $k ];
		}
		$out['products_per_page'] = min( 48, max( 4, absint( $in['products_per_page'] ?? $d['products_per_page'] ) ) );

		$out['hero'] = array();
		foreach ( array_slice( (array) ( $in['hero'] ?? array() ), 0, 4 ) as $s ) {
			$s = is_array( $s ) ? $s : array();
			$out['hero'][] = array(
				'title'   => sanitize_text_field( (string) ( $s['title'] ?? '' ) ),
				'text'    => sanitize_textarea_field( (string) ( $s['text'] ?? '' ) ),
				'label'   => sanitize_text_field( (string) ( $s['label'] ?? '' ) ),
				'url'     => esc_url_raw( (string) ( $s['url'] ?? '' ) ),
				'image'   => absint( $s['image'] ?? 0 ),
				'product' => sanitize_title( (string) ( $s['product'] ?? '' ) ),
			);
		}
		while ( count( $out['hero'] ) < 3 ) {
			$out['hero'][] = self::empty_slide();
		}

		foreach ( array( 'trust' => 3, 'whyus' => 4 ) as $k => $max ) {
			$out[ $k ] = array();
			foreach ( array_slice( (array) ( $in[ $k ] ?? $d[ $k ] ), 0, $max ) as $t ) {
				$t = is_array( $t ) ? $t : array();
				$out[ $k ][] = array(
					'icon'  => sanitize_key( (string) ( $t['icon'] ?? 'check' ) ),
					'title' => sanitize_text_field( (string) ( $t['title'] ?? '' ) ),
					'text'  => sanitize_textarea_field( (string) ( $t['text'] ?? '' ) ),
				);
			}
		}

		$out['swatches'] = array();
		foreach ( (array) ( $in['swatches'] ?? $d['swatches'] ) as $label => $hex ) {
			$label = sanitize_text_field( (string) $label );
			$hex   = sanitize_hex_color( (string) $hex );
			if ( '' !== $label && $hex ) {
				$out['swatches'][ $label ] = $hex;
			}
		}
		return $out;
	}

	/**
	 * JSON export of the brand (no IDs that would not survive a clone except attachment IDs, which are mapped on import by file name).
	 */
	public static function export_json(): string {
		$data = self::all();
		$data['logo_file'] = $data['logo_id'] ? basename( (string) get_attached_file( $data['logo_id'] ) ) : '';
		foreach ( $data['hero'] as &$slide ) {
			$slide['image_file'] = $slide['image'] ? basename( (string) get_attached_file( $slide['image'] ) ) : '';
		}
		unset( $slide );
		return wp_json_encode( array( 'nabta_brand' => $data, 'exported' => gmdate( 'c' ), 'version' => NABTA_CORE_VERSION ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}

	/**
	 * Import a brand JSON (as produced by export_json). Attachment references are resolved by file name when possible.
	 */
	public static function import_json( string $json ): array|WP_Error {
		$decoded = json_decode( $json, true );
		if ( ! is_array( $decoded ) || empty( $decoded['nabta_brand'] ) || ! is_array( $decoded['nabta_brand'] ) ) {
			return new WP_Error( 'nabta_bad_json', __( 'The file is not a Nabta brand export.', 'nabta-core' ) );
		}
		$in = $decoded['nabta_brand'];
		if ( ! empty( $in['logo_file'] ) ) {
			$in['logo_id'] = self::attachment_by_filename( (string) $in['logo_file'] ) ?: absint( $in['logo_id'] ?? 0 );
		}
		foreach ( (array) ( $in['hero'] ?? array() ) as $i => $slide ) {
			if ( ! empty( $slide['image_file'] ) ) {
				$in['hero'][ $i ]['image'] = self::attachment_by_filename( (string) $slide['image_file'] ) ?: absint( $slide['image'] ?? 0 );
			}
		}
		return self::update( $in );
	}

	private static function attachment_by_filename( string $file ): int {
		global $wpdb;
		$id = $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1", '%' . $wpdb->esc_like( $file ) ) );
		return (int) $id;
	}

	/**
	 * CSS custom properties for the theme. Printed by the theme (presentation), computed here (data).
	 */
	public static function css_vars(): string {
		$b = self::all();
		$vars = array(
			'--brand-primary'     => $b['color_primary'],
			'--brand-primary-ink' => $b['color_primary_ink'],
			'--brand-accent'      => $b['color_accent'],
			'--brand-accent-ink'  => $b['color_accent_ink'],
			'--brand-primary-rgb' => implode( ' ', self::hex_to_rgb( $b['color_primary'] ) ),
			'--brand-accent-rgb'  => implode( ' ', self::hex_to_rgb( $b['color_accent'] ) ),
		);
		$css = '';
		foreach ( $vars as $k => $v ) {
			$css .= $k . ':' . $v . ';';
		}
		return ':root{' . $css . '}';
	}

	public static function hex_to_rgb( string $hex ): array {
		$hex = ltrim( $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
	}
}

/**
 * Template helper: nabta_brand('name') / nabta_brand('social.facebook').
 */
function nabta_brand( string $key, $fallback = null ) {
	return Nabta_Brand::get( $key, $fallback );
}
