<?php
/**
 * Organic Grocery theme functions and definitions
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme Setup
 * DEVELOPER NOTE: Registers theme support and navigation locations.
 */
function organic_grocery_setup() {
	// Translation support
	load_theme_textdomain( 'organic-grocery', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Register Navigation Menus
	/* CLIENT EDITABLE: Assign menus in WP Admin -> Appearance -> Menus */
	register_nav_menus( array(
		'primary'   => esc_html__( 'Primary Mega Menu', 'organic-grocery' ),
		'top_bar'   => esc_html__( 'Top Bar Menu', 'organic-grocery' ),
		'footer'    => esc_html__( 'Footer Menu', 'organic-grocery' ),
		'mobile'    => esc_html__( 'Mobile Navigation Menu', 'organic-grocery' ),
	) );

	// Switch default core markup to output valid HTML5.
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Custom Logo Support
	/* CLIENT EDITABLE: Change logo in WP Admin -> Appearance -> Customize -> Site Identity */
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// WooCommerce Support
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'organic_grocery_setup' );

/**
 * Register Widget Areas
 * CLIENT EDITABLE: Manage footer columns in WP Admin -> Appearance -> Widgets
 */
function organic_grocery_widgets_init() {
	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar( array(
			'name'          => sprintf( esc_html__( 'Footer Column %d', 'organic-grocery' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => sprintf( esc_html__( 'Add widgets here to appear in footer column %d.', 'organic-grocery' ), $i ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );
	}

	register_sidebar( array(
		'name'          => esc_html__( 'Shop Sidebar', 'organic-grocery' ),
		'id'            => 'shop-sidebar',
		'description'   => esc_html__( 'Widgets added here will appear on the WooCommerce shop page.', 'organic-grocery' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'organic_grocery_widgets_init' );

/**
 * Register Brand Custom Taxonomy
 * DEVELOPER NOTE: Custom taxonomy for product brands.
 */
function organic_grocery_register_brand_taxonomy() {
	$labels = array(
		'name'              => _x( 'Brands', 'taxonomy general name', 'organic-grocery' ),
		'singular_name'     => _x( 'Brand', 'taxonomy singular name', 'organic-grocery' ),
		'search_items'      => __( 'Search Brands', 'organic-grocery' ),
		'all_items'         => __( 'All Brands', 'organic-grocery' ),
		'parent_item'       => __( 'Parent Brand', 'organic-grocery' ),
		'parent_item_colon' => __( 'Parent Brand:', 'organic-grocery' ),
		'edit_item'         => __( 'Edit Brand', 'organic-grocery' ),
		'update_item'       => __( 'Update Brand', 'organic-grocery' ),
		'add_new_item'      => __( 'Add New Brand', 'organic-grocery' ),
		'new_item_name'     => __( 'New Brand Name', 'organic-grocery' ),
		'menu_name'         => __( 'Brands', 'organic-grocery' ),
	);

	register_taxonomy( 'brand', array( 'product' ), array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'brand' ),
		'show_in_rest'      => true,
	) );
}
add_action( 'init', 'organic_grocery_register_brand_taxonomy', 0 );

/**
 * Include Required Custom Modules
 */
require_get_template_directory_path( 'inc/enqueue.php' );
require_get_template_directory_path( 'inc/customizer.php' );
require_get_template_directory_path( 'inc/woocommerce-hooks.php' );
require_get_template_directory_path( 'inc/newsletter.php' );
require_get_template_directory_path( 'inc/class-walker-nav-menu.php' );

function require_get_template_directory_path( $file ) {
	$path = get_template_directory() . '/' . $file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
