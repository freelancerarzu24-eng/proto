<?php
/**
 * Template Part: Popular Departments
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_terms( array(
	'taxonomy'   => 'product_cat',
	'hide_empty' => false,
	'parent'     => 0,
	'number'     => 6,
) );
?>

<section class="popular-departments-section">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title"><?php esc_html_e( 'Popular Departments', 'organic-grocery' ); ?></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Explore our top grocery categories for fresh, organic ingredients.', 'organic-grocery' ); ?></p>
		</div>

		<div class="departments-grid">
			<?php
			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
				foreach ( $categories as $cat ) :
					$thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
					$image_url    = $thumbnail_id ? wp_get_attachment_url( $thumbnail_id ) : '';
					$cat_link     = get_term_link( $cat );
					?>
					<div class="department-card">
						<a href="<?php echo esc_url( $cat_link ); ?>" class="department-card-link">
							<div class="department-image">
								<?php if ( $image_url ) : ?>
									<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>" />
								<?php else : ?>
									<div class="department-placeholder-icon">🍎</div>
								<?php endif; ?>
							</div>
							<h3 class="department-title"><?php echo esc_html( $cat->name ); ?></h3>
							<span class="department-count"><?php echo sprintf( esc_html__( '%d Products', 'organic-grocery' ), $cat->count ); ?></span>
						</a>
					</div>
				<?php
				endforeach;
			else :
				?>
				<p class="no-terms-found"><?php esc_html_e( 'No product categories found. Create WooCommerce categories in WP Admin.', 'organic-grocery' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
