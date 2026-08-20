<?php
/**
 * Theme Customizer Options
 * CLIENT EDITABLE: All fields registered here can be edited in WP Admin -> Appearance -> Customize.
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function organic_grocery_customize_register( $wp_customize ) {

	// Panel: Organic Grocery Options
	$wp_customize->add_panel( 'organic_grocery_options', array(
		'title'       => __( 'Grocery Theme Settings', 'organic-grocery' ),
		'priority'    => 30,
		'description' => __( 'Customize homepage hero slider, top bar notification, trust badges, and promo banners.', 'organic-grocery' ),
	) );

	// 1. Top Bar Section
	$wp_customize->add_section( 'og_topbar_section', array(
		'title'    => __( 'Top Bar Settings', 'organic-grocery' ),
		'panel'    => 'organic_grocery_options',
		'priority' => 10,
	) );

	$wp_customize->add_setting( 'og_topbar_text', array(
		'default'           => __( 'Free Express Shipping on Orders Over $50! Use Code: ORGANIC50', 'organic-grocery' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'og_topbar_text', array(
		'label'   => __( 'Top Bar Announcement', 'organic-grocery' ),
		'section' => 'og_topbar_section',
		'type'    => 'text',
	) );

	// 2. Hero Slider Section
	$wp_customize->add_section( 'og_hero_section', array(
		'title'    => __( 'Hero Banner / Carousel', 'organic-grocery' ),
		'panel'    => 'organic_grocery_options',
		'priority' => 20,
	) );

	for ( $i = 1; $i <= 3; $i++ ) {
		// Slide Image
		$wp_customize->add_setting( "og_slide_{$i}_image", array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "og_slide_{$i}_image", array(
			'label'    => sprintf( __( 'Slide %d Image', 'organic-grocery' ), $i ),
			'section'  => 'og_hero_section',
		) ) );

		// Slide Heading
		$wp_customize->add_setting( "og_slide_{$i}_heading", array(
			'default'           => sprintf( __( 'Fresh & Organic Grocery Slide %d', 'organic-grocery' ), $i ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "og_slide_{$i}_heading", array(
			'label'   => sprintf( __( 'Slide %d Heading', 'organic-grocery' ), $i ),
			'section' => 'og_hero_section',
			'type'    => 'text',
		) );

		// Slide Subheading
		$wp_customize->add_setting( "og_slide_{$i}_subheading", array(
			'default'           => __( 'Get 100% farm-fresh produce delivered directly to your home.', 'organic-grocery' ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "og_slide_{$i}_subheading", array(
			'label'   => sprintf( __( 'Slide %d Subheading', 'organic-grocery' ), $i ),
			'section' => 'og_hero_section',
			'type'    => 'text',
		) );

		// Slide Link Button URL
		$wp_customize->add_setting( "og_slide_{$i}_btn_link", array(
			'default'           => '#',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( "og_slide_{$i}_btn_link", array(
			'label'   => sprintf( __( 'Slide %d Button URL', 'organic-grocery' ), $i ),
			'section' => 'og_hero_section',
			'type'    => 'url',
		) );
	}

	// 3. Trust Badges Section
	$wp_customize->add_section( 'og_trust_badges_section', array(
		'title'    => __( 'Trust Badges (4 Columns)', 'organic-grocery' ),
		'panel'    => 'organic_grocery_options',
		'priority' => 30,
	) );

	$badges = array(
		1 => array( 'title' => __( 'Free Shipping', 'organic-grocery' ), 'sub' => __( 'On all orders over $50', 'organic-grocery' ), 'icon' => '🚚' ),
		2 => array( 'title' => __( '100% Organic', 'organic-grocery' ), 'sub' => __( 'Guaranteed fresh farm goods', 'organic-grocery' ), 'icon' => '🌱' ),
		3 => array( 'title' => __( 'Secure Payment', 'organic-grocery' ), 'sub' => __( '100% protected checkout', 'organic-grocery' ), 'icon' => '🔒' ),
		4 => array( 'title' => __( '24/7 Support', 'organic-grocery' ), 'sub' => __( 'Dedicated customer help line', 'organic-grocery' ), 'icon' => '🎧' ),
	);

	foreach ( $badges as $idx => $badge ) {
		$wp_customize->add_setting( "og_badge_{$idx}_icon", array(
			'default'           => $badge['icon'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "og_badge_{$idx}_icon", array(
			'label'   => sprintf( __( 'Badge %d Icon / Emoji', 'organic-grocery' ), $idx ),
			'section' => 'og_trust_badges_section',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "og_badge_{$idx}_title", array(
			'default'           => $badge['title'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "og_badge_{$idx}_title", array(
			'label'   => sprintf( __( 'Badge %d Title', 'organic-grocery' ), $idx ),
			'section' => 'og_trust_badges_section',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "og_badge_{$idx}_sub", array(
			'default'           => $badge['sub'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "og_badge_{$idx}_sub", array(
			'label'   => sprintf( __( 'Badge %d Subtitle', 'organic-grocery' ), $idx ),
			'section' => 'og_trust_badges_section',
			'type'    => 'text',
		) );
	}

	// 4. Promo Banners Section
	$wp_customize->add_section( 'og_promo_banners_section', array(
		'title'    => __( 'Homepage Promo Banners', 'organic-grocery' ),
		'panel'    => 'organic_grocery_options',
		'priority' => 40,
	) );

	for ( $b = 1; $b <= 2; $b++ ) {
		$wp_customize->add_setting( "og_promo_{$b}_title", array(
			'default'           => sprintf( __( 'Special Banner Promo %d', 'organic-grocery' ), $b ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "og_promo_{$b}_title", array(
			'label'   => sprintf( __( 'Banner %d Title', 'organic-grocery' ), $b ),
			'section' => 'og_promo_banners_section',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "og_promo_{$b}_subtitle", array(
			'default'           => __( 'Up to 30% OFF on fresh organic veggies & fruits', 'organic-grocery' ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "og_promo_{$b}_subtitle", array(
			'label'   => sprintf( __( 'Banner %d Subtitle', 'organic-grocery' ), $b ),
			'section' => 'og_promo_banners_section',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "og_promo_{$b}_link", array(
			'default'           => '#',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( "og_promo_{$b}_link", array(
			'label'   => sprintf( __( 'Banner %d Link URL', 'organic-grocery' ), $b ),
			'section' => 'og_promo_banners_section',
			'type'    => 'url',
		) );

		$wp_customize->add_setting( "og_promo_{$b}_image", array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "og_promo_{$b}_image", array(
			'label'   => sprintf( __( 'Banner %d Background Image', 'organic-grocery' ), $b ),
			'section' => 'og_promo_banners_section',
		) ) );
	}
}
add_action( 'customize_register', 'organic_grocery_customize_register' );
