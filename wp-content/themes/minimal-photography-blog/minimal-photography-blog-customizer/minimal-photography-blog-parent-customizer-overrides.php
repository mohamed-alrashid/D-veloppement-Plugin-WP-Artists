<?php

/**
 * Minimal Photography Blog - Parent Theme Customizer Overrides
 * Modifies default values of the parent Minimalio theme customizer settings.
 *
 * @package minimal-photography-blog
 */

defined( 'ABSPATH' ) || exit();

/**
 * Helper: check if a theme mod has been explicitly saved by the user.
 */
function minimal_photography_blog_is_theme_mod_saved( $name ) {
	$mods = get_theme_mods();
	return isset( $mods[ $name ] );
}

// Customizer UI defaults
add_action( 'customize_register', function( $customizer ) {

	$setting = $customizer->get_setting( 'minimalio_settings_blog_columns' );
	if ( $setting ) {
		$setting->default = 3;
	}

	$setting = $customizer->get_setting( 'minimalio_settings_header_color_hover' );
	if ( $setting ) {
		$setting->default = '#afafaf';
	}

	$setting = $customizer->get_setting( 'minimalio_settings_menu_google_font_size' );
	if ( $setting ) {
		$setting->default = 18;
	}

	$setting = $customizer->get_setting( 'minimalio_site_title_size' );
	if ( $setting ) {
		$setting->default = 20;
	}

	$setting = $customizer->get_setting( 'minimalio_typography_settings_google_font' );
	if ( $setting ) {
		$setting->default = 'Roboto';
	}

	$setting = $customizer->get_setting( 'minimalio_typography_settings_google_font_wight' );
	if ( $setting ) {
		$setting->default = '200';
	}

	$setting = $customizer->get_setting( 'minimalio_settings_blog_post_card' );
	if ( $setting ) {
		$setting->default = 'all_elements';
	}

	$setting = $customizer->get_setting( 'minimalio_settings_blog_gap' );
	if ( $setting ) {
		$setting->default = 'gap_0';
	}

	$setting = $customizer->get_setting( 'minimalio_settings_single_post_title' );
	if ( $setting ) {
		$setting->default = 'yes';
	}

}, 20 );

// Frontend value overrides — only apply when the user has not explicitly saved a value

add_filter( 'theme_mod_minimalio_settings_blog_columns', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_settings_blog_columns' ) ? $value : 3;
} );

add_filter( 'theme_mod_minimalio_settings_header_color_hover', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_settings_header_color_hover' ) ? $value : '#afafaf';
} );

add_filter( 'theme_mod_minimalio_settings_menu_google_font_size', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_settings_menu_google_font_size' ) ? $value : 18;
} );

add_filter( 'theme_mod_minimalio_site_title_size', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_site_title_size' ) ? $value : 20;
} );

add_filter( 'theme_mod_minimalio_typography_settings_google_font', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_typography_settings_google_font' ) ? $value : 'Roboto';
} );

add_filter( 'theme_mod_minimalio_typography_settings_google_font_wight', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_typography_settings_google_font_wight' ) ? $value : '200';
} );

add_filter( 'theme_mod_minimalio_settings_blog_post_card', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_settings_blog_post_card' ) ? $value : 'all_elements';
} );

add_filter( 'theme_mod_minimalio_settings_blog_gap', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_settings_blog_gap' ) ? $value : 'gap_0';
} );

add_filter( 'theme_mod_minimalio_settings_single_post_title', function( $value ) {
	return minimal_photography_blog_is_theme_mod_saved( 'minimalio_settings_single_post_title' ) ? $value : 'yes';
} );
