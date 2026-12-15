<?php

/**
 * Minimal Photography Blog - Theme Customizer
 *
 * @package minimal-photography-blog
 */

// Exit if accessed directly.
defined('ABSPATH') || exit();

new Minimal_Photography_Blog_Child_Customizer();
class Minimal_Photography_Blog_Child_Customizer
{
	/**
	 * Called on class initialisation
	 */
	public function __construct()
	{
		/* Add the WordPress actions to register customizer components */
		add_action('customize_register', [$this, 'minimal_photography_blog_settings']);
	}

	/**
	 * Register photography portfolio customizer area
	 * @return null
	 */
	public function minimal_photography_blog_settings($customizer)
	{
		if (! function_exists('minimal_photography_blog_theme_slug_sanitize_select')) {
			/**
			 * Select sanitization function
			 * @param string               $input Ensure input is a slug.
			 * @param WP_Customize_Setting $setting Settings.
			 * @return string
			 */
			function minimal_photography_blog_theme_slug_sanitize_select($input, $setting)
			{
				// Ensure input is a slug (lowercase alphanumeric characters, dashes and underscores are allowed only).
				$input = sanitize_key($input);
				// Get the list of possible select options.
				$choices = $setting->manager->get_control($setting->id)
					->choices;
				// If the input is a valid key, return it; otherwise, return the default.
				return array_key_exists($input, $choices)
					? $input
					: $setting->default;
			}
			// old definition here
		}

		// Include Alpha Color Picker from parent theme
		if (class_exists('Minimalio_Direction_Customizer_Alpha_Color_Control')) {
			// Already loaded by parent theme
		} else {
			require_once get_template_directory() . '/inc/theme-customizer/php/alpha-color-picker.php';
		}





		// Theme Layout options
		$customizer->add_section('minimal_photography_blog_theme_child_options', [
			'title'      => esc_html__('Minimal Photography Blog', 'minimal-photography-blog'),
			'capability' => 'edit_theme_options',
			'panel'      => 'minimalio_panel',
		]);

		// Settings

		$customizer->add_setting('minimal_photography_blog_settings_border_design', [
			'default'           => 'on',
			'type'              => 'theme_mod',
			'sanitize_callback' => function( $input ) {
				return in_array( $input, [ 'on', 'off' ], true ) ? $input : 'on';
			},
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_category_filter_font_size', [
			'default'           => 16,
			'type'              => 'theme_mod',
			'sanitize_callback' => 'absint',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_category_filter_align', [
			'default'           => 'center',
			'type'              => 'theme_mod',
			'sanitize_callback' => function( $input ) {
				return in_array( $input, [ 'left', 'center', 'right' ], true ) ? $input : 'center';
			},
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_post_item_card_padding', [
			'default'           => 'default',
			'type'              => 'theme_mod',
			'sanitize_callback' => function( $input ) {
				return in_array( $input, [ 'small', 'default', 'big' ], true ) ? $input : 'default';
			},
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_blog_card_hover', [
			'default'           => 'zoom',
			'type'              => 'theme_mod',
			'sanitize_callback' => function( $input ) {
				return in_array( $input, [ 'zoom', 'color' ], true ) ? $input : 'zoom';
			},
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_category_filter_hover_color', [
			'default'           => '#afafaf',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'sanitize_hex_color',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_blog_post_card_body_font_size', [
			'default'           => 18,
			'type'              => 'theme_mod',
			'sanitize_callback' => 'absint',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_blog_post_card_body_hover_color', [
			'default'           => '#afafaf',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'sanitize_hex_color',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_portfolio_post_card_font_size', [
			'default'           => 18,
			'type'              => 'theme_mod',
			'sanitize_callback' => 'absint',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_portfolio_post_card_body_hover_color', [
			'default'           => '#afafaf',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'sanitize_hex_color',
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		$customizer->add_setting('minimal_photography_blog_settings_gallery_borders', [
			'default'           => 'yes',
			'type'              => 'theme_mod',
			'sanitize_callback' => function( $input ) {
				return in_array( $input, [ 'yes', 'no' ], true ) ? $input : 'yes';
			},
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		]);

		// Controls

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_border_design',
				[
					'label'    => esc_html__('Enable Border Design', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_border_design',
					'type'     => 'select',
					'choices'  => [
						'on'  => esc_html__('Yes', 'minimal-photography-blog'),
						'off' => esc_html__('No', 'minimal-photography-blog'),
					],
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_category_filter_font_size',
				[
					'label'       => esc_html__('Portfolio/Blog Category Filtering Font Size', 'minimal-photography-blog'),
					'description' => esc_html__('Number in PX', 'minimal-photography-blog'),
					'section'     => 'minimal_photography_blog_theme_child_options',
					'settings'    => 'minimal_photography_blog_settings_category_filter_font_size',
					'type'        => 'number',
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_category_filter_align',
				[
					'label'    => esc_html__('Portfolio/Blog Category Filtering Align', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_category_filter_align',
					'type'     => 'select',
					'choices'  => [
						'left'   => esc_html__('Left', 'minimal-photography-blog'),
						'center' => esc_html__('Center', 'minimal-photography-blog'),
						'right'  => esc_html__('Right', 'minimal-photography-blog'),
					],
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Color_Control(
				$customizer,
				'minimal_photography_blog_options_category_filter_hover_color',
				[
					'label'    => esc_html__('Portfolio/Blog Category Filtering Hover Color', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_category_filter_hover_color',
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_post_item_card_padding',
				[
					'label'    => esc_html__('Portfolio/Blog Card Padding', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_post_item_card_padding',
					'type'     => 'select',
					'choices'  => [
						'small'   => esc_html__('Small', 'minimal-photography-blog'),
						'default' => esc_html__('Default', 'minimal-photography-blog'),
						'big'     => esc_html__('Big', 'minimal-photography-blog'),
					],
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_blog_card_hover',
				[
					'label'    => esc_html__('Blog Card Hover', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_blog_card_hover',
					'type'     => 'select',
					'choices'  => [
						'zoom'  => esc_html__('Zoom', 'minimal-photography-blog'),
						'color' => esc_html__('Color', 'minimal-photography-blog'),
					],
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_blog_post_card_body_font_size',
				[
					'label'       => esc_html__('Blog Post Card Title Font Size', 'minimal-photography-blog'),
					'description' => esc_html__('Number in PX', 'minimal-photography-blog'),
					'section'     => 'minimal_photography_blog_theme_child_options',
					'settings'    => 'minimal_photography_blog_settings_blog_post_card_body_font_size',
					'type'        => 'number',
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Color_Control(
				$customizer,
				'minimal_photography_blog_options_blog_post_card_body_hover_color',
				[
					'label'    => esc_html__('Blog Post Card Body Hover Color', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_blog_post_card_body_hover_color',
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_portfolio_post_card_font_size',
				[
					'label'       => esc_html__('Portfolio Post Card Title Size', 'minimal-photography-blog'),
					'description' => esc_html__('Number in PX', 'minimal-photography-blog'),
					'section'     => 'minimal_photography_blog_theme_child_options',
					'settings'    => 'minimal_photography_blog_settings_portfolio_post_card_font_size',
					'type'        => 'number',
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Color_Control(
				$customizer,
				'minimal_photography_blog_options_portfolio_post_card_body_hover_color',
				[
					'label'    => esc_html__('Portfolio Post Card Body Hover Color', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_portfolio_post_card_body_hover_color',
				]
			)
		);

		$customizer->add_control(
			new WP_Customize_Control(
				$customizer,
				'minimal_photography_blog_options_gallery_borders',
				[
					'label'    => esc_html__('Enable Borders on Minimalio Gallery', 'minimal-photography-blog'),
					'section'  => 'minimal_photography_blog_theme_child_options',
					'settings' => 'minimal_photography_blog_settings_gallery_borders',
					'type'     => 'select',
					'choices'  => [
						'yes' => esc_html__('Yes', 'minimal-photography-blog'),
						'no'  => esc_html__('No', 'minimal-photography-blog'),
					],
				]
			)
		);

		return $customizer;
	}
}
