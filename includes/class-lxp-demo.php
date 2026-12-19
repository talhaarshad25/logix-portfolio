<?php
/**
 * Demo content imported on activation (and from the settings page).
 *
 * @package Logix_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LXP_Demo {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_post_lxp_demo_import', array( $this, 'handle_import' ) );
		add_action( 'admin_post_lxp_demo_remove', array( $this, 'handle_remove' ) );
	}

	private static function categories() {
		return array(
			'websites'  => 'Websites',
			'ecommerce' => 'Ecommerce',
			'tools'     => 'Tools',
			'ui-design' => 'UI Design',
		);
	}

	private static function items() {
		$p = function ( $intro, $points, $outro ) {
			$html = '<p>' . $intro . '</p><h4>What we delivered</h4><ul>';
			foreach ( $points as $pt ) {
				$html .= '<li>' . $pt . '</li>';
			}
			return $html . '</ul><p>' . $outro . '</p>';
		};

		return array(
			array(
				'title'   => 'Apex Growth Agency',
				'cats'    => array( 'websites' ),
				'badge'   => 'Website',
				'year'    => '2023',
				'client'  => 'Apex Digital',
				'image'   => 'demo-1.svg',
				'excerpt' => 'A bold, conversion-focused website for a digital marketing agency, built around strategy, creative and performance.',
				'content' => $p(
					'Apex needed a website that feels as sharp as the campaigns they run. We designed a dark, high-contrast layout with confident typography and clear calls to action on every screen.',
					array( 'Brand-led UI design and art direction', 'Custom Elementor build with reusable sections', 'Service pages, case studies and lead forms', 'Speed optimisation – 95+ PageSpeed on mobile' ),
					'Within the first quarter after launch, inbound leads grew by 48%.'
				),
			),
			array(
				'title'   => 'Pura Baby Care',
				'cats'    => array( 'ecommerce' ),
				'badge'   => 'Website',
				'year'    => '2024',
				'client'  => 'Pura Naturals',
				'image'   => 'demo-2.svg',
				'excerpt' => 'A soft, playful WooCommerce store for a gentle baby-wipes brand, designed to build trust with new parents.',
				'content' => $p(
					'For Pura we created a calm, pastel shopping experience that puts product safety front and centre: certifications, ingredients and reviews are always one tap away.',
					array( 'WooCommerce store with subscriptions', 'Product storytelling sections and ingredient badges', 'One-page checkout and mobile-first cart', 'Email capture and loyalty integration' ),
					'Average order value went up 22% after the redesign.'
				),
			),
			array(
				'title'   => 'MockFrame Tool',
				'cats'    => array( 'tools' ),
				'badge'   => 'Website',
				'year'    => '2026',
				'client'  => 'In-house product',
				'image'   => 'demo-3.svg',
				'excerpt' => 'Paste a URL and get a beautiful device mockup in seconds – no design skills, no login, no watermarks.',
				'content' => $p(
					'MockFrame turns any live website into a portfolio-ready mockup. Users paste a link, choose a device and background, and export a screenshot instantly.',
					array( 'Product design and landing page', 'Screenshot engine and device frames', 'Custom backgrounds, vectors and animations', 'Free tier with zero sign-up' ),
					'Thousands of mockups are created every month.'
				),
			),
			array(
				'title'   => 'CloudCopy Dashboard',
				'cats'    => array( 'tools', 'ui-design' ),
				'badge'   => 'Still / UI',
				'year'    => '2025',
				'client'  => 'CloudCopy',
				'image'   => 'demo-4.svg',
				'excerpt' => 'A clean dashboard to copy and merge cloud-drive folders in bulk, with live progress and storage insights.',
				'content' => $p(
					'Moving thousands of files between drives should not be scary. We designed a dashboard that previews the folder tree, shows what will be copied and reports progress in real time.',
					array( 'UX research and user flows', 'Dark dashboard UI kit', 'Job queue and progress states', 'Responsive design for tablets' ),
					'Support tickets about failed copies dropped by 60%.'
				),
			),
			array(
				'title'   => 'MindBloom Therapy',
				'cats'    => array( 'websites', 'ui-design' ),
				'badge'   => 'Still / UI',
				'year'    => '2024',
				'client'  => 'MindBloom Clinic',
				'image'   => 'demo-5.svg',
				'excerpt' => 'A warm, calming website for a licensed mental-health specialist with online booking.',
				'content' => $p(
					'Mental health is a process, not a state. The design uses soft greys, rounded shapes and generous white space so visitors feel safe from the very first scroll.',
					array( 'Calm visual identity and illustrations', 'Online booking and intake forms', 'Blog and resources library', 'Accessibility (WCAG AA) review' ),
					'Online bookings now make up 70% of all appointments.'
				),
			),
			array(
				'title'   => 'Interio Workspace',
				'cats'    => array( 'websites' ),
				'badge'   => 'Still / UI',
				'year'    => '2025',
				'client'  => 'Interio Spaces',
				'image'   => 'demo-6.svg',
				'excerpt' => 'Modern website for a tech-driven office interior company, with project galleries and a quote form.',
				'content' => $p(
					'Interio designs offices that people actually want to work in. Their new website shows that with large photography, project galleries and a simple quote request.',
					array( 'Website design and development', 'Project gallery with before/after', 'Quote form with CRM integration', 'Local SEO setup' ),
					'Quote requests doubled within two months.'
				),
			),
			array(
				'title'   => 'FinEdge Wallet',
				'cats'    => array( 'ui-design' ),
				'badge'   => 'App UI',
				'year'    => '2025',
				'client'  => 'FinEdge',
				'image'   => 'demo-7.svg',
				'excerpt' => 'Mobile wallet and landing page for a fintech start-up – simple payments, budgets and cards.',
				'content' => $p(
					'FinEdge wanted banking that feels effortless. We designed the app screens and a matching landing page that explains the product in under a minute.',
					array( 'Mobile app UI (iOS & Android)', 'Design system and components', 'Marketing landing page', 'App-store screenshots' ),
					'The app reached 4.8★ in its first month.'
				),
			),
			array(
				'title'   => 'Urban Eats',
				'cats'    => array( 'ecommerce', 'websites' ),
				'badge'   => 'Website',
				'year'    => '2023',
				'client'  => 'Urban Eats Co.',
				'image'   => 'demo-8.svg',
				'excerpt' => 'Online ordering website for a fast-growing restaurant brand with three city locations.',
				'content' => $p(
					'Urban Eats needed online ordering that matched their energetic brand. We built a fast menu, smart upsells and location-based delivery.',
					array( 'Ordering website and menu builder', 'Location and delivery-zone logic', 'Deals and loyalty programme', 'Payment gateway integration' ),
					'Online orders grew 3× in six months.'
				),
			),
		);
	}

	/**
	 * Create demo categories + items.
	 */
	public static function import() {
		if ( ! taxonomy_exists( LXP_TAX ) ) {
			LXP_Post_Type::register();
		}

		$term_ids = array();
		foreach ( self::categories() as $slug => $name ) {
			$t = term_exists( $slug, LXP_TAX );
			if ( ! $t ) {
				$t = wp_insert_term( $name, LXP_TAX, array( 'slug' => $slug ) );
			}
			if ( ! is_wp_error( $t ) ) {
				$term_ids[ $slug ] = (int) $t['term_id'];
			}
		}

		$order = 0;
		foreach ( self::items() as $item ) {
			$order++;
			$existing = get_posts(
				array(
					'post_type'   => LXP_CPT,
					'post_status' => 'any',
					'title'       => $item['title'],
					'meta_key'    => '_lxp_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'fields'      => 'ids',
					'numberposts' => 1,
				)
			);
			if ( $existing ) {
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_type'    => LXP_CPT,
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_content' => $item['content'],
					'post_excerpt' => $item['excerpt'],
					'menu_order'   => $order,
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			update_post_meta( $id, '_lxp_demo', 1 );
			update_post_meta( $id, '_lxp_badge', $item['badge'] );
			update_post_meta( $id, '_lxp_year', $item['year'] );
			update_post_meta( $id, '_lxp_client', $item['client'] );
			update_post_meta( $id, '_lxp_url', 'https://logixsols.com' );
			update_post_meta( $id, '_lxp_demo_image', $item['image'] );

			$ids = array();
			foreach ( $item['cats'] as $c ) {
				if ( isset( $term_ids[ $c ] ) ) {
					$ids[] = $term_ids[ $c ];
				}
			}
			wp_set_object_terms( $id, $ids, LXP_TAX );
		}

		update_option( 'lxp_demo_imported', 1 );
	}

	public static function remove() {
		$ids = get_posts(
			array(
				'post_type'   => LXP_CPT,
				'post_status' => 'any',
				'meta_key'    => '_lxp_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'fields'      => 'ids',
				'numberposts' => -1,
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( $id, true );
		}
		// Remove demo categories that are now empty.
		foreach ( array_keys( self::categories() ) as $slug ) {
			$t = get_term_by( 'slug', $slug, LXP_TAX );
			if ( $t && 0 === (int) $t->count ) {
				wp_delete_term( $t->term_id, LXP_TAX );
			}
		}
	}

	private function guard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'logix-portfolio' ) );
		}
		check_admin_referer( 'lxp_demo' );
	}

	private function back( $msg ) {
		wp_safe_redirect( admin_url( 'edit.php?post_type=' . LXP_CPT . '&page=lxp-settings&lxp_msg=' . $msg ) );
		exit;
	}

	public function handle_import() {
		$this->guard();
		self::import();
		$this->back( 'imported' );
	}

	public function handle_remove() {
		$this->guard();
		self::remove();
		$this->back( 'removed' );
	}
}
