<?php
/**
 * WooCommerce Custom Hooks, AJAX Handlers, and Fragment Filters
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Update WooCommerce Cart Fragments via AJAX
 */
function organic_grocery_cart_link_fragment( $fragments ) {
	ob_start();
	?>
	<a class="cart-contents header-cart-button" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View your shopping cart', 'organic-grocery' ); ?>">
		<span class="cart-icon">🛒</span>
		<span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
		<span class="cart-total-amount"><?php echo WC()->cart->get_cart_total(); ?></span>
	</a>
	<?php
	$fragments['a.header-cart-button'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'organic_grocery_cart_link_fragment' );

/**
 * AJAX Handler for Product Category Tabs on Homepage
 */
function organic_grocery_ajax_load_products() {
	check_ajax_referer( 'og_ajax_nonce', 'nonce' );

	$category_slug = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : '';

	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => 8,
		'post_status'    => 'publish',
	);

	if ( ! empty( $category_slug ) && 'all' !== $category_slug ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $category_slug,
			),
		);
	}

	$query = new WP_Query( $args );

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			wc_get_template_part( 'content', 'product' );
		}
	} else {
		echo '<p class="no-products-found">' . esc_html__( 'No products found in this department.', 'organic-grocery' ) . '</p>';
	}

	wp_reset_postdata();
	wp_die();
}
add_action( 'wp_ajax_og_filter_products', 'organic_grocery_ajax_load_products' );
add_action( 'wp_ajax_nopriv_og_filter_products', 'organic_grocery_ajax_load_products' );
