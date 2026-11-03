<?php
/**
 * Homepage and content shortcodes. They render semantic, theme-agnostic markup (classes nabta-*) from real data
 * and brand settings; the active theme styles them and may supply icons through the `nabta_icon_html` filter.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Shortcodes {

	/** @var int[] Product IDs already shown on this request (no card repeats across sections). */
	private static array $shown = array();

	public static function init(): void {
		add_shortcode( 'nabta_hero', array( __CLASS__, 'hero' ) );
		add_shortcode( 'nabta_categories', array( __CLASS__, 'categories' ) );
		add_shortcode( 'nabta_products', array( __CLASS__, 'products' ) );
		add_shortcode( 'nabta_trust', array( __CLASS__, 'trust' ) );
		add_shortcode( 'nabta_whyus', array( __CLASS__, 'whyus' ) );
		add_shortcode( 'nabta_faq', array( __CLASS__, 'faq' ) );
		add_shortcode( 'nabta_brands', array( __CLASS__, 'brands' ) );
		add_shortcode( 'nabta_banner', array( __CLASS__, 'banner' ) );
		add_shortcode( 'nabta_demo_notice', array( __CLASS__, 'demo_notice' ) );
		add_shortcode( 'nabta_quicklinks', array( __CLASS__, 'quicklinks' ) );
		add_shortcode( 'nabta_spotlight', array( __CLASS__, 'spotlight' ) );
	}

	/* ---------- helpers ---------- */

	public static function icon( string $name, array $args = array() ): string {
		return (string) apply_filters( 'nabta_icon_html', '', $name, $args );
	}

	private static function section_open( string $class, string $title = '', string $more_url = '', string $more_label = '', string $id = '' ): string {
		$html = '<section class="nabta-section ' . esc_attr( $class ) . '"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>';
		if ( '' !== $title ) {
			$html .= '<header class="nabta-section__head"><h2 class="nabta-section__title">' . esc_html( $title ) . '</h2>';
			if ( '' !== $more_url ) {
				$html .= '<a class="nabta-section__more" href="' . esc_url( $more_url ) . '">' . esc_html( $more_label ?: __( 'View all', 'nabta-core' ) ) . self::icon( 'arrow-end' ) . '</a>';
			}
			$html .= '</header>';
		}
		return $html;
	}

	private static function section_close(): string {
		return '</section>';
	}

	private static function product_by_slug( string $slug ): ?WC_Product {
		if ( '' === $slug ) {
			return null;
		}
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $post ) {
			$posts = get_posts( array( 'post_type' => 'product', 'name' => $slug, 'numberposts' => 1, 'post_status' => 'publish' ) );
			$post  = $posts[0] ?? null;
		}
		$product = $post ? wc_get_product( $post->ID ) : null;
		return $product instanceof WC_Product ? $product : null;
	}

	/**
	 * Products sorted by discount percentage (highest first), then by date.
	 *
	 * @return WC_Product[]
	 */
	private static function best_deals( int $limit, array $exclude = array() ): array {
		$ids = array_diff( array_map( 'intval', wc_get_product_ids_on_sale() ), $exclude );
		$out = array();
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( $p && $p->is_visible() && $p->is_purchasable() ) {
				$out[] = array( Nabta_Commerce::sale_percent( $p ) ?? 0, $p );
			}
		}
		usort( $out, static fn( $a, $b ) => $b[0] <=> $a[0] );
		return array_slice( array_column( $out, 1 ), 0, $limit );
	}

	/* ---------- [nabta_hero] ---------- */

	/**
	 * Hero band: a slider of promotional slides (settings) beside a side panel with one product.
	 * With no slides configured, the slides are built from the best real deals so nothing is invented.
	 */
	public static function hero( $atts = array() ): string {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '';
		}
		$a      = shortcode_atts( array( 'side' => 'auto', 'limit' => 3 ), $atts, 'nabta_hero' );
		$slides = array();
		foreach ( (array) nabta_brand( 'hero', array() ) as $s ) {
			if ( '' === $s['title'] && '' === $s['product'] ) {
				continue;
			}
			$product = self::product_by_slug( (string) $s['product'] );
			$slides[] = array(
				'title'   => '' !== $s['title'] ? $s['title'] : ( $product ? $product->get_name() : '' ),
				'text'    => '' !== $s['text'] ? $s['text'] : ( $product ? wp_strip_all_tags( $product->get_short_description() ) : '' ),
				'label'   => '' !== $s['label'] ? $s['label'] : __( 'Shop now', 'nabta-core' ),
				'url'     => '' !== $s['url'] ? $s['url'] : ( $product ? $product->get_permalink() : wc_get_page_permalink( 'shop' ) ),
				'image'   => $s['image'] ?: ( $product ? $product->get_image_id() : 0 ),
				'product' => $product,
			);
		}
		if ( ! $slides ) {
			foreach ( self::best_deals( (int) $a['limit'] ) as $product ) {
				$slides[] = array(
					'title'   => $product->get_name(),
					'text'    => wp_strip_all_tags( $product->get_short_description() ),
					'label'   => __( 'Shop now', 'nabta-core' ),
					'url'     => $product->get_permalink(),
					'image'   => $product->get_image_id(),
					'product' => $product,
				);
			}
		}
		if ( ! $slides ) {
			return '';
		}
		$slides = array_slice( $slides, 0, max( 1, (int) $a['limit'] ) );

		// Side panel product: explicit slug, or the newest product not already on a slide.
		$side = 'none' === $a['side'] ? null : self::product_by_slug( (string) $a['side'] );
		if ( ! $side && 'none' !== $a['side'] ) {
			$used = array_filter( array_map( static fn( $s ) => $s['product'] ? $s['product']->get_id() : 0, $slides ) );
			$list = wc_get_products( array( 'limit' => 1, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC', 'exclude' => $used, 'visibility' => 'catalog' ) );
			$side = $list[0] ?? null;
		}

		ob_start();
		?>
		<section class="nabta-hero" aria-label="<?php esc_attr_e( 'Featured offers', 'nabta-core' ); ?>">
			<div class="nabta-hero__main" data-nabta-slider data-count="<?php echo esc_attr( (string) count( $slides ) ); ?>">
				<div class="nabta-hero__track" role="group" aria-roledescription="carousel">
					<?php foreach ( $slides as $i => $s ) : ?>
						<?php $product = $s['product']; ?>
						<article class="nabta-hero__slide" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d / %d', $i + 1, count( $slides ) ) ); ?>" <?php echo $i ? 'aria-hidden="true"' : ''; ?>>
							<div class="nabta-hero__body">
								<?php echo 0 === $i ? '<h1 class="nabta-hero__title">' : '<h2 class="nabta-hero__title">'; ?><?php echo esc_html( $s['title'] ); ?><?php echo 0 === $i ? '</h1>' : '</h2>'; ?>
								<?php if ( '' !== $s['text'] ) : ?><p class="nabta-hero__text"><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
								<?php if ( $product ) : ?><p class="nabta-hero__price price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p><?php endif; ?>
								<?php if ( $product && $product->get_date_on_sale_to() ) : ?>
									<p class="nabta-hero__deadline"><?php echo esc_html( sprintf( __( 'Offer ends %s', 'nabta-core' ), wp_date( get_option( 'date_format' ), $product->get_date_on_sale_to()->getTimestamp() ) ) ); ?></p>
								<?php endif; ?>
								<a class="button button--primary nabta-hero__cta" href="<?php echo esc_url( $s['url'] ); ?>"><?php echo esc_html( $s['label'] ); ?><?php echo self::icon( 'arrow-end' ); ?></a>
							</div>
							<div class="nabta-hero__media">
								<?php if ( $product && $product->is_on_sale() && null !== Nabta_Commerce::sale_percent( $product ) ) : ?>
									<span class="nabta-hero__badge"><?php echo esc_html( sprintf( __( '%d%% off', 'nabta-core' ), Nabta_Commerce::sale_percent( $product ) ) ); ?></span>
								<?php endif; ?>
								<?php
								if ( $s['image'] ) {
									echo wp_get_attachment_image( (int) $s['image'], 'large', false, array( 'class' => 'nabta-hero__img', 'fetchpriority' => 0 === $i ? 'high' : 'auto', 'loading' => 0 === $i ? 'eager' : 'lazy', 'sizes' => '(min-width: 1024px) 560px, 100vw' ) );
								}
								?>
								<?php if ( $product && Nabta_Commerce::is_illustrative( $product ) ) : ?><span class="nabta-illustrative"><?php echo esc_html( Nabta_Commerce::illustrative_label( $product ) ); ?></span><?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<?php if ( count( $slides ) > 1 ) : ?>
					<div class="nabta-hero__controls">
						<button type="button" class="nabta-hero__arrow" data-slide="prev" aria-label="<?php esc_attr_e( 'Previous slide', 'nabta-core' ); ?>"><?php echo self::icon( 'chevron-start' ); ?></button>
						<ol class="nabta-hero__dots" aria-label="<?php esc_attr_e( 'Slides', 'nabta-core' ); ?>">
							<?php foreach ( $slides as $i => $s ) : ?>
								<li><button type="button" data-slide="<?php echo esc_attr( (string) $i ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'nabta-core' ), $i + 1 ) ); ?>" <?php echo 0 === $i ? 'aria-current="true"' : ''; ?>></button></li>
							<?php endforeach; ?>
						</ol>
						<button type="button" class="nabta-hero__arrow" data-slide="next" aria-label="<?php esc_attr_e( 'Next slide', 'nabta-core' ); ?>"><?php echo self::icon( 'chevron-end' ); ?></button>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $side ) : ?>
				<aside class="nabta-hero__side">
					<a class="nabta-hero__side-link" href="<?php echo esc_url( $side->get_permalink() ); ?>">
						<span class="nabta-hero__side-media"><?php echo $side->get_image( 'woocommerce_single', array( 'loading' => 'eager' ) ); ?></span>
						<span class="nabta-hero__side-title"><?php echo esc_html( $side->get_name() ); ?></span>
						<span class="nabta-hero__side-price price"><?php echo wp_kses_post( $side->get_price_html() ); ?></span>
						<span class="button button--ghost"><?php esc_html_e( 'View product', 'nabta-core' ); ?><?php echo self::icon( 'arrow-end' ); ?></span>
					</a>
				</aside>
			<?php endif; ?>
		</section>
		<?php
		return (string) ob_get_clean();
	}

	/* ---------- [nabta_categories] ---------- */

	public static function categories( $atts = array() ): string {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '';
		}
		$a     = shortcode_atts( array( 'title' => '', 'limit' => 8, 'parent' => 0 ), $atts, 'nabta_categories' );
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => (int) $a['parent'],
				'number'     => (int) $a['limit'],
				'orderby'    => 'menu_order',
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( ! $terms || is_wp_error( $terms ) ) {
			return '';
		}
		$icons = array( 'mobiles' => 'smartphone', 'laptops' => 'laptop', 'headphones' => 'headphones', 'accessories' => 'cable' );
		$html  = self::section_open( 'nabta-categories', (string) $a['title'] );
		$html .= '<ul class="nabta-cats">';
		foreach ( $terms as $t ) {
			$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
			$html .= '<li><a class="nabta-cat" href="' . esc_url( get_term_link( $t ) ) . '"><span class="nabta-cat__media">';
			$html .= $thumb ? wp_get_attachment_image( $thumb, 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : self::icon( $icons[ $t->slug ] ?? 'tag', array( 'size' => 32 ) );
			$html .= '</span><span class="nabta-cat__name">' . esc_html( $t->name ) . '</span>';
			/* translators: %d: number of products */
			$html .= '<span class="nabta-cat__count">' . esc_html( sprintf( _n( '%d product', '%d products', $t->count, 'nabta-core' ), $t->count ) ) . '</span></a></li>';
		}
		$html .= '</ul>' . self::section_close();
		return $html;
	}

	/* ---------- [nabta_products] ---------- */

	/** Runs the query for one section type; $link receives the default "view all" URL when it is still empty. */
	private static function query_products( array $a, array $args, int $limit, string &$link ): array {
		$products = array();
		switch ( $a['type'] ) {
			case 'sale':
				$products = self::best_deals( $limit, $args['exclude'] ?? array() );
				$link     = $link ?: add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) );
				break;
			case 'featured':
				$args['featured'] = true;
				$products         = wc_get_products( $args );
				break;
			case 'best':
				$args['orderby'] = 'popularity';
				$products        = wc_get_products( $args );
				$link            = $link ?: add_query_arg( 'orderby', 'popularity', wc_get_page_permalink( 'shop' ) );
				break;
			case 'category':
				$args['category'] = array( sanitize_title( $a['cat'] ) );
				$products         = wc_get_products( $args );
				$term             = get_term_by( 'slug', sanitize_title( $a['cat'] ), 'product_cat' );
				$link             = $link ?: ( $term ? get_term_link( $term ) : '' );
				break;
			case 'ids':
				$args['include'] = array_map( 'intval', explode( ',', $a['ids'] ) );
				$products        = wc_get_products( $args );
				break;
			default:
				$products = wc_get_products( $args );
				$link     = $link ?: add_query_arg( 'orderby', 'date', wc_get_page_permalink( 'shop' ) );
		}
		return array_values( array_filter( $products, static fn( $p ) => $p instanceof WC_Product ) );
	}

	/**
	 * type: sale | featured | new | best | category (with cat="slug") | ids (with ids="1,2").
	 */
	public static function products( $atts = array() ): string {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '';
		}
		$a = shortcode_atts(
			array( 'type' => 'new', 'limit' => 4, 'title' => '', 'cat' => '', 'ids' => '', 'link' => '', 'link_label' => '', 'cols' => 4, 'id' => '', 'dedupe' => 'yes' ),
			$atts,
			'nabta_products'
		);
		$limit = max( 1, (int) $a['limit'] );
		$args  = array( 'limit' => $limit, 'status' => 'publish', 'visibility' => 'catalog', 'orderby' => 'date', 'order' => 'DESC' );
		if ( 'yes' === $a['dedupe'] && self::$shown ) {
			$args['exclude'] = self::$shown;
		}
		$link     = $a['link'];
		$products = self::query_products( $a, $args, $limit, $link );
		// A section starved by de-duplication (a category whose products already appeared above) is backfilled with
		// products shown earlier instead of rendering a lonely card in a four-column grid.
		if ( count( $products ) < $limit && ! empty( $args['exclude'] ) ) {
			$args['exclude'] = array_map( static fn( WC_Product $p ) => $p->get_id(), $products );
			$args['limit']   = $limit - count( $products );
			$products        = array_merge( $products, self::query_products( $a, $args, $limit - count( $products ), $link ) );
		}
		if ( ! $products ) {
			return '';
		}
		foreach ( $products as $p ) {
			self::$shown[] = $p->get_id();
		}

		$html  = self::section_open( 'nabta-products nabta-products--' . sanitize_html_class( $a['type'] ), (string) $a['title'], (string) $link, (string) $a['link_label'], (string) $a['id'] );
		$html .= '<div class="woocommerce nabta-loop" data-count="' . count( $products ) . '">';
		ob_start();
		wc_set_loop_prop( 'columns', max( 1, (int) $a['cols'] ) );
		wc_set_loop_prop( 'name', 'nabta_products' );
		woocommerce_product_loop_start();
		foreach ( $products as $product ) {
			$GLOBALS['post'] = get_post( $product->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $GLOBALS['post'] );
			wc_get_template_part( 'content', 'product' );
		}
		woocommerce_product_loop_end();
		wp_reset_postdata();
		wc_reset_loop();
		$html .= ob_get_clean();
		$html .= '</div>' . self::section_close();
		return $html;
	}

	/* ---------- [nabta_spotlight] one-per-row sale spotlight (hero-geometry card) ---------- */

	public static function spotlight( $atts = array() ): string {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '';
		}
		$a       = shortcode_atts( array( 'product' => '', 'title' => '' ), $atts, 'nabta_spotlight' );
		$product = self::product_by_slug( (string) $a['product'] );
		if ( ! $product ) {
			foreach ( self::best_deals( 10 ) as $p ) {
				if ( $p->get_date_on_sale_to() ) {
					$product = $p;
					break;
				}
			}
		}
		if ( ! $product || ! $product->is_on_sale() ) {
			return '';
		}
		$pct      = Nabta_Commerce::sale_percent( $product );
		$ends     = $product->get_date_on_sale_to();
		$gallery  = $product->get_gallery_image_ids();
		$count    = 1 + count( $gallery );
		$html     = self::section_open( 'nabta-spotlight-section', (string) $a['title'] );
		$html    .= '<article class="nabta-spotlight" data-product="' . esc_attr( (string) $product->get_id() ) . '">';
		$html    .= '<div class="nabta-spotlight__band"><span class="nabta-spotlight__label">' . self::icon( 'percent' ) . esc_html( null !== $pct ? sprintf( __( '%d%% off', 'nabta-core' ), $pct ) : __( 'Sale', 'nabta-core' ) ) . '</span>';
		if ( $ends ) {
			$html .= '<time class="nabta-countdown" datetime="' . esc_attr( $ends->date( 'c' ) ) . '" data-nabta-countdown aria-label="' . esc_attr__( 'Time left on this offer', 'nabta-core' ) . '"><span data-unit="d">--</span><span data-unit="h">--</span><span data-unit="m">--</span><span data-unit="s">--</span></time>';
		}
		$html .= '</div>';
		$html .= '<a class="nabta-spotlight__media" href="' . esc_url( $product->get_permalink() ) . '" tabindex="-1" aria-hidden="true">' . $product->get_image( 'woocommerce_single', array( 'loading' => 'lazy' ) ) . '<span class="nabta-spotlight__counter">1 / ' . (int) $count . '</span></a>';
		$html .= '<div class="nabta-spotlight__body">';
		if ( Nabta_Commerce::is_illustrative( $product ) ) {
			$html .= '<span class="nabta-chip nabta-chip--soft">' . esc_html( Nabta_Commerce::illustrative_label( $product ) ) . '</span>';
		}
		$html .= '<h3 class="nabta-spotlight__title"><a href="' . esc_url( $product->get_permalink() ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
		$html .= '<div class="nabta-spotlight__foot"><div class="nabta-spotlight__price price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
		$html .= '<a href="' . esc_url( $product->add_to_cart_url() ) . '" data-quantity="1" class="button button--primary button--pill ' . ( $product->is_purchasable() && $product->is_in_stock() && $product->supports( 'ajax_add_to_cart' ) ? 'ajax_add_to_cart add_to_cart_button' : '' ) . '" data-product_id="' . esc_attr( (string) $product->get_id() ) . '" data-product_sku="' . esc_attr( $product->get_sku() ) . '" aria-label="' . esc_attr( $product->add_to_cart_description() ) . '" rel="nofollow">' . self::icon( 'cart' ) . esc_html( $product->add_to_cart_text() ) . '</a></div>';
		$html .= '</div></article>' . self::section_close();
		return $html;
	}

	/* ---------- [nabta_trust] / [nabta_whyus] ---------- */

	public static function trust( $atts = array() ): string {
		$tiles = array_filter( (array) nabta_brand( 'trust', array() ), static fn( $t ) => '' !== $t['title'] );
		if ( ! $tiles ) {
			return '';
		}
		$html = '<ul class="nabta-trust" aria-label="' . esc_attr__( 'Shopping facts', 'nabta-core' ) . '">';
		foreach ( $tiles as $t ) {
			$html .= '<li class="nabta-trust__item">' . self::icon( $t['icon'], array( 'size' => 28 ) ) . '<span class="nabta-trust__text"><strong>' . esc_html( $t['title'] ) . '</strong>' . ( '' !== $t['text'] ? '<span>' . esc_html( $t['text'] ) . '</span>' : '' ) . '</span></li>';
		}
		return $html . '</ul>';
	}

	public static function whyus( $atts = array() ): string {
		/* translators: %s: store name */
		$a     = shortcode_atts( array( 'title' => sprintf( __( 'Why %s?', 'nabta-core' ), nabta_brand( 'name' ) ) ), $atts, 'nabta_whyus' );
		$items = array_filter( (array) nabta_brand( 'whyus', array() ), static fn( $t ) => '' !== $t['title'] );
		if ( ! $items ) {
			return '';
		}
		$html = self::section_open( 'nabta-whyus', (string) $a['title'] ) . '<ul class="nabta-whyus__list">';
		foreach ( $items as $t ) {
			$html .= '<li class="nabta-whyus__item"><span class="nabta-whyus__icon">' . self::icon( $t['icon'], array( 'size' => 24 ) ) . '</span><h3 class="nabta-whyus__title">' . esc_html( $t['title'] ) . '</h3><p>' . esc_html( $t['text'] ) . '</p></li>';
		}
		return $html . '</ul>' . self::section_close();
	}

	/* ---------- [nabta_faq] ---------- */

	/**
	 * Pulls <details> items out of a page (default slug "faq") so the FAQ is edited in one place.
	 */
	public static function faq( $atts = array() ): string {
		$a    = shortcode_atts( array( 'page' => 'faq', 'limit' => 4, 'title' => __( 'Frequently asked questions', 'nabta-core' ), 'more' => 'yes' ), $atts, 'nabta_faq' );
		$page = get_page_by_path( sanitize_title( $a['page'] ) );
		if ( ! $page || 'publish' !== $page->post_status ) {
			return '';
		}
		if ( ! preg_match_all( '#<details\b[^>]*>.*?</details>#is', $page->post_content, $m ) ) {
			return '';
		}
		$items = array_slice( $m[0], 0, max( 1, (int) $a['limit'] ) );
		$html  = self::section_open( 'nabta-faq', (string) $a['title'], 'yes' === $a['more'] && count( $m[0] ) > count( $items ) ? get_permalink( $page ) : '', __( 'All questions', 'nabta-core' ) );
		$html .= '<div class="nabta-faq__list">' . implode( '', array_map( static fn( $d ) => str_replace( '<details', '<details name="nabta-faq-home"', $d ), $items ) ) . '</div>';
		return $html . self::section_close();
	}

	/* ---------- [nabta_brands] ---------- */

	public static function brands( $atts = array() ): string {
		if ( ! taxonomy_exists( 'product_brand' ) ) {
			return '';
		}
		$a     = shortcode_atts( array( 'title' => __( 'Brands', 'nabta-core' ), 'limit' => 12 ), $atts, 'nabta_brands' );
		$terms = get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => true, 'number' => (int) $a['limit'] ) );
		if ( ! $terms || is_wp_error( $terms ) ) {
			return '';
		}
		$html = self::section_open( 'nabta-brands', (string) $a['title'] ) . '<ul class="nabta-brands__list">';
		foreach ( $terms as $t ) {
			$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
			$html .= '<li><a class="nabta-brand" href="' . esc_url( get_term_link( $t ) ) . '">' . ( $thumb ? wp_get_attachment_image( $thumb, 'woocommerce_thumbnail', false, array( 'alt' => $t->name, 'loading' => 'lazy' ) ) : '<span class="nabta-brand__word">' . esc_html( $t->name ) . '</span>' ) . '</a></li>';
		}
		return $html . '</ul>' . self::section_close();
	}

	/* ---------- [nabta_banner] ---------- */

	public static function banner( $atts = array() ): string {
		$a = shortcode_atts( array( 'image' => 0, 'image_file' => '', 'title' => '', 'text' => '', 'label' => __( 'Shop now', 'nabta-core' ), 'url' => '', 'cat' => '', 'note' => '', 'tone' => 'primary' ), $atts, 'nabta_banner' );
		if ( '' === $a['title'] ) {
			return '';
		}
		if ( '' !== $a['image_file'] ) {
			global $wpdb;
			$a['image'] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1", '%' . $wpdb->esc_like( $a['image_file'] ) ) );
		}
		if ( '' !== $a['cat'] && '' === $a['url'] ) {
			$term     = get_term_by( 'slug', sanitize_title( $a['cat'] ), 'product_cat' );
			$a['url'] = $term ? get_term_link( $term ) : '';
		}
		$html  = '<section class="nabta-banner nabta-banner--' . sanitize_html_class( $a['tone'] ) . '">';
		$html .= '<div class="nabta-banner__body"><h2 class="nabta-banner__title">' . esc_html( $a['title'] ) . '</h2>';
		if ( '' !== $a['text'] ) {
			$html .= '<p class="nabta-banner__text">' . esc_html( $a['text'] ) . '</p>';
		}
		if ( '' !== $a['url'] ) {
			$html .= '<a class="button button--light" href="' . esc_url( $a['url'] ) . '">' . esc_html( $a['label'] ) . self::icon( 'arrow-end' ) . '</a>';
		}
		$html .= '</div>';
		if ( (int) $a['image'] ) {
			$html .= '<div class="nabta-banner__media">' . wp_get_attachment_image( (int) $a['image'], 'large', false, array( 'loading' => 'lazy', 'alt' => '' ) ) . ( '' !== $a['note'] ? '<span class="nabta-illustrative">' . esc_html( $a['note'] ) . '</span>' : '' ) . '</div>';
		}
		return $html . '</section>';
	}

	/* ---------- [nabta_demo_notice] / [nabta_quicklinks] ---------- */

	public static function demo_notice( $atts = array() ): string {
		if ( ! nabta_brand( 'demo_mode', false ) ) {
			return '';
		}
		return '<p class="nabta-demo-notice" role="note">' . self::icon( 'info' ) . esc_html( (string) nabta_brand( 'demo_notice' ) ) . '</p>';
	}

	public static function quicklinks( $atts = array() ): string {
		$links = array(
			'order-tracking' => array( __( 'Track your order', 'nabta-core' ), 'package' ),
			'contact'        => array( __( 'Contact us', 'nabta-core' ), 'phone' ),
			'faq'            => array( __( 'FAQ', 'nabta-core' ), 'help' ),
			'refund_returns' => array( __( 'Returns policy', 'nabta-core' ), 'returns' ),
		);
		$html = '<ul class="nabta-quicklinks">';
		$any  = false;
		foreach ( $links as $slug => [ $label, $icon ] ) {
			$page = get_page_by_path( $slug );
			if ( ! $page || 'publish' !== $page->post_status ) {
				continue;
			}
			$any  = true;
			$html .= '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . self::icon( $icon ) . '<span>' . esc_html( $label ) . '</span></a></li>';
		}
		return $any ? $html . '</ul>' : '';
	}
}
