<?php
/**
 * Dynamic CSS
 * Used to display Theme CSS options
 */
global $minimal_photography_blog_parameters;

$css = '';

// Border Design
if ( isset( $minimal_photography_blog_parameters['border_design'] ) && $minimal_photography_blog_parameters['border_design'] === 'off' ) :
	$css .= '
		.header__row { border: none!important; }
		.posts__tab span,
		.posts-ajax__tab span,.post-card__categories, .site .post-item  { border: none!important; padding: 0!important; }
	';
endif;

// Portfolio/Blog Category Filtering Font Size
if ( isset( $minimal_photography_blog_parameters['category_filter_font_size'] ) && $minimal_photography_blog_parameters['category_filter_font_size'] ) :
	$css .= sprintf( '.posts__tab-label, .posts-ajax__tab-label {font-size: %spx!important } ', esc_attr( $minimal_photography_blog_parameters['category_filter_font_size'] ) );
endif;

// Portfolio/Blog Category Filtering Align
if ( isset( $minimal_photography_blog_parameters['category_filter_align'] ) && $minimal_photography_blog_parameters['category_filter_align'] ) :
	$align = esc_attr( $minimal_photography_blog_parameters['category_filter_align'] );
	$css .= sprintf( '.posts-ajax__row, .posts__categories-wrapper {justify-content: %s!important } ', $align );
endif;

// Portfolio/Blog Card Padding
if ( isset( $minimal_photography_blog_parameters['post_item_card_padding'] ) && $minimal_photography_blog_parameters['post_item_card_padding'] !== 'default' ) :
	$padding_map = [
		'small' => 'clamp(1.5rem, 5vw, 2rem)',
		'big'   => 'clamp(2.5rem, 8vw, 4.5rem)',
	];
	$padding_value = $padding_map[ $minimal_photography_blog_parameters['post_item_card_padding'] ] ?? null;
	if ( $padding_value ) :
		$css .= sprintf( '.post-item {padding: %s!important} ', $padding_value );
	endif;
endif;

// Blog Card Hover
if ( isset( $minimal_photography_blog_parameters['blog_card_hover'] ) && $minimal_photography_blog_parameters['blog_card_hover'] === 'color' ) :
	$css .= '.site .blog-post-type .post-card:hover .post-card__image img {transform: none!important;}
  .site .blog-post-type .post-card:hover post-card__overlay {display: block!important;}';
endif;

// Portfolio/Blog Category Filtering Hover Color
if ( isset( $minimal_photography_blog_parameters['category_filter_hover_color'] ) && $minimal_photography_blog_parameters['category_filter_hover_color'] ) :
	if ( strlen( $minimal_photography_blog_parameters['category_filter_hover_color'] ) <= 6 ) :
		$prefix_cf2 = '#';
	else :
		$prefix_cf2 = '';
	endif;
	$css .= sprintf( '.posts__tab:hover .posts__tab-label, .posts-ajax__tab:hover .posts-ajax__tab-label, .posts__tab.checked .posts__tab-label, .posts-ajax__tab.checked .posts-ajax__tab-label {color: %s%s!important } ', $prefix_cf2, esc_attr( $minimal_photography_blog_parameters['category_filter_hover_color'] ) );
endif;

// Blog Post Card Body Font Size
if ( isset( $minimal_photography_blog_parameters['blog_post_card_body_font_size'] ) && $minimal_photography_blog_parameters['blog_post_card_body_font_size'] ) :
	$css .= sprintf( '.blog-post-type .post-card .post-card__heading {font-size: %spx!important} ', esc_attr( $minimal_photography_blog_parameters['blog_post_card_body_font_size'] ) );
endif;

// Blog Post Card Body Hover Color
if ( isset( $minimal_photography_blog_parameters['blog_post_card_body_hover_color'] ) && $minimal_photography_blog_parameters['blog_post_card_body_hover_color'] ) :
	if ( strlen( $minimal_photography_blog_parameters['blog_post_card_body_hover_color'] ) <= 6 ) :
		$prefix2 = '#';
	else :
		$prefix2 = '';
	endif;
	$css .= sprintf( '.blog-post-type .post-card:hover .post-card__body {color: %s%s!important} ', $prefix2, esc_attr( $minimal_photography_blog_parameters['blog_post_card_body_hover_color'] ) );
	$css .= sprintf( '.blog-post-type .post-card:hover .post-card__body a {color: %s%s!important} ', $prefix2, esc_attr( $minimal_photography_blog_parameters['blog_post_card_body_hover_color'] ) );
	$css .= sprintf( '.blog-post-type .post-card:hover * {color: %s%s!important} ', $prefix2, esc_attr( $minimal_photography_blog_parameters['blog_post_card_body_hover_color'] ) );
endif;

// Portfolio Post Card Font Size
if ( isset( $minimal_photography_blog_parameters['portfolio_post_card_font_size'] ) && $minimal_photography_blog_parameters['portfolio_post_card_font_size'] ) :
	$css .= sprintf( '.portfolio-post-type .post-card .post-card__heading {font-size: %spx!important} ', esc_attr( $minimal_photography_blog_parameters['portfolio_post_card_font_size'] ) );
endif;

// Portfolio Post Card Body Hover Color
if ( isset( $minimal_photography_blog_parameters['portfolio_post_card_body_hover_color'] ) && $minimal_photography_blog_parameters['portfolio_post_card_body_hover_color'] ) :
	if ( strlen( $minimal_photography_blog_parameters['portfolio_post_card_body_hover_color'] ) <= 6 ) :
		$prefix4 = '#';
	else :
		$prefix4 = '';
	endif;
	$css .= sprintf( '.portfolio-post-type .post-card:hover .post-card__body {color: %s%s!important} ', $prefix4, esc_attr( $minimal_photography_blog_parameters['portfolio_post_card_body_hover_color'] ) );
	$css .= sprintf( '.portfolio-post-type .post-card:hover .post-card__body a {color: %s%s!important} ', $prefix4, esc_attr( $minimal_photography_blog_parameters['portfolio_post_card_body_hover_color'] ) );
	$css .= sprintf( '.portfolio-post-type .post-card:hover * {color: %s%s!important} ', $prefix4, esc_attr( $minimal_photography_blog_parameters['portfolio_post_card_body_hover_color'] ) );
endif;


// Enable Borders on Minimalio Gallery
if ( isset( $minimal_photography_blog_parameters['gallery_borders'] ) && $minimal_photography_blog_parameters['gallery_borders'] === 'no' ) :
	$css .= '.wp-block-minimalio-blocks-minimalio-gallery.grid .wp-block-image {border: none!important; padding: 0!important;}';
endif;

return $css;
