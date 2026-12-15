<?php
/**
 * Minimal Photography Blog - Minimalio Theme
 * Inline styles
 *
 * @package minimal-photography-blog
 */

defined( 'ABSPATH' ) || exit();

function minimal_photography_blog_child_dynamic_styles() {

	$styles = [
		'border_design'                          => sanitize_key( get_theme_mod( 'minimal_photography_blog_settings_border_design', 'on' ) ),
		'category_filter_font_size'              => absint( get_theme_mod(
			'minimal_photography_blog_settings_category_filter_font_size', 16
		) ),
		'category_filter_align'                  => sanitize_key( get_theme_mod(
			'minimal_photography_blog_settings_category_filter_align', 'center'
		) ),
		'category_filter_hover_color'            =>
			sanitize_hex_color( get_theme_mod( 'minimal_photography_blog_settings_category_filter_hover_color', '#afafaf' )
		),
		'post_item_card_padding'                 => sanitize_key( get_theme_mod(
			'minimal_photography_blog_settings_post_item_card_padding', 'default'
		) ),
		'blog_card_hover'                        => sanitize_key( get_theme_mod(
			'minimal_photography_blog_settings_blog_card_hover', 'zoom'
		) ),
		'gallery_borders'                        => sanitize_key( get_theme_mod(
			'minimal_photography_blog_settings_gallery_borders', 'yes'
		) ),
		'blog_post_card_body_font_size'          => absint( get_theme_mod(
			'minimal_photography_blog_settings_blog_post_card_body_font_size', 18
		) ),
		'blog_post_card_body_hover_color'        =>
			sanitize_hex_color( get_theme_mod( 'minimal_photography_blog_settings_blog_post_card_body_hover_color', '#afafaf' )
		),
		'portfolio_post_card_font_size'          => absint( get_theme_mod(
			'minimal_photography_blog_settings_portfolio_post_card_font_size', 18
		) ),
		'portfolio_post_card_body_hover_color'   =>
			sanitize_hex_color( get_theme_mod( 'minimal_photography_blog_settings_portfolio_post_card_body_hover_color', '#afafaf' )
		),
	];


		function minimal_photography_blog_mapped_implode( $glue, $array, $symbol = '=' ) {
		return implode(
			$glue,
			array_map(
				function ( $k, $v ) use ( $symbol ) {
					return $k . $symbol . $v;
				},
				array_keys( $array ),
				array_values( $array )
			)
		);
	}


	global $minimal_photography_blog_parameters;
	$minimal_photography_blog_parameters = $styles;
	$css = require_once(__DIR__ . '/minimal-photography-blog-customizer.css.php');

	wp_register_style( 'minimal-photography-blog-options', false );
	wp_enqueue_style( 'minimal-photography-blog-options' );

	wp_add_inline_style(
		'minimal-photography-blog-options',
		$css,
	);
}
add_action( 'wp_enqueue_scripts', 'minimal_photography_blog_child_dynamic_styles' );


