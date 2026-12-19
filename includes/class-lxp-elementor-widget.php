<?php
/**
 * Elementor widget: "Logix Portfolio".
 * Fonts follow the plugin settings (theme Global Fonts by default). Each
 * Typography control can also pick any Elementor Global Font via its globe icon.
 *
 * @package Logix_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class LXP_Elementor_Widget extends Widget_Base {

	public function get_name() {
		return 'logix_portfolio';
	}

	public function get_title() {
		return __( 'Logix Portfolio', 'logix-portfolio' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'portfolio', 'projects', 'work', 'gallery', 'logix', 'masonry' );
	}

	public function get_style_depends() {
		LXP_Frontend::instance()->register_assets();
		return array( 'lxp-frontend' );
	}

	public function get_script_depends() {
		return array( 'lxp-frontend' );
	}

	protected function register_controls() {
		$s = LXP_Settings::get();

		/* ---------- Content ---------- */
		$this->start_controls_section( 'sec_content', array( 'label' => __( 'Portfolio', 'logix-portfolio' ) ) );

		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'logix-portfolio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $s['layout'],
				'options' => LXP_Frontend::layouts(),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'     => __( 'Columns', 'logix-portfolio' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => (string) $s['columns'],
				'options'   => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
				'condition' => array( 'layout!' => 'list' ),
			)
		);

		$terms   = get_terms( array( 'taxonomy' => LXP_TAX, 'hide_empty' => false ) );
		$options = array();
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$options[ $t->slug ] = $t->name;
			}
		}
		$this->add_control(
			'category',
			array(
				'label'       => __( 'Only these categories', 'logix-portfolio' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $options,
				'label_block' => true,
				'description' => __( 'Leave empty to show all.', 'logix-portfolio' ),
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Number of items (-1 = all)', 'logix-portfolio' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => -1,
				'min'     => -1,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Order by', 'logix-portfolio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'menu_order',
				'options' => array(
					'menu_order' => __( 'Custom order (Order field)', 'logix-portfolio' ),
					'date'       => __( 'Date', 'logix-portfolio' ),
					'title'      => __( 'Title', 'logix-portfolio' ),
					'rand'       => __( 'Random', 'logix-portfolio' ),
				),
			)
		);
		$this->add_control(
			'order',
			array(
				'label'   => __( 'Order', 'logix-portfolio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => array( 'ASC' => 'ASC', 'DESC' => 'DESC' ),
			)
		);

		foreach ( array(
			'filter'       => array( __( 'Category tabs', 'logix-portfolio' ), $s['show_filter'] ),
			'search'       => array( __( 'Search box', 'logix-portfolio' ), $s['show_search'] ),
			'numbers'      => array( __( 'Big numbers (01, 02…)', 'logix-portfolio' ), $s['show_number'] ),
			'hover_scroll' => array( __( 'Scroll long screenshots on hover', 'logix-portfolio' ), $s['hover_scroll'] ),
		) as $key => $cfg ) {
			$this->add_control(
				$key,
				array(
					'label'        => $cfg[0],
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => $cfg[1] ? 'yes' : '',
				)
			);
		}

		$this->end_controls_section();

		/* ---------- Style: colours & spacing ---------- */
		$this->start_controls_section(
			'sec_colors',
			array(
				'label' => __( 'Colours & Spacing', 'logix-portfolio' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'scheme',
			array(
				'label'   => __( 'Colour scheme', 'logix-portfolio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $s['scheme'],
				'options' => LXP_Settings::schemes(),
			)
		);
		$this->add_control(
			'transparent',
			array(
				'label'        => __( 'Transparent background', 'logix-portfolio' ),
				'description'  => __( 'No background and no side padding – uses your Elementor section background.', 'logix-portfolio' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => $s['transparent'] ? 'yes' : '',
			)
		);
		$this->add_control(
			'colors_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Optional: any colour below overrides the scheme.', 'logix-portfolio' ),
				'content_classes' => 'elementor-descriptor',
				'separator'       => 'before',
			)
		);

		$colors = array(
			'accent'     => array( __( 'Accent colour', 'logix-portfolio' ), '--lxp-accent' ),
			'bg'         => array( __( 'Section background', 'logix-portfolio' ), '--lxp-bg' ),
			'card_bg'    => array( __( 'Card background', 'logix-portfolio' ), '--lxp-card-bg' ),
			'text'       => array( __( 'Title / text', 'logix-portfolio' ), '--lxp-text' ),
			'muted'      => array( __( 'Muted text', 'logix-portfolio' ), '--lxp-muted' ),
			'border'     => array( __( 'Lines / borders', 'logix-portfolio' ), '--lxp-border' ),
			'badge_bg'   => array( __( 'Badge background', 'logix-portfolio' ), '--lxp-badge-bg' ),
			'badge_text' => array( __( 'Badge text', 'logix-portfolio' ), '--lxp-badge-text' ),
			'popup_bg'   => array( __( 'Popup background', 'logix-portfolio' ), '--lxp-popup-bg' ),
		);
		foreach ( $colors as $key => $cfg ) {
			$this->add_control(
				'c_' . $key,
				array(
					'label'     => $cfg[0],
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}} .lxp-wrap' => $cfg[1] . ': {{VALUE}};' ),
				)
			);
		}

		$this->add_control(
			'gap',
			array(
				'label'      => __( 'Gap', 'logix-portfolio' ),
				'type'       => Controls_Manager::SLIDER,
				'separator'  => 'before',
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array( '{{WRAPPER}} .lxp-wrap' => '--lxp-gap: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'radius',
			array(
				'label'      => __( 'Image radius', 'logix-portfolio' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array( '{{WRAPPER}} .lxp-wrap' => '--lxp-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'padding',
			array(
				'label'      => __( 'Section padding', 'logix-portfolio' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .lxp-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- Style: typography (theme Global Fonts by default) ---------- */
		$this->start_controls_section(
			'sec_typo',
			array(
				'label' => __( 'Typography', 'logix-portfolio' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'typo_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Leave empty to use the fonts from Portfolio → Settings & Design (theme fonts by default). Click the globe icon to pick one of your VamTam / Elementor Global Fonts.', 'logix-portfolio' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$typo = array(
			'title' => array( __( 'Title', 'logix-portfolio' ), '{{WRAPPER}} .lxp-wrap .lxp-title' ),
			'num'   => array( __( 'Number', 'logix-portfolio' ), '{{WRAPPER}} .lxp-wrap .lxp-num' ),
			'sub'   => array( __( 'Category / year', 'logix-portfolio' ), '{{WRAPPER}} .lxp-wrap .lxp-sub' ),
			'tabs'  => array( __( 'Tabs', 'logix-portfolio' ), '{{WRAPPER}} .lxp-wrap .lxp-tab' ),
			'badge' => array( __( 'Badge', 'logix-portfolio' ), '{{WRAPPER}} .lxp-wrap .lxp-badge' ),
		);
		foreach ( $typo as $key => $cfg ) {
			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'typo_' . $key,
					'label'    => $cfg[0],
					'selector' => $cfg[1],
				)
			);
		}

		$this->end_controls_section();
	}

	protected function render() {
		$st   = $this->get_settings_for_display();
		$atts = array(
			'layout'       => $st['layout'],
			'columns'      => isset( $st['columns'] ) ? $st['columns'] : 3,
			'limit'        => isset( $st['limit'] ) && '' !== $st['limit'] ? $st['limit'] : -1,
			'category'     => ! empty( $st['category'] ) ? implode( ',', (array) $st['category'] ) : '',
			'orderby'      => $st['orderby'],
			'order'        => $st['order'],
			'filter'       => 'yes' === $st['filter'] ? 'yes' : 'no',
			'search'       => 'yes' === $st['search'] ? 'yes' : 'no',
			'numbers'      => 'yes' === $st['numbers'] ? 'yes' : 'no',
			'hover_scroll' => 'yes' === $st['hover_scroll'] ? 'yes' : 'no',
			'scheme'       => isset( $st['scheme'] ) ? $st['scheme'] : 'dark',
			'transparent'  => isset( $st['transparent'] ) && 'yes' === $st['transparent'] ? 'yes' : 'no',
		);
		echo LXP_Frontend::render( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
	}
}
