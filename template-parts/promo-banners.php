<?php
/**
 * Template Part: Promo Banners
 * CLIENT EDITABLE: Customize banner images, text, and URLs in WP Admin -> Appearance -> Customize -> Homepage Promo Banners
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$banners = array(
	1 => array(
		'title'    => get_theme_mod( 'og_promo_1_title', __( 'Fresh Organic Fruits', 'organic-grocery' ) ),
		'subtitle' => get_theme_mod( 'og_promo_1_subtitle', __( 'Up to 30% OFF on farm-fresh organic apples & berries', 'organic-grocery' ) ),
		'link'     => get_theme_mod( 'og_promo_1_link', '#' ),
		'image'    => get_theme_mod( 'og_promo_1_image', '' ),
	),
	2 => array(
		'title'    => get_theme_mod( 'og_promo_2_title', __( 'Healthy Green Veggies', 'organic-grocery' ) ),
		'subtitle' => get_theme_mod( 'og_promo_2_subtitle', __( '100% Pesticide-free spinach, kale & broccoli bundles', 'organic-grocery' ) ),
		'link'     => get_theme_mod( 'og_promo_2_link', '#' ),
		'image'    => get_theme_mod( 'og_promo_2_image', '' ),
	),
);
?>

<section class="promo-banners-section">
	<div class="container">
		<div class="promo-banners-grid">
			<?php foreach ( $banners as $index => $banner ) : ?>
				<div class="promo-banner-card banner-<?php echo esc_attr( $index ); ?>" style="<?php echo ! empty( $banner['image'] ) ? 'background-image: url(' . esc_url( $banner['image'] ) . ');' : 'background-color: #f1f8f3;'; ?>">
					<div class="banner-content">
						<span class="banner-tag"><?php esc_html_e( 'Limited Time Offer', 'organic-grocery' ); ?></span>
						<h3 class="banner-title"><?php echo esc_html( $banner['title'] ); ?></h3>
						<p class="banner-subtitle"><?php echo esc_html( $banner['subtitle'] ); ?></p>
						<a href="<?php echo esc_url( $banner['link'] ); ?>" class="btn btn-secondary banner-btn"><?php esc_html_e( 'Shop Collection', 'organic-grocery' ); ?> &rarr;</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
