<?php
/**
 * Custom Front Page Template (Grocery Layout)
 *
 * @package Organic_Grocery
 */

get_header();
?>

<div id="homepage-content" class="homepage-layout">
	<?php get_template_part( 'template-parts/hero-slider' ); ?>
	<?php get_template_part( 'template-parts/trust-badges' ); ?>
	<?php get_template_part( 'template-parts/popular-departments' ); ?>
	<?php get_template_part( 'template-parts/product-tabs' ); ?>
	<?php get_template_part( 'template-parts/special-offers' ); ?>
	<?php get_template_part( 'template-parts/promo-banners' ); ?>
	<?php get_template_part( 'template-parts/featured-brands' ); ?>
	<?php get_template_part( 'template-parts/recipes-blog' ); ?>
	<?php get_template_part( 'template-parts/newsletter' ); ?>
</div>

<?php
get_footer();
