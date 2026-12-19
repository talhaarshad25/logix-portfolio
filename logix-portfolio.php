<?php
/**
 * Plugin Name:       Logix Portfolio Showcase
 * Plugin URI:        https://logixsols.com
 * Description:       Dynamic portfolio showcase with Grid, Masonry, List and Carousel layouts, category filter, search, popup preview, colour customizer and theme-font (VamTam / Elementor Global Fonts) support. Use shortcode [logix_portfolio] or the "Logix Portfolio" Elementor widget.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Talha Arshad
 * Author URI:        https://logixsols.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       logix-portfolio
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LXP_VERSION', '1.1.0' );
define( 'LXP_FILE', __FILE__ );
define( 'LXP_DIR', plugin_dir_path( __FILE__ ) );
define( 'LXP_URL', plugin_dir_url( __FILE__ ) );
define( 'LXP_CPT', 'lx_portfolio' );
define( 'LXP_TAX', 'lx_portfolio_cat' );

require_once LXP_DIR . 'includes/class-lxp-settings.php';
require_once LXP_DIR . 'includes/class-lxp-post-type.php';
require_once LXP_DIR . 'includes/class-lxp-frontend.php';
require_once LXP_DIR . 'includes/class-lxp-demo.php';

/**
 * Boot the plugin.
 */
function lxp_init() {
	LXP_Settings::instance();
	LXP_Post_Type::instance();
	LXP_Frontend::instance();
	LXP_Demo::instance();
}
add_action( 'plugins_loaded', 'lxp_init' );

/**
 * Elementor widget (only when Elementor is active).
 */
function lxp_register_elementor_widget( $widgets_manager ) {
	require_once LXP_DIR . 'includes/class-lxp-elementor-widget.php';
	$widgets_manager->register( new LXP_Elementor_Widget() );
}
add_action( 'elementor/widgets/register', 'lxp_register_elementor_widget' );

/**
 * Activation: register CPT, import demo items once, flush permalinks.
 */
function lxp_activate() {
	LXP_Post_Type::register();
	if ( ! get_option( 'lxp_demo_imported' ) ) {
		LXP_Demo::import();
	}
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'lxp_activate' );

function lxp_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'lxp_deactivate' );

/**
 * "Settings" link on the Plugins screen.
 */
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		$url = admin_url( 'edit.php?post_type=' . LXP_CPT . '&page=lxp-settings' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'logix-portfolio' ) . '</a>' );
		return $links;
	}
);
