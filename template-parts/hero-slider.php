<?php
/**
 * Template Part: Hero Slider
 * CLIENT EDITABLE: Customize slides in WP Admin -> Appearance -> Customize -> Grocery Theme Settings -> Hero Banner / Carousel
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slides = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$img = get_theme_mod( "og_slide_{$i}_image", '' );
	$heading = get_theme_mod( "og_slide_{$i}_heading", sprintf( __( 'Fresh & Organic Grocery %d', 'organic-grocery' ), $i ) );
	$subheading = get_theme_mod( "og_slide_{$i}_subheading", __( '100% Certified Organic Farm Fresh Produce Delivered Direct to Your Doorstep.', 'organic-grocery' ) );
	$link = get_theme_mod( "og_slide_{$i}_btn_link", '#' );

	$slides[] = array(
		'img'        => $img,
		'heading'    => $heading,
		'subheading' => $subheading,
		'link'       => $link,
	);
}
?>

<section class="hero-slider-section">
	<div class="container">
		<div class="hero-carousel-container" id="hero-carousel">
			<div class="carousel-track">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<div class="carousel-slide <?php echo 0 === $index ? 'active' : ''; ?>" style="<?php echo ! empty( $slide['img'] ) ? 'background-image: url(' . esc_url( $slide['img'] ) . ');' : 'background-color: #eaf7ed;'; ?>">
						<div class="slide-content-box">
							<span class="slide-tag"><?php esc_html_e( '100% Organic & Fresh', 'organic-grocery' ); ?></span>
							<h2 class="slide-heading"><?php echo esc_html( $slide['heading'] ); ?></h2>
							<p class="slide-subheading"><?php echo esc_html( $slide['subheading'] ); ?></p>
							<a href="<?php echo esc_url( $slide['link'] ); ?>" class="btn btn-primary hero-btn"><?php esc_html_e( 'Shop Now', 'organic-grocery' ); ?> &rarr;</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="carousel-controls">
				<button class="carousel-btn prev-btn" aria-label="<?php esc_attr_e( 'Previous Slide', 'organic-grocery' ); ?>">&#10094;</button>
				<button class="carousel-btn next-btn" aria-label="<?php esc_attr_e( 'Next Slide', 'organic-grocery' ); ?>">&#10095;</button>
			</div>

			<div class="carousel-dots">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<span class="carousel-dot <?php echo 0 === $index ? 'active' : ''; ?>" data-slide="<?php echo esc_attr( $index ); ?>"></span>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
