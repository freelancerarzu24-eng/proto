<?php
/**
 * Template Part: Featured Brands
 * CLIENT EDITABLE: Manage brands in WP Admin -> Products -> Brands
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brands = get_terms( array(
	'taxonomy'   => 'brand',
	'hide_empty' => false,
) );
?>

<section class="featured-brands-section">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title"><?php esc_html_e( 'Featured Organic Brands', 'organic-grocery' ); ?></h2>
		</div>

		<div class="brands-strip-wrapper">
			<div class="brands-strip">
				<?php
				if ( ! empty( $brands ) && ! is_wp_error( $brands ) ) :
					foreach ( $brands as $brand ) :
						$brand_link = get_term_link( $brand );
						?>
						<div class="brand-item">
							<a href="<?php echo esc_url( $brand_link ); ?>" class="brand-link">
								<span class="brand-badge-logo">🏷️ <?php echo esc_html( $brand->name ); ?></span>
							</a>
						</div>
					<?php
					endforeach;
				else :
					// Demo placeholder brands
					$demo_brands = array( 'Nature Farms', 'BioHarvest', 'GreenValley', 'PureEarth', 'OrganicRoots', 'FreshHarvest' );
					foreach ( $demo_brands as $demo ) :
						?>
						<div class="brand-item">
							<span class="brand-badge-logo">🌿 <?php echo esc_html( $demo ); ?></span>
						</div>
					<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</div>
</section>
