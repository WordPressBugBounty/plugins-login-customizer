<?php
/**
 * Customizer controls for Fields Section
 *
 * @package 	    LoginCustomizer
 * @author 			WPBrigade
 * @copyright 		Copyright (c) 2021, WPBrigade
 * @link 			https://loginpress.pro/
 * @license			https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * @since 2.2.0
 * @version 2.2.0
 *
 */
namespace LoginCustomizer\Customizer\Panel\Sections;

defined( 'ABSPATH' ) || exit;

use LoginCustomizer\Customizer\Panel\Controls\Padding;
use LoginCustomizer\Customizer\Panel\Controls\Toggle;
use LoginCustomizer\Customizer\Panel\Controls\Range_Slider;

/**
 * Fields Section in customizer
 *
 * @version 2.6.0
 */
class Fields{

	public function __construct( $wp_customize ) {

		$wp_customize->add_section(
			'logincust_field_section',
			array(
				'priority' => 25,
				'title' => __( 'Fields', 'login-customizer' ),
				'panel'  => 'logincust_panel',
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_remember_me]',
			array(
				'default' => false,
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'absint',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Toggle(
				$wp_customize,
				'login_customizer_options[logincust_field_remember_me]',
				array(
					'label' => __( 'Disable Remember Me?', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 5,
					'settings' => 'login_customizer_options[logincust_field_remember_me]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_width]',
			array(
				'default' => '100%',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'logincust_sanitize_css_value',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Range_Slider(
				$wp_customize,
				'login_customizer_options[logincust_field_width]',
				array(
					'label' => __( 'Width', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 10,
					'settings' => 'login_customizer_options[logincust_field_width]',
					'choices' => array(
						'percent' => true,
					),
					'input_attrs' => array(
						'min'    => 0,
						'max'    => 1000,
						'step'   => 1,
					),
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_font_size]',
			array(
				'default' => '16px',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'logincust_sanitize_css_value',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Range_Slider(
				$wp_customize,
				'login_customizer_options[logincust_field_font_size]',
				array(
					'label' => __( 'Font Size', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 15,
					'settings' => 'login_customizer_options[logincust_field_font_size]',
					'choices' => array(
						'percent' => false,
					),
					'input_attrs' => array(
						'min'    => 0,
						'max'    => 100,
						'step'   => 1,
					),
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_border_width]',
			array(
				'default' => '1px',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'logincust_sanitize_css_value',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Range_Slider(
				$wp_customize,
				'login_customizer_options[logincust_field_border_width]',
				array(
					'label' => __( 'Border Width', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 20,
					'settings' => 'login_customizer_options[logincust_field_border_width]',
					'choices' => array(
						'percent' => false,
					),
					'input_attrs' => array(
						'min'    => 0,
						'max'    => 10,
						'step'   => 1,
					),
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_border_color]',
			array(
				'default' => '#8C8F94',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new \WP_Customize_Color_Control(
				$wp_customize,
				'login_customizer_options[logincust_field_border_color]',
				array(
					'label' => __( 'Border Color', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 25,
					'settings' => 'login_customizer_options[logincust_field_border_color]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_radius]',
			array(
				'default' => '2px',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'logincust_sanitize_css_value',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Range_Slider(
				$wp_customize,
				'login_customizer_options[logincust_field_radius]',
				array(
					'label' => __( 'Radius', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 30,
					'settings' => 'login_customizer_options[logincust_field_radius]',
					'choices' => array(
						'percent' => false,
					),
					'input_attrs' => array(
						'min'    => 0,
						'max'    => 100,
						'step'   => 1,
					),
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_box_shadow]',
			array(
				'default' => false,
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'absint',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Toggle(
				$wp_customize,
				'login_customizer_options[logincust_field_box_shadow]',
				array(
					'label' => __( 'Disable Box Shadow?', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 35,
					'settings' => 'login_customizer_options[logincust_field_box_shadow]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_margin]',
			array(
				'default' => '0px 6px 16px 0px',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'logincust_sanitize_css_value',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Padding(
				$wp_customize,
				'login_customizer_options[logincust_field_margin]',
				array(
					'label' => __( 'Margin (px)', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 35,
					'settings' => 'login_customizer_options[logincust_field_margin]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_padding]',
			array(
				'default' => '3px 5px 3px 5px',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'logincust_sanitize_css_value',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Padding(
				$wp_customize,
				'login_customizer_options[logincust_field_padding]',
				array(
					'label' => __( 'Padding (px)', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 40,
					'settings' => 'login_customizer_options[logincust_field_padding]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_bg]',
			array(
				'default' => '#FFF',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new \WP_Customize_Color_Control(
				$wp_customize,
				'login_customizer_options[logincust_field_bg]',
				array(
					'label' => __( 'Background', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 45,
					'settings' => 'login_customizer_options[logincust_field_bg]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_color]',
			array(
				'default' => '#1E1E1E',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new \WP_Customize_Color_Control(
				$wp_customize,
				'login_customizer_options[logincust_field_color]',
				array(
					'label' => __( 'Text Color', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 50,
					'settings' => 'login_customizer_options[logincust_field_color]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_label]',
			array(
				'default' => '#3C434A',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new \WP_Customize_Color_Control(
				$wp_customize,
				'login_customizer_options[logincust_field_label]',
				array(
					'label' => __( 'Label Color', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 55,
					'settings' => 'login_customizer_options[logincust_field_label]',
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_field_label_font_size]',
			array(
				'default' => '14px',
				'type' => 'option',
				'capability' => 'edit_theme_options',
				'sanitize_callback' => 'logincust_sanitize_css_value',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Range_Slider(
				$wp_customize,
				'login_customizer_options[logincust_field_label_font_size]',
				array(
					'label' => __( 'Label Font Size', 'login-customizer' ),
					'section' => 'logincust_field_section',
					'priority' => 60,
					'settings' => 'login_customizer_options[logincust_field_label_font_size]',
					'choices' => array(
						'percent' => false,
					),
					'input_attrs' => array(
						'min'    => 0,
						'max'    => 100,
						'step'   => 1,
					),
				)
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_uname_email_login]',
			array(
				'default'           => '',
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'login_customizer_options[logincust_uname_email_login]',
			array(
				'label'       => __( 'Username or Email Field', 'login-customizer' ),
				'description' => __( 'Placeholder for Username or Email field on Login/Lost Password forms', 'login-customizer' ),
				'section'     => 'logincust_field_section',
				'priority'    => 65,
				'settings'    => 'login_customizer_options[logincust_uname_email_login]',
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_uname_register]',
			array(
				'default'           => '',
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'login_customizer_options[logincust_uname_register]',
			array(
				'label'       => __( 'Username Field', 'login-customizer' ),
				'description' => __( 'Placeholder for Username field on Register form', 'login-customizer' ),
				'section'     => 'logincust_field_section',
				'priority'    => 75,
				'settings'    => 'login_customizer_options[logincust_uname_register]',
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_email_reg]',
			array(
				'default'           => '',
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'login_customizer_options[logincust_email_reg]',
			array(
				'label'       => __( 'Email Field', 'login-customizer' ),
				'description' => __( 'Placeholder for Email field on Register form', 'login-customizer' ),
				'section'     => 'logincust_field_section',
				'priority'    => 80,
				'settings'    => 'login_customizer_options[logincust_email_reg]',
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_pass_reg_login]',
			array(
				'default'           => '',
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'login_customizer_options[logincust_pass_reg_login]',
			array(
				'label'       => __( 'Password Field', 'login-customizer' ),
				'description' => __( 'Placeholder for Password field on Login/Register/Lost Password forms', 'login-customizer' ),
				'section'     => 'logincust_field_section',
				'priority'    => 85,
				'settings'    => 'login_customizer_options[logincust_pass_reg_login]',
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_reg_confirm_pass]',
			array(
				'default'           => '',
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'login_customizer_options[logincust_reg_confirm_pass]',
			array(
				'label'       => __( 'Confirm Password Field', 'login-customizer' ),
				'description' => __( 'Placeholder for Confirm Password field on Register form', 'login-customizer' ),
				'section'     => 'logincust_field_section',
				'priority'    => 90,
				'settings'    => 'login_customizer_options[logincust_reg_confirm_pass]',
			)
		);

		$wp_customize->add_setting(
			'login_customizer_options[logincust_hide_placeholder]',
			array(
				'default'           => false,
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'absint',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Toggle(
				$wp_customize,
				'login_customizer_options[logincust_hide_placeholder]',
				array(
					'label'       => __( 'Hide Labels:', 'login-customizer' ),
					'description' => __( 'Enable to hide form labels and display placeholder text only.', 'login-customizer' ),
					'section'     => 'logincust_field_section',
					'priority'    => 95,
					'settings'    => 'login_customizer_options[logincust_hide_placeholder]',
				)
			)
		);
	}
}
