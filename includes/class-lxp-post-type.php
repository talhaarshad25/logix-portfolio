<?php
/**
 * Portfolio post type, category taxonomy and project details meta box.
 *
 * @package Logix_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LXP_Post_Type {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes', array( $this, 'meta_boxes' ) );
		add_action( 'save_post_' . LXP_CPT, array( $this, 'save' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
		add_filter( 'manage_' . LXP_CPT . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . LXP_CPT . '_posts_custom_column', array( $this, 'column_content' ), 10, 2 );
		add_filter( 'enter_title_here', array( $this, 'title_placeholder' ), 10, 2 );
	}

	public static function register() {
		register_post_type(
			LXP_CPT,
			array(
				'labels'        => array(
					'name'               => __( 'Portfolio', 'logix-portfolio' ),
					'singular_name'      => __( 'Portfolio Item', 'logix-portfolio' ),
					'menu_name'          => __( 'Portfolio', 'logix-portfolio' ),
					'add_new'            => __( 'Add Portfolio', 'logix-portfolio' ),
					'add_new_item'       => __( 'Add New Portfolio Item', 'logix-portfolio' ),
					'edit_item'          => __( 'Edit Portfolio Item', 'logix-portfolio' ),
					'new_item'           => __( 'New Portfolio Item', 'logix-portfolio' ),
					'view_item'          => __( 'View Portfolio Item', 'logix-portfolio' ),
					'all_items'          => __( 'All Portfolio', 'logix-portfolio' ),
					'search_items'       => __( 'Search Portfolio', 'logix-portfolio' ),
					'not_found'          => __( 'No portfolio items found.', 'logix-portfolio' ),
					'featured_image'     => __( 'Card image / Website screenshot', 'logix-portfolio' ),
					'set_featured_image' => __( 'Set screenshot', 'logix-portfolio' ),
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => false,
				'menu_icon'     => 'dashicons-portfolio',
				'menu_position' => 21,
				'rewrite'       => array( 'slug' => 'portfolio' ),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		);

		register_taxonomy(
			LXP_TAX,
			LXP_CPT,
			array(
				'labels'            => array(
					'name'          => __( 'Portfolio Categories', 'logix-portfolio' ),
					'singular_name' => __( 'Portfolio Category', 'logix-portfolio' ),
					'menu_name'     => __( 'Categories', 'logix-portfolio' ),
					'add_new_item'  => __( 'Add New Category', 'logix-portfolio' ),
				),
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'portfolio-category' ),
			)
		);
	}

	public function title_placeholder( $text, $post ) {
		return ( $post && LXP_CPT === $post->post_type ) ? __( 'Project name, e.g. Cenova Build', 'logix-portfolio' ) : $text;
	}

	public function admin_assets( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || LXP_CPT !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'lxp-admin', LXP_URL . 'assets/css/admin.css', array(), LXP_VERSION );
		wp_enqueue_script( 'lxp-admin', LXP_URL . 'assets/js/admin.js', array( 'jquery' ), LXP_VERSION, true );
	}

	public function meta_boxes() {
		add_meta_box( 'lxp_details', __( 'Project Details', 'logix-portfolio' ), array( $this, 'render_box' ), LXP_CPT, 'normal', 'high' );
	}

	public static function meta( $post_id ) {
		return array(
			'badge'       => get_post_meta( $post_id, '_lxp_badge', true ),
			'year'        => get_post_meta( $post_id, '_lxp_year', true ),
			'url'         => get_post_meta( $post_id, '_lxp_url', true ),
			'button_text' => get_post_meta( $post_id, '_lxp_button_text', true ),
			'client'      => get_post_meta( $post_id, '_lxp_client', true ),
			'popup_image' => (int) get_post_meta( $post_id, '_lxp_popup_image', true ),
			'demo_image'  => get_post_meta( $post_id, '_lxp_demo_image', true ),
		);
	}

	public function render_box( $post ) {
		wp_nonce_field( 'lxp_save_meta', 'lxp_meta_nonce' );
		$m       = self::meta( $post->ID );
		$img_url = $m['popup_image'] ? wp_get_attachment_image_url( $m['popup_image'], 'medium' ) : '';
		?>
		<div class="lxp-meta">
			<p class="lxp-meta-help">
				<?php esc_html_e( 'Title = project name. Main editor = popup description. Featured image = card image (a full-page website screenshot looks best).', 'logix-portfolio' ); ?>
			</p>
			<div class="lxp-meta-grid">
				<p>
					<label for="lxp_badge"><?php esc_html_e( 'Badge label (shown on image)', 'logix-portfolio' ); ?></label>
					<input type="text" id="lxp_badge" name="lxp_badge" value="<?php echo esc_attr( $m['badge'] ); ?>" placeholder="WEBSITE" />
				</p>
				<p>
					<label for="lxp_year"><?php esc_html_e( 'Year', 'logix-portfolio' ); ?></label>
					<input type="text" id="lxp_year" name="lxp_year" value="<?php echo esc_attr( $m['year'] ); ?>" placeholder="<?php echo esc_attr( gmdate( 'Y' ) ); ?>" />
				</p>
				<p>
					<label for="lxp_client"><?php esc_html_e( 'Client (optional)', 'logix-portfolio' ); ?></label>
					<input type="text" id="lxp_client" name="lxp_client" value="<?php echo esc_attr( $m['client'] ); ?>" />
				</p>
				<p>
					<label for="lxp_url"><?php esc_html_e( 'Live website URL', 'logix-portfolio' ); ?></label>
					<input type="url" id="lxp_url" name="lxp_url" value="<?php echo esc_attr( $m['url'] ); ?>" placeholder="https://" />
				</p>
				<p>
					<label for="lxp_button_text"><?php esc_html_e( 'Button text (optional)', 'logix-portfolio' ); ?></label>
					<input type="text" id="lxp_button_text" name="lxp_button_text" value="<?php echo esc_attr( $m['button_text'] ); ?>" placeholder="<?php echo esc_attr( LXP_Settings::get( 'button_text' ) ); ?>" />
				</p>
			</div>

			<div class="lxp-media-field">
				<label><?php esc_html_e( 'Popup image (optional – a long full-page screenshot). Empty = featured image is used.', 'logix-portfolio' ); ?></label>
				<input type="hidden" id="lxp_popup_image" name="lxp_popup_image" value="<?php echo esc_attr( $m['popup_image'] ); ?>" />
				<div class="lxp-media-preview"><?php echo $img_url ? '<img src="' . esc_url( $img_url ) . '" alt="" />' : ''; ?></div>
				<button type="button" class="button lxp-media-select"><?php esc_html_e( 'Select image', 'logix-portfolio' ); ?></button>
				<button type="button" class="button-link lxp-media-remove" <?php echo $img_url ? '' : 'style="display:none"'; ?>><?php esc_html_e( 'Remove', 'logix-portfolio' ); ?></button>
			</div>
		</div>
		<?php
	}

	public function save( $post_id, $post ) {
		if ( ! isset( $_POST['lxp_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lxp_meta_nonce'] ) ), 'lxp_save_meta' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$text_fields = array(
			'lxp_badge'       => '_lxp_badge',
			'lxp_year'        => '_lxp_year',
			'lxp_client'      => '_lxp_client',
			'lxp_button_text' => '_lxp_button_text',
		);
		foreach ( $text_fields as $field => $key ) {
			$val = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
			update_post_meta( $post_id, $key, $val );
		}
		$url = isset( $_POST['lxp_url'] ) ? esc_url_raw( wp_unslash( $_POST['lxp_url'] ) ) : '';
		update_post_meta( $post_id, '_lxp_url', $url );

		$img = isset( $_POST['lxp_popup_image'] ) ? absint( $_POST['lxp_popup_image'] ) : 0;
		update_post_meta( $post_id, '_lxp_popup_image', $img );

		// A real featured image replaces the bundled demo picture.
		if ( has_post_thumbnail( $post_id ) ) {
			delete_post_meta( $post_id, '_lxp_demo_image' );
		}
	}

	public function columns( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			if ( 'title' === $k ) {
				$new['lxp_thumb'] = __( 'Image', 'logix-portfolio' );
			}
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['lxp_year'] = __( 'Year', 'logix-portfolio' );
			}
		}
		return $new;
	}

	public function column_content( $col, $post_id ) {
		if ( 'lxp_thumb' === $col ) {
			$src = LXP_Frontend::image_url( $post_id, 'thumbnail' );
			if ( $src ) {
				echo '<img src="' . esc_url( $src ) . '" alt="" style="width:64px;height:44px;object-fit:cover;object-position:top;border-radius:3px" />';
			}
		} elseif ( 'lxp_year' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_lxp_year', true ) );
		}
	}
}
