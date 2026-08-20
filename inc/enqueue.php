<?php
/**
 * Enqueue scripts and styles.
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function organic_grocery_scripts() {
	// Enqueue main CSS
	wp_enqueue_style( 'organic-grocery-style', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0.0' );

	// Enqueue main JS
	wp_enqueue_script( 'organic-grocery-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );

	// Enqueue countdown JS
	wp_enqueue_script( 'organic-grocery-countdown', get_template_directory_uri() . '/assets/js/countdown.js', array(), '1.0.0', true );

	// Pass AJAX url and nonces to main JS
	wp_localize_script( 'organic-grocery-main', 'og_params', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'og_ajax_nonce' ),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'organic_grocery_scripts' );
