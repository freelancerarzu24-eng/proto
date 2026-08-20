<?php
/**
 * WooCommerce Wrapper Template
 *
 * @package Organic_Grocery
 */

get_header();
?>

<div class="container woocommerce-container">
	<main id="primary" class="site-main">
		<?php if ( function_exists( 'woocommerce_content' ) ) : ?>
			<?php woocommerce_content(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'WooCommerce is not active.', 'organic-grocery' ); ?></p>
		<?php endif; ?>
	</main>
</div>

<?php
get_footer();
