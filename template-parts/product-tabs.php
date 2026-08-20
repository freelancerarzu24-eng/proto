<?php
/**
 * Template Part: Product Tabs (Most Popular Grid)
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_terms( array(
	'taxonomy'   => 'product_cat',
	'hide_empty' => true,
	'parent'     => 0,
	'number'     => 5,
) );
?>

<section class="product-tabs-section">
	<div class="container">
		<div class="section-header-with-tabs">
			<div class="section-header">
				<h2 class="section-title"><?php esc_html_e( 'Most Popular Products', 'organic-grocery' ); ?></h2>
			</div>

			<div class="product-tab-buttons">
				<button class="tab-btn active" data-category="all"><?php esc_html_e( 'All', 'organic-grocery' ); ?></button>
				<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
					<?php foreach ( $categories as $cat ) : ?>
						<button class="tab-btn" data-category="<?php echo esc_attr( $cat->slug ); ?>">
							<?php echo esc_html( $cat->name ); ?>
						</button>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="product-tab-content">
			<div class="products-grid product-tab-grid" id="product-tab-results">
				<?php
				$args = array(
					'post_type'      => 'product',
					'posts_per_page' => 8,
					'post_status'    => 'publish',
				);
				$query = new WP_Query( $args );

				if ( $query->have_posts() ) :
					while ( $query->have_posts() ) :
						$query->the_post();
						if ( function_exists( 'wc_get_template_part' ) ) {
							wc_get_template_part( 'content', 'product' );
						} else {
							the_title();
						}
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p class="no-products"><?php esc_html_e( 'No products found.', 'organic-grocery' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
