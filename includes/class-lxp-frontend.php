<?php
/**
 * Front-end: shortcode, markup, assets.
 *
 * @package Logix_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LXP_Frontend {

	private static $instance = null;
	private static $count    = 0;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_shortcode( 'logix_portfolio', array( __CLASS__, 'shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	public static function layouts() {
		return array(
			'grid'     => __( 'Grid (cards with number)', 'logix-portfolio' ),
			'masonry'  => __( 'Masonry', 'logix-portfolio' ),
			'overlay'  => __( 'Overlay grid (text on image)', 'logix-portfolio' ),
			'list'     => __( 'List / Zig-zag (big image + description)', 'logix-portfolio' ),
			'carousel' => __( 'Carousel / Slider', 'logix-portfolio' ),
		);
	}

	/**
	 * CSS variables + fonts from the settings page.
	 */
	public static function global_css() {
		$s    = LXP_Settings::get();
		$vars = array(
			'--lxp-accent'      => $s['accent_color'],
			'--lxp-gap'         => absint( $s['gap'] ) . 'px',
			'--lxp-radius'      => absint( $s['radius'] ) . 'px',
			'--lxp-font-heading' => LXP_Settings::font_css( $s['heading_font'], $s['heading_custom'] ),
			'--lxp-font-body'   => LXP_Settings::font_css( $s['body_font'], $s['body_custom'] ),
			'--lxp-font-number' => LXP_Settings::font_css( $s['number_font'], $s['number_custom'] ),
		);
		$custom = array(
			'--lxp-bg'          => $s['bg_color'],
			'--lxp-card-bg'     => $s['card_bg'],
			'--lxp-text'        => $s['text_color'],
			'--lxp-muted'       => $s['muted_color'],
			'--lxp-border'      => $s['border_color'],
			'--lxp-badge-bg'    => $s['badge_bg'],
			'--lxp-badge-text'  => $s['badge_text'],
			'--lxp-popup-bg'    => $s['popup_bg'],
		);
		$css = '';
		foreach ( $vars as $k => $v ) {
			$css .= $k . ':' . $v . ';';
		}
		$custom_css = '';
		foreach ( $custom as $k => $v ) {
			$custom_css .= $k . ':' . $v . ';';
		}
		// Shared values, plus the colour pickers for the "Custom" scheme.
		return '.lxp-wrap,.lxp-modal{' . $css . '}.lxp-wrap.lxp-scheme-custom{' . $custom_css . '}';
	}

	public function register_assets() {
		wp_register_style( 'lxp-frontend', LXP_URL . 'assets/css/frontend.css', array(), LXP_VERSION );
		wp_add_inline_style( 'lxp-frontend', self::global_css() );
		wp_register_script( 'lxp-frontend', LXP_URL . 'assets/js/frontend.js', array(), LXP_VERSION, true );
		wp_localize_script(
			'lxp-frontend',
			'LXP_I18N',
			array(
				'close' => __( 'Close', 'logix-portfolio' ),
				'prev'  => __( 'Previous project', 'logix-portfolio' ),
				'next'  => __( 'Next project', 'logix-portfolio' ),
			)
		);

		// Google Fonts picked on the settings page.
		$families = array();
		$google   = LXP_Settings::google_fonts();
		foreach ( array( 'heading_font', 'body_font', 'number_font' ) as $k ) {
			$f = LXP_Settings::get( $k );
			if ( in_array( $f, $google, true ) ) {
				$families[ $f ] = 'family=' . str_replace( ' ', '+', $f ) . ( 'Bebas Neue' === $f ? '' : ':wght@400;500;600;700;800' );
			}
		}
		if ( $families ) {
			wp_register_style( 'lxp-fonts', 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		}

		// Load early (in <head>) when we know the page uses the portfolio.
		if ( is_singular() ) {
			$post = get_post();
			$uses = $post && ( has_shortcode( $post->post_content, 'logix_portfolio' ) || false !== strpos( (string) get_post_meta( $post->ID, '_elementor_data', true ), 'logix_portfolio' ) );
			if ( $uses ) {
				self::enqueue();
			}
		}
	}

	public static function enqueue() {
		if ( ! wp_style_is( 'lxp-frontend', 'registered' ) ) {
			self::instance()->register_assets();
		}
		wp_enqueue_style( 'lxp-frontend' );
		if ( wp_style_is( 'lxp-fonts', 'registered' ) ) {
			wp_enqueue_style( 'lxp-fonts' );
		}
		wp_enqueue_script( 'lxp-frontend' );
	}

	/**
	 * Card image URL: featured image, else bundled demo image.
	 */
	public static function image_url( $post_id, $size = 'large' ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( ! $url ) {
			$demo = get_post_meta( $post_id, '_lxp_demo_image', true );
			if ( $demo ) {
				$url = LXP_URL . 'assets/demo/' . rawurlencode( basename( $demo ) );
			}
		}
		return $url;
	}

	public static function popup_image_url( $post_id ) {
		$id = (int) get_post_meta( $post_id, '_lxp_popup_image', true );
		if ( $id ) {
			$url = wp_get_attachment_image_url( $id, 'full' );
			if ( $url ) {
				return $url;
			}
		}
		$url = get_the_post_thumbnail_url( $post_id, 'full' );
		return $url ? $url : self::image_url( $post_id );
	}

	private static function yes( $v ) {
		return in_array( strtolower( (string) $v ), array( '1', 'yes', 'true', 'on' ), true );
	}

	public static function shortcode( $atts ) {
		return self::render( (array) $atts );
	}

	/**
	 * Build the portfolio markup.
	 *
	 * @param array $atts Options (see settings page for the list).
	 */
	public static function render( $atts = array() ) {
		$s    = LXP_Settings::get();
		$atts = shortcode_atts(
			array(
				'layout'       => $s['layout'],
				'columns'      => $s['columns'],
				'limit'        => $s['limit'],
				'category'     => '',
				'filter'       => $s['show_filter'] ? 'yes' : 'no',
				'search'       => $s['show_search'] ? 'yes' : 'no',
				'numbers'      => $s['show_number'] ? 'yes' : 'no',
				'hover_scroll' => $s['hover_scroll'] ? 'yes' : 'no',
				'scheme'       => $s['scheme'],
				'transparent'  => $s['transparent'] ? 'yes' : 'no',
				'orderby'      => 'menu_order',
				'order'        => 'ASC',
				'accent'       => '',
				'bg'           => '',
				'text'         => '',
				'card_bg'      => '',
				'gap'          => '',
				'class'        => '',
			),
			$atts,
			'logix_portfolio'
		);

		self::enqueue();
		self::$count++;

		$layout  = array_key_exists( $atts['layout'], self::layouts() ) ? $atts['layout'] : 'grid';
		$columns = max( 1, min( 4, absint( $atts['columns'] ) ) );
		$orderby = in_array( $atts['orderby'], array( 'menu_order', 'date', 'title', 'rand' ), true ) ? $atts['orderby'] : 'menu_order';

		$args = array(
			'post_type'      => LXP_CPT,
			'post_status'    => 'publish',
			'posts_per_page' => intval( $atts['limit'] ) ? intval( $atts['limit'] ) : -1,
			'orderby'        => 'menu_order' === $orderby ? array( 'menu_order' => 'ASC', 'date' => 'DESC' ) : $orderby,
			'order'          => 'DESC' === strtoupper( $atts['order'] ) ? 'DESC' : 'ASC',
			'no_found_rows'  => true,
		);
		$cat_slugs = array_filter( array_map( 'sanitize_title', explode( ',', (string) $atts['category'] ) ) );
		if ( $cat_slugs ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => LXP_TAX,
					'field'    => 'slug',
					'terms'    => $cat_slugs,
				),
			);
		}

		$query = new WP_Query( $args );
		if ( ! $query->have_posts() ) {
			return '<div class="lxp-wrap lxp-none"><p class="lxp-empty">' . esc_html__( 'No portfolio items yet. Add some from Dashboard → Portfolio.', 'logix-portfolio' ) . '</p></div>';
		}

		// Inline overrides from shortcode attributes.
		$style = '--lxp-cols:' . $columns . ';';
		$map   = array(
			'accent'  => '--lxp-accent',
			'bg'      => '--lxp-bg',
			'text'    => '--lxp-text',
			'card_bg' => '--lxp-card-bg',
		);
		foreach ( $map as $att => $var ) {
			$c = sanitize_hex_color( $atts[ $att ] );
			if ( $c ) {
				$style .= $var . ':' . $c . ';';
			}
		}
		if ( '' !== $atts['gap'] ) {
			$style .= '--lxp-gap:' . absint( $atts['gap'] ) . 'px;';
		}

		// Categories present in this result set (for the tabs).
		$items = array();
		$terms = array();
		$i     = 0;
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid   = get_the_ID();
			$m     = LXP_Post_Type::meta( $pid );
			$cats  = get_the_terms( $pid, LXP_TAX );
			$cats  = ( $cats && ! is_wp_error( $cats ) ) ? $cats : array();
			foreach ( $cats as $t ) {
				$terms[ $t->slug ] = $t;
			}
			$cat_names = wp_list_pluck( $cats, 'name' );
			$content   = get_post_field( 'post_content', $pid );
			$excerpt   = has_excerpt( $pid ) ? get_the_excerpt( $pid ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $content ) ), 26 );

			$items[] = array(
				'id'        => $pid,
				'index'     => $i,
				'title'     => get_the_title( $pid ),
				'cats'      => wp_list_pluck( $cats, 'slug' ),
				'cat_names' => $cat_names,
				'badge'     => $m['badge'] ? $m['badge'] : ( $cat_names ? $cat_names[0] : '' ),
				'year'      => $m['year'],
				'client'    => $m['client'],
				'url'       => $m['url'],
				'button'    => $m['button_text'] ? $m['button_text'] : $s['button_text'],
				'image'     => self::image_url( $pid, 'large' ),
				'popup'     => self::popup_image_url( $pid ),
				'excerpt'   => $excerpt,
				'content'   => wpautop( wp_kses_post( do_blocks( $content ) ) ),
			);
			$i++;
		}
		wp_reset_postdata();

		$uid       = 'lxp-' . self::$count;
		$show_num  = self::yes( $atts['numbers'] );
		$scheme    = array_key_exists( $atts['scheme'], LXP_Settings::schemes() ) ? $atts['scheme'] : 'dark';
		$classes   = array( 'lxp-wrap', 'lxp-layout-' . $layout, 'lxp-cols-' . $columns, 'lxp-scheme-' . $scheme );
		if ( self::yes( $atts['transparent'] ) ) {
			$classes[] = 'lxp-transparent';
		}
		if ( ! $show_num ) {
			$classes[] = 'lxp-no-numbers';
		}
		if ( $atts['class'] ) {
			$classes[] = sanitize_html_class( $atts['class'] );
		}

		ob_start();
		?>
		<div id="<?php echo esc_attr( $uid ); ?>" class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( $style ); ?>" data-layout="<?php echo esc_attr( $layout ); ?>" data-hover-scroll="<?php echo self::yes( $atts['hover_scroll'] ) ? '1' : '0'; ?>">
			<?php if ( self::yes( $atts['filter'] ) || self::yes( $atts['search'] ) ) : ?>
				<div class="lxp-toolbar">
					<?php if ( self::yes( $atts['filter'] ) && count( $terms ) > 0 ) : ?>
						<div class="lxp-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Filter projects', 'logix-portfolio' ); ?>">
							<button type="button" class="lxp-tab is-active" data-filter="*" role="tab" aria-selected="true"><?php echo esc_html( $s['all_label'] ); ?></button>
							<?php foreach ( $terms as $t ) : ?>
								<button type="button" class="lxp-tab" data-filter="<?php echo esc_attr( $t->slug ); ?>" role="tab" aria-selected="false"><?php echo esc_html( $t->name ); ?></button>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<span></span>
					<?php endif; ?>
					<?php if ( self::yes( $atts['search'] ) ) : ?>
						<label class="lxp-search">
							<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M20 20l-3.6-3.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
							<span class="lxp-search-label"><?php esc_html_e( 'Search', 'logix-portfolio' ); ?></span>
							<input type="search" placeholder="<?php esc_attr_e( 'Title or category', 'logix-portfolio' ); ?>" aria-label="<?php esc_attr_e( 'Search projects', 'logix-portfolio' ); ?>" />
						</label>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( 'carousel' === $layout ) : ?>
				<div class="lxp-carousel-nav">
					<button type="button" class="lxp-cbtn lxp-cprev" aria-label="<?php esc_attr_e( 'Previous', 'logix-portfolio' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></button>
					<button type="button" class="lxp-cbtn lxp-cnext" aria-label="<?php esc_attr_e( 'Next', 'logix-portfolio' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></button>
				</div>
			<?php endif; ?>

			<div class="lxp-items">
				<?php foreach ( $items as $it ) : ?>
					<?php echo self::item_html( $it, $layout ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
				<?php endforeach; ?>
			</div>
			<p class="lxp-empty" hidden><?php esc_html_e( 'No projects match your search.', 'logix-portfolio' ); ?></p>
		</div>
		<?php
		return ob_get_clean();
	}

	private static function arrow_svg() {
		return '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/></svg>';
	}

	private static function item_html( $it, $layout ) {
		$num   = str_pad( (string) ( $it['index'] + 1 ), 2, '0', STR_PAD_LEFT );
		$sub   = array();
		if ( $it['cat_names'] ) {
			$sub[] = $it['cat_names'][0];
		}
		if ( $it['year'] ) {
			$sub[] = $it['year'];
		}
		$sub_text = implode( ' / ', $sub );
		$search   = strtolower( implode( ' ', array_merge( array( $it['title'], $it['badge'], $it['year'], $it['client'] ), $it['cat_names'] ) ) );
		$ar       = 'masonry' === $layout ? ' lxp-ar-' . ( $it['index'] % 5 ) : '';

		ob_start();
		?>
		<article class="lxp-item<?php echo esc_attr( $ar ); ?>" data-cats="<?php echo esc_attr( implode( ' ', $it['cats'] ) ); ?>" data-search="<?php echo esc_attr( $search ); ?>">
			<a class="lxp-card" href="#<?php echo esc_attr( 'project-' . $it['id'] ); ?>" aria-haspopup="dialog">
				<div class="lxp-media">
					<?php if ( $it['image'] ) : ?>
						<img src="<?php echo esc_url( $it['image'] ); ?>" alt="<?php echo esc_attr( $it['title'] ); ?>" loading="lazy" decoding="async" />
					<?php endif; ?>
					<?php if ( $it['badge'] ) : ?>
						<span class="lxp-badge"><?php echo esc_html( $it['badge'] ); ?></span>
					<?php endif; ?>
					<?php if ( 'overlay' === $layout ) : ?>
						<span class="lxp-shade" aria-hidden="true"></span>
					<?php endif; ?>
				</div>
				<div class="lxp-info">
					<span class="lxp-num"><?php echo esc_html( $num ); ?></span>
					<div class="lxp-text">
						<h3 class="lxp-title"><?php echo esc_html( $it['title'] ); ?></h3>
						<?php if ( $sub_text ) : ?>
							<span class="lxp-sub"><?php echo esc_html( $sub_text ); ?></span>
						<?php endif; ?>
						<?php if ( 'list' === $layout && $it['excerpt'] ) : ?>
							<p class="lxp-excerpt"><?php echo esc_html( $it['excerpt'] ); ?></p>
							<span class="lxp-more"><?php esc_html_e( 'View project', 'logix-portfolio' ); ?></span>
						<?php endif; ?>
					</div>
					<span class="lxp-arrow"><?php echo self::arrow_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</div>
			</a>

			<template class="lxp-detail">
				<div class="lxp-m-media">
					<?php if ( $it['popup'] ) : ?>
						<img src="<?php echo esc_url( $it['popup'] ); ?>" alt="<?php echo esc_attr( $it['title'] ); ?>" />
					<?php endif; ?>
				</div>
				<div class="lxp-m-body">
					<?php if ( $it['badge'] ) : ?>
						<span class="lxp-m-badge"><?php echo esc_html( $it['badge'] ); ?></span>
					<?php endif; ?>
					<div class="lxp-m-head">
						<span class="lxp-num"><?php echo esc_html( $num ); ?></span>
						<div>
							<h2 class="lxp-m-title"><?php echo esc_html( $it['title'] ); ?></h2>
							<?php if ( $sub_text ) : ?>
								<span class="lxp-sub"><?php echo esc_html( $sub_text ); ?></span>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( $it['client'] || count( $it['cat_names'] ) > 1 ) : ?>
						<dl class="lxp-m-facts">
							<?php if ( $it['client'] ) : ?>
								<div><dt><?php esc_html_e( 'Client', 'logix-portfolio' ); ?></dt><dd><?php echo esc_html( $it['client'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $it['cat_names'] ) : ?>
								<div><dt><?php esc_html_e( 'Services', 'logix-portfolio' ); ?></dt><dd><?php echo esc_html( implode( ', ', $it['cat_names'] ) ); ?></dd></div>
							<?php endif; ?>
						</dl>
					<?php endif; ?>
					<div class="lxp-m-desc"><?php echo $it['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses_post above. ?></div>
					<?php if ( $it['url'] ) : ?>
						<a class="lxp-m-btn" href="<?php echo esc_url( $it['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $it['button'] ); ?> <?php echo self::arrow_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php endif; ?>
				</div>
			</template>
		</article>
		<?php
		return ob_get_clean();
	}
}
