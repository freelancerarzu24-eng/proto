<?php
/**
 * WooCommerce Product Loop Card Item Template Override
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

// Ensure $product object is populated when in custom loop
if ( empty( $product ) ) {
	$product = wc_get_product( get_the_ID() );
}

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>

<div <?php wc_product_class( 'product-card', $product ); ?>>
	<?php if ( $product->is_on_sale() ) : ?>
		<span class="product-badge sale-badge"><?php esc_html_e( 'SALE', 'organic-grocery' ); ?></span>
	<?php endif; ?>

	<div class="product-card-image-wrapper">
		<a href="<?php the_permalink(); ?>" class="product-card-image-link">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'woocommerce_thumbnail' );
			} else {
				echo '<img src="' . esc_url( wc_placeholder_img_src() ) . '" alt="' . esc_attr__( 'Awaiting product image', 'organic-grocery' ) . '" class="wp-post-image" />';
			}
			?>
		</a>
	</div>

	<div class="product-card-info">
		<div class="product-category-name">
			<?php
			$terms = get_the_terms( $product->get_id(), 'product_cat' );
			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				echo esc_html( $terms[0]->name );
			}
			?>
		</div>

		<h3 class="product-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<?php if ( wc_review_ratings_enabled() && $product->get_average_rating() > 0 ) : ?>
			<div class="product-card-rating">
				<?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
			</div>
		<?php endif; ?>

		<div class="product-card-price-row">
			<div class="product-price">
				<?php echo $product->get_price_html(); ?>
			</div>
		</div>

		<div class="product-card-action">
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
</div>
