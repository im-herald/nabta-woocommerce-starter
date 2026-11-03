<?php
/**
 * Translations: plugin text domain, TI WooCommerce Wishlist Arabic catalogue, and a short curated list of
 * WooCommerce strings whose official Arabic wording does not fit a retail storefront.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_I18n {

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'load_textdomain' ), 1 );
		add_filter( 'load_textdomain_mofile', array( __CLASS__, 'wishlist_mofile' ), 10, 2 );
		add_filter( 'gettext_woocommerce', array( __CLASS__, 'curated' ), 10, 3 );
		add_filter( 'gettext_with_context_woocommerce', array( __CLASS__, 'curated_context' ), 10, 4 );
		// TI WooCommerce Wishlist translates before `init` (its own bug); keep that one notice out of the debug log.
		add_filter(
			'doing_it_wrong_trigger_error',
			static function ( $trigger, $function_name, $message ) {
				if ( '_load_textdomain_just_in_time' === $function_name && false !== strpos( (string) $message, 'ti-woocommerce-wishlist' ) ) {
					return false;
				}
				return $trigger;
			},
			10,
			3
		);
	}

	public static function load_textdomain(): void {
		load_plugin_textdomain( 'nabta-core', false, dirname( plugin_basename( NABTA_CORE_FILE ) ) . '/languages' );
	}

	/**
	 * TI WooCommerce Wishlist ships no Arabic catalogue; point its domain at ours when the site locale is Arabic.
	 */
	public static function wishlist_mofile( $mofile, $domain ) {
		if ( 'ti-woocommerce-wishlist' !== $domain ) {
			return $mofile;
		}
		$locale = determine_locale();
		if ( 0 !== strpos( $locale, 'ar' ) ) {
			return $mofile;
		}
		$ours = NABTA_CORE_DIR . 'languages/ti-woocommerce-wishlist-ar.mo';
		return file_exists( $ours ) && ! file_exists( $mofile ) ? $ours : $mofile;
	}

	/**
	 * Curated overrides, applied only on the storefront and only for Arabic locales. Keep this list short:
	 * everything else comes from the official woocommerce-ar catalogue.
	 */
	private static function map(): array {
		static $map = null;
		if ( null === $map ) {
			$map = array(
				'Select options'                       => 'اختر الخيارات',
				'Add to cart'                          => 'أضف إلى السلة',
				'View cart'                            => 'عرض السلة',
				'Proceed to checkout'                  => 'إتمام الطلب',
				'Place order'                          => 'تأكيد الطلب',
				'Apply coupon'                         => 'تطبيق القسيمة',
				'Coupon code'                          => 'كود الخصم',
				'Coupon:'                              => 'قسيمة:',
				'Update cart'                          => 'تحديث السلة',
				'Your cart is currently empty.'        => 'سلتك فارغة حالياً.',
				'Return to shop'                       => 'العودة إلى المتجر',
				'Cart totals'                          => 'ملخص الطلب',
				'Subtotal'                             => 'المجموع الفرعي',
				'Shipping'                             => 'الشحن',
				'Total'                                => 'الإجمالي',
				'Billing details'                      => 'بيانات التوصيل',
				'Ship to a different address?'         => 'التوصيل إلى عنوان آخر؟',
				'Additional information'               => 'ملاحظات إضافية',
				'Your order'                           => 'طلبك',
				'Order notes'                          => 'ملاحظات الطلب',
				'Create an account?'                   => 'إنشاء حساب بهذه البيانات؟',
				'Returning customer?'                  => 'لديك حساب؟',
				'Click here to login'                  => 'سجّل الدخول',
				'Have a coupon?'                       => 'لديك قسيمة؟',
				'Click here to enter your code'        => 'أدخل الكود هنا',
				'Username or email address'            => 'البريد الإلكتروني أو اسم المستخدم',
				'Remember me'                          => 'تذكرني',
				'Lost your password?'                  => 'نسيت كلمة المرور؟',
				'Log in'                               => 'تسجيل الدخول',
				'Register'                             => 'إنشاء حساب',
				'Email address'                        => 'البريد الإلكتروني',
				'Password'                             => 'كلمة المرور',
				'Thank you. Your order has been received.' => 'شكراً لك، تم استلام طلبك.',
				'Related products'                     => 'منتجات مشابهة',
				'You may also like&hellip;'            => 'قد يعجبك أيضاً',
				'Description'                          => 'الوصف',
				'Reviews'                              => 'المراجعات',
				'Showing all %1$d results'              => 'عرض كل المنتجات (%1$d)',
				'Showing the single result'            => 'عرض منتج واحد',
				'No products were found matching your selection.' => 'لم نجد منتجات تطابق اختيارك.',
				'Search results: &ldquo;%s&rdquo;'      => 'نتائج البحث عن: «%s»',
				'Sort by popularity'                   => 'الأكثر طلباً',
				'Sort by average rating'               => 'الأعلى تقييماً',
				'Sort by latest'                       => 'الأحدث',
				'Sort by price: low to high'           => 'السعر: من الأقل للأعلى',
				'Sort by price: high to low'           => 'السعر: من الأعلى للأقل',
				'Default sorting'                      => 'الترتيب الافتراضي',
				'Quantity'                             => 'الكمية',
				'Remove this item'                     => 'حذف المنتج',
				'Dashboard'                            => 'لوحة الحساب',
				'Orders'                               => 'طلباتي',
				'Addresses'                            => 'عناويني',
				'Account details'                      => 'بيانات الحساب',
				'Log out'                              => 'تسجيل الخروج',
			);
		}
		return $map;
	}

	private static function active(): bool {
		return ! is_admin() && 0 === strpos( determine_locale(), 'ar' );
	}

	public static function curated( $translated, $text, $domain ) {
		if ( ! self::active() ) {
			return $translated;
		}
		$map = self::map();
		return $map[ $text ] ?? $translated;
	}

	public static function curated_context( $translated, $text, $context, $domain ) {
		if ( ! self::active() ) {
			return $translated;
		}
		if ( 'checkout-validation' === $context && 'Billing %s' === $text ) {
			return '%s';
		}
		if ( 'checkout-validation' === $context && 'Shipping %s' === $text ) {
			return '%s';
		}
		return $translated;
	}
}
