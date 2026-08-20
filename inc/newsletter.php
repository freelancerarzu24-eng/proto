<?php
/**
 * Newsletter Form Admin-Post Handler
 * Stores newsletter subscribers as a Custom Post Type 'newsletter_sub'
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Newsletter Subscriber CPT
 */
function organic_grocery_register_newsletter_cpt() {
	$labels = array(
		'name'               => _x( 'Newsletter Subscribers', 'post type general name', 'organic-grocery' ),
		'singular_name'      => _x( 'Subscriber', 'post type singular name', 'organic-grocery' ),
		'menu_name'          => __( 'Subscribers', 'organic-grocery' ),
		'all_items'          => __( 'All Subscribers', 'organic-grocery' ),
		'add_new'            => __( 'Add New Subscriber', 'organic-grocery' ),
		'add_new_item'       => __( 'Add New Subscriber', 'organic-grocery' ),
		'edit_item'          => __( 'Edit Subscriber', 'organic-grocery' ),
		'new_item'           => __( 'New Subscriber', 'organic-grocery' ),
		'view_item'          => __( 'View Subscriber', 'organic-grocery' ),
		'search_items'       => __( 'Search Subscribers', 'organic-grocery' ),
		'not_found'          => __( 'No subscribers found', 'organic-grocery' ),
		'not_found_in_trash' => __( 'No subscribers found in trash', 'organic-grocery' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => false,
		'rewrite'            => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_icon'          => 'dashicons-email-alt',
		'supports'           => array( 'title' ),
	);

	register_post_type( 'newsletter_sub', $args );
}
add_action( 'init', 'organic_grocery_register_newsletter_cpt' );

/**
 * Process Newsletter Form Submission
 */
function organic_grocery_handle_newsletter_submit() {
	if ( isset( $_POST['og_newsletter_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['og_newsletter_nonce'] ) ), 'og_newsletter_subscribe' ) ) {
		$email = isset( $_POST['newsletter_email'] ) ? sanitize_email( wp_unslash( $_POST['newsletter_email'] ) ) : '';

		if ( is_email( $email ) ) {
			// Check if already subscribed
			$existing = get_posts( array(
				'post_type'   => 'newsletter_sub',
				'title'       => $email,
				'post_status' => 'publish',
				'numberposts' => 1,
			) );
			if ( empty( $existing ) ) {
				wp_insert_post( array(
					'post_title'  => $email,
					'post_type'   => 'newsletter_sub',
					'post_status' => 'publish',
				) );
			}
			$redirect_url = add_query_arg( 'newsletter', 'subscribed', wp_get_referer() );
		} else {
			$redirect_url = add_query_arg( 'newsletter', 'invalid', wp_get_referer() );
		}

		wp_safe_redirect( $redirect_url );
		exit;
	}
}
add_action( 'admin_post_og_newsletter_submit', 'organic_grocery_handle_newsletter_submit' );
add_action( 'admin_post_nopriv_og_newsletter_submit', 'organic_grocery_handle_newsletter_submit' );
