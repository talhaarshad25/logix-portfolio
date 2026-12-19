<?php
/**
 * Settings page: colours, fonts, layout defaults.
 *
 * @package Logix_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LXP_Settings {

	const OPTION = 'lxp_settings';

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	/**
	 * Default values.
	 */
	public static function defaults() {
		return array(
			// Colour scheme: dark | light | custom.
			'scheme'        => 'dark',
			'transparent'   => 0,
			// Colours.
			'accent_color'  => '#e3262f',
			'bg_color'      => '#0e0e10',
			'card_bg'       => '#0e0e10',
			'text_color'    => '#ffffff',
			'muted_color'   => '#9b9ba4',
			'border_color'  => '#2a2a30',
			'badge_bg'      => '#141417',
			'badge_text'    => '#ffffff',
			'popup_bg'      => '#121215',
			// Fonts.
			'heading_font'  => 'theme_primary',
			'heading_custom' => '',
			'body_font'     => 'theme_text',
			'body_custom'   => '',
			'number_font'   => 'theme_primary',
			'number_custom' => '',
			// Layout defaults.
			'layout'        => 'grid',
			'columns'       => 3,
			'gap'           => 48,
			'radius'        => 2,
			'limit'         => -1,
			'show_filter'   => 1,
			'show_search'   => 1,
			'show_number'   => 1,
			'hover_scroll'  => 1,
			'all_label'     => 'All',
			'button_text'   => 'Visit Website',
		);
	}

	/**
	 * Merged settings.
	 */
	public static function get( $key = null ) {
		$opts = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		if ( null === $key ) {
			return $opts;
		}
		return isset( $opts[ $key ] ) ? $opts[ $key ] : null;
	}

	/**
	 * Ready-made colour schemes.
	 */
	public static function schemes() {
		return array(
			'dark'   => __( 'Dark (black background, white text)', 'logix-portfolio' ),
			'light'  => __( 'Light (white background, dark text)', 'logix-portfolio' ),
			'custom' => __( 'Custom (use the colour pickers below)', 'logix-portfolio' ),
		);
	}

	/**
	 * Font choices. "theme_*" map to Elementor Global Fonts, which VamTam
	 * themes use for their typography (Site Settings → Global Fonts).
	 */
	public static function font_choices() {
		return array(
			__( 'Theme fonts (VamTam / Elementor)', 'logix-portfolio' ) => array(
				'theme_primary'   => __( 'Theme – Primary (headings)', 'logix-portfolio' ),
				'theme_secondary' => __( 'Theme – Secondary', 'logix-portfolio' ),
				'theme_text'      => __( 'Theme – Text (body)', 'logix-portfolio' ),
				'theme_accent'    => __( 'Theme – Accent', 'logix-portfolio' ),
				'inherit'         => __( 'Inherit from page', 'logix-portfolio' ),
			),
			__( 'Google Fonts (loaded by plugin)', 'logix-portfolio' ) => array(
				'Inter'             => 'Inter',
				'Manrope'           => 'Manrope',
				'Poppins'           => 'Poppins',
				'DM Sans'           => 'DM Sans',
				'Plus Jakarta Sans' => 'Plus Jakarta Sans',
				'Space Grotesk'     => 'Space Grotesk',
				'Montserrat'        => 'Montserrat',
				'Roboto'            => 'Roboto',
				'Barlow Condensed'  => 'Barlow Condensed',
				'Oswald'            => 'Oswald',
				'Bebas Neue'        => 'Bebas Neue',
			),
			__( 'Other', 'logix-portfolio' )            => array(
				'custom' => __( 'Custom (type the font-family name)', 'logix-portfolio' ),
			),
		);
	}

	public static function google_fonts() {
		return array_keys( self::font_choices()[ __( 'Google Fonts (loaded by plugin)', 'logix-portfolio' ) ] );
	}

	/**
	 * Convert a font setting into a CSS font-family value.
	 */
	public static function font_css( $choice, $custom = '' ) {
		$fallback = 'inherit';
		switch ( $choice ) {
			case 'theme_primary':
				return 'var(--e-global-typography-primary-font-family, var(--vamtam-primary-font-font-family, inherit))';
			case 'theme_secondary':
				return 'var(--e-global-typography-secondary-font-family, var(--vamtam-primary-font-font-family, inherit))';
			case 'theme_text':
				return 'var(--e-global-typography-text-font-family, var(--vamtam-primary-font-font-family, inherit))';
			case 'theme_accent':
				return 'var(--e-global-typography-accent-font-family, var(--vamtam-primary-font-font-family, inherit))';
			case 'inherit':
				return 'inherit';
			case 'custom':
				$custom = trim( preg_replace( '/[^a-zA-Z0-9 \-_,\'"]/', '', (string) $custom ) );
				return $custom ? $custom . ', sans-serif' : $fallback;
			default:
				if ( in_array( $choice, self::google_fonts(), true ) ) {
					return "'" . $choice . "', sans-serif";
				}
				return $fallback;
		}
	}

	/* ------------------------------------------------------------------ */

	public function menu() {
		add_submenu_page(
			'edit.php?post_type=' . LXP_CPT,
			__( 'Portfolio Settings', 'logix-portfolio' ),
			__( 'Settings & Design', 'logix-portfolio' ),
			'manage_options',
			'lxp-settings',
			array( $this, 'render' )
		);
	}

	public function assets( $hook ) {
		if ( false === strpos( (string) $hook, 'lxp-settings' ) ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'lxp-admin', LXP_URL . 'assets/css/admin.css', array(), LXP_VERSION );
		wp_enqueue_script( 'lxp-admin', LXP_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), LXP_VERSION, true );
	}

	public function register() {
		register_setting(
			'lxp_settings_group',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	public function sanitize( $input ) {
		$d   = self::defaults();
		$out = array();
		$input = is_array( $input ) ? $input : array();

		foreach ( array( 'accent_color', 'bg_color', 'card_bg', 'text_color', 'muted_color', 'border_color', 'badge_bg', 'badge_text', 'popup_bg' ) as $k ) {
			$c         = isset( $input[ $k ] ) ? sanitize_hex_color( $input[ $k ] ) : '';
			$out[ $k ] = $c ? $c : $d[ $k ];
		}

		$valid_fonts = array();
		foreach ( self::font_choices() as $group ) {
			$valid_fonts = array_merge( $valid_fonts, array_keys( $group ) );
		}
		foreach ( array( 'heading', 'body', 'number' ) as $f ) {
			$v                       = isset( $input[ $f . '_font' ] ) ? (string) $input[ $f . '_font' ] : '';
			$out[ $f . '_font' ]     = in_array( $v, $valid_fonts, true ) ? $v : $d[ $f . '_font' ];
			$out[ $f . '_custom' ]   = isset( $input[ $f . '_custom' ] ) ? sanitize_text_field( $input[ $f . '_custom' ] ) : '';
		}

		$out['layout']  = isset( $input['layout'] ) && in_array( $input['layout'], array_keys( LXP_Frontend::layouts() ), true ) ? $input['layout'] : $d['layout'];
		$out['columns'] = isset( $input['columns'] ) ? max( 1, min( 4, absint( $input['columns'] ) ) ) : $d['columns'];
		$out['gap']     = isset( $input['gap'] ) ? min( 120, absint( $input['gap'] ) ) : $d['gap'];
		$out['radius']  = isset( $input['radius'] ) ? min( 40, absint( $input['radius'] ) ) : $d['radius'];
		$out['limit']   = isset( $input['limit'] ) ? intval( $input['limit'] ) : -1;
		if ( 0 === $out['limit'] ) {
			$out['limit'] = -1;
		}

		$out['scheme'] = isset( $input['scheme'] ) && in_array( $input['scheme'], array_keys( self::schemes() ), true ) ? $input['scheme'] : $d['scheme'];

		foreach ( array( 'transparent', 'show_filter', 'show_search', 'show_number', 'hover_scroll' ) as $k ) {
			$out[ $k ] = empty( $input[ $k ] ) ? 0 : 1;
		}
		$out['all_label']   = isset( $input['all_label'] ) && '' !== trim( $input['all_label'] ) ? sanitize_text_field( $input['all_label'] ) : $d['all_label'];
		$out['button_text'] = isset( $input['button_text'] ) && '' !== trim( $input['button_text'] ) ? sanitize_text_field( $input['button_text'] ) : $d['button_text'];

		return $out;
	}

	/* ---------- field helpers ---------- */

	private function color( $key, $label ) {
		$v = self::get( $key );
		printf(
			'<div class="lxp-field lxp-color"><label>%1$s</label><input type="text" class="lxp-color-picker" name="%2$s[%3$s]" value="%4$s" data-default-color="%5$s" /></div>',
			esc_html( $label ),
			esc_attr( self::OPTION ),
			esc_attr( $key ),
			esc_attr( $v ),
			esc_attr( self::defaults()[ $key ] )
		);
	}

	private function font( $key, $label ) {
		$v      = self::get( $key . '_font' );
		$custom = self::get( $key . '_custom' );
		echo '<div class="lxp-field"><label>' . esc_html( $label ) . '</label>';
		echo '<select class="lxp-font-select" name="' . esc_attr( self::OPTION ) . '[' . esc_attr( $key ) . '_font]">';
		foreach ( self::font_choices() as $group => $items ) {
			echo '<optgroup label="' . esc_attr( $group ) . '">';
			foreach ( $items as $val => $text ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $val ), selected( $v, $val, false ), esc_html( $text ) );
			}
			echo '</optgroup>';
		}
		echo '</select>';
		printf(
			'<input type="text" class="lxp-font-custom" placeholder="%s" name="%s[%s_custom]" value="%s" />',
			esc_attr__( 'e.g. Archivo, sans-serif', 'logix-portfolio' ),
			esc_attr( self::OPTION ),
			esc_attr( $key ),
			esc_attr( $custom )
		);
		echo '</div>';
	}

	private function checkbox( $key, $label ) {
		printf(
			'<label class="lxp-check"><input type="checkbox" name="%s[%s]" value="1" %s /> %s</label>',
			esc_attr( self::OPTION ),
			esc_attr( $key ),
			checked( 1, (int) self::get( $key ), false ),
			esc_html( $label )
		);
	}

	private function number( $key, $label, $min, $max ) {
		printf(
			'<div class="lxp-field"><label>%s</label><input type="number" min="%d" max="%d" name="%s[%s]" value="%s" /></div>',
			esc_html( $label ),
			(int) $min,
			(int) $max,
			esc_attr( self::OPTION ),
			esc_attr( $key ),
			esc_attr( self::get( $key ) )
		);
	}

	private function text( $key, $label ) {
		printf(
			'<div class="lxp-field"><label>%s</label><input type="text" name="%s[%s]" value="%s" /></div>',
			esc_html( $label ),
			esc_attr( self::OPTION ),
			esc_attr( $key ),
			esc_attr( self::get( $key ) )
		);
	}

	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$layouts = LXP_Frontend::layouts();
		?>
		<div class="wrap lxp-admin">
			<div class="lxp-admin-head">
				<h1><?php esc_html_e( 'Logix Portfolio – Settings & Design', 'logix-portfolio' ); ?></h1>
				<p><?php esc_html_e( 'by Talha Arshad · Logixsols.com', 'logix-portfolio' ); ?></p>
			</div>

			<?php if ( isset( $_GET['lxp_msg'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p>
					<?php
					$msg = sanitize_key( wp_unslash( $_GET['lxp_msg'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
					echo 'imported' === $msg ? esc_html__( 'Demo portfolio items imported.', 'logix-portfolio' ) : esc_html__( 'Demo portfolio items removed.', 'logix-portfolio' );
					?>
				</p></div>
			<?php endif; ?>

			<div class="lxp-grid-admin">
				<form method="post" action="options.php" class="lxp-card">
					<?php settings_fields( 'lxp_settings_group' ); ?>

					<h2><?php esc_html_e( 'Theme & Colours', 'logix-portfolio' ); ?></h2>
					<div class="lxp-row">
						<div class="lxp-field"><label><?php esc_html_e( 'Colour scheme', 'logix-portfolio' ); ?></label>
							<select class="lxp-scheme-select" name="<?php echo esc_attr( self::OPTION ); ?>[scheme]">
								<?php foreach ( self::schemes() as $k => $l ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>" <?php selected( self::get( 'scheme' ), $k ); ?>><?php echo esc_html( $l ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<?php $this->color( 'accent_color', __( 'Accent (numbers, active tab, buttons)', 'logix-portfolio' ) ); ?>
					</div>
					<div class="lxp-checks">
						<?php $this->checkbox( 'transparent', __( 'Transparent background (no background, no side padding – blends into your page / Elementor section)', 'logix-portfolio' ) ); ?>
					</div>
					<p class="description lxp-custom-note"><?php esc_html_e( 'Choose "Custom" to unlock all colour pickers.', 'logix-portfolio' ); ?></p>
					<div class="lxp-row lxp-custom-colors">
						<?php
						$this->color( 'bg_color', __( 'Section background', 'logix-portfolio' ) );
						$this->color( 'card_bg', __( 'Card background', 'logix-portfolio' ) );
						$this->color( 'text_color', __( 'Title / text', 'logix-portfolio' ) );
						$this->color( 'muted_color', __( 'Muted text (category / year)', 'logix-portfolio' ) );
						$this->color( 'border_color', __( 'Lines / borders', 'logix-portfolio' ) );
						$this->color( 'badge_bg', __( 'Badge background', 'logix-portfolio' ) );
						$this->color( 'badge_text', __( 'Badge text', 'logix-portfolio' ) );
						$this->color( 'popup_bg', __( 'Popup background', 'logix-portfolio' ) );
						?>
					</div>

					<h2><?php esc_html_e( 'Fonts', 'logix-portfolio' ); ?></h2>
					<p class="description">
						<?php esc_html_e( '"Theme" options use the Global Fonts of your VamTam theme (Elementor → Site Settings → Global Fonts), so the portfolio always matches the rest of the site. If you change the theme fonts, the portfolio follows automatically.', 'logix-portfolio' ); ?>
					</p>
					<div class="lxp-row">
						<?php
						$this->font( 'heading', __( 'Title font', 'logix-portfolio' ) );
						$this->font( 'body', __( 'Body / meta font', 'logix-portfolio' ) );
						$this->font( 'number', __( 'Big number font (01, 02…)', 'logix-portfolio' ) );
						?>
					</div>

					<h2><?php esc_html_e( 'Layout defaults', 'logix-portfolio' ); ?></h2>
					<div class="lxp-row">
						<div class="lxp-field"><label><?php esc_html_e( 'Layout', 'logix-portfolio' ); ?></label>
							<select name="<?php echo esc_attr( self::OPTION ); ?>[layout]">
								<?php foreach ( $layouts as $k => $l ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>" <?php selected( self::get( 'layout' ), $k ); ?>><?php echo esc_html( $l ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<?php
						$this->number( 'columns', __( 'Columns (1–4)', 'logix-portfolio' ), 1, 4 );
						$this->number( 'gap', __( 'Gap between items (px)', 'logix-portfolio' ), 0, 120 );
						$this->number( 'radius', __( 'Image corner radius (px)', 'logix-portfolio' ), 0, 40 );
						$this->number( 'limit', __( 'Items to show (-1 = all)', 'logix-portfolio' ), -1, 200 );
						$this->text( 'all_label', __( '"All" tab label', 'logix-portfolio' ) );
						$this->text( 'button_text', __( 'Popup button text', 'logix-portfolio' ) );
						?>
					</div>
					<div class="lxp-checks">
						<?php
						$this->checkbox( 'show_filter', __( 'Show category tabs', 'logix-portfolio' ) );
						$this->checkbox( 'show_search', __( 'Show search box', 'logix-portfolio' ) );
						$this->checkbox( 'show_number', __( 'Show big numbers (01, 02…)', 'logix-portfolio' ) );
						$this->checkbox( 'hover_scroll', __( 'Scroll long screenshots on hover', 'logix-portfolio' ) );
						?>
					</div>

					<?php submit_button(); ?>
				</form>

				<aside>
					<div class="lxp-card">
						<h2><?php esc_html_e( 'How to show the portfolio', 'logix-portfolio' ); ?></h2>
						<p><strong><?php esc_html_e( 'Elementor:', 'logix-portfolio' ); ?></strong> <?php esc_html_e( 'search for the "Logix Portfolio" widget and drag it onto the page.', 'logix-portfolio' ); ?></p>
						<p><strong><?php esc_html_e( 'Shortcode:', 'logix-portfolio' ); ?></strong></p>
						<code class="lxp-code">[logix_portfolio]</code>
						<code class="lxp-code">[logix_portfolio layout="masonry" columns="3"]</code>
						<code class="lxp-code">[logix_portfolio layout="grid" columns="2" category="websites" limit="6"]</code>
						<code class="lxp-code">[logix_portfolio layout="list"]</code>
						<code class="lxp-code">[logix_portfolio layout="carousel" columns="3"]</code>
						<code class="lxp-code">[logix_portfolio layout="overlay" columns="3" accent="#2b6cff"]</code>
						<code class="lxp-code">[logix_portfolio scheme="light" transparent="yes"]</code>
						<p class="description"><?php esc_html_e( 'Other attributes: scheme="dark|light|custom" transparent="yes|no" filter="yes|no" search="yes|no" numbers="yes|no" accent="#hex" bg="#hex" text="#hex" gap="32" orderby="menu_order|date|title" order="ASC|DESC"', 'logix-portfolio' ); ?></p>
						<p><strong><?php esc_html_e( 'Layouts:', 'logix-portfolio' ); ?></strong> <?php echo esc_html( implode( ', ', array_keys( $layouts ) ) ); ?></p>
					</div>

					<div class="lxp-card">
						<h2><?php esc_html_e( 'Demo content', 'logix-portfolio' ); ?></h2>
						<p><?php esc_html_e( 'Sample items are added on activation so you can see the design at once. Remove them when you add your own work.', 'logix-portfolio' ); ?></p>
						<p>
							<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lxp_demo_import' ), 'lxp_demo' ) ); ?>"><?php esc_html_e( 'Import demo items', 'logix-portfolio' ); ?></a>
							<a class="button button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lxp_demo_remove' ), 'lxp_demo' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Remove all demo portfolio items?', 'logix-portfolio' ) ); ?>');"><?php esc_html_e( 'Remove demo items', 'logix-portfolio' ); ?></a>
						</p>
					</div>
				</aside>
			</div>
		</div>
		<?php
	}
}
