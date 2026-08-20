<?php
/**
 * Template Part: Special Offers / Flash Deals with Countdown
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Query products on sale
$args = array(
	'post_type'      => 'product',
	'posts_per_page' => 4,
	'meta_query'     => array(
		'relation' => 'OR',
		array(
			'key'     => '_sale_price',
			'value'   => 0,
			'compare' => '>',
			'type'    => 'NUMERIC',
		),
		array(
			'key'     => '_sale_price_dates_to',
			'value'   => 0,
			'compare' => '>',
			'type'    => 'NUMERIC',
		),
	),
);

$deals_query = new WP_Query( $args );
?>

<section class="special-offers-section">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title"><?php esc_html_e( 'This Week\'s Specials & Flash Deals', 'organic-grocery' ); ?></h2>
			<p class="section-subtitle"><?php esc_html_e( 'Save big on selected organic produce before the timer runs out!', 'organic-grocery' ); ?></p>
		</div>

		<div class="special-offers-grid products-grid">
			<?php
			if ( $deals_query->have_posts() ) :
				while ( $deals_query->have_posts() ) :
					$deals_query->the_post();
					global $product;
					$sale_to = get_post_meta( get_the_ID(), '_sale_price_dates_to', true );
					if ( empty( $sale_to ) ) {
						// Fallback 3 days from now for demo if sale end date isn't set
						$sale_to = strtotime( '+3 days' );
					}
					?>
					<div class="special-deal-card product-card">
						<div class="deal-countdown-bar" data-countdown="<?php echo esc_attr( $sale_to ); ?>">
							<span class="countdown-label"><?php esc_html_e( 'Ends in:', 'organic-grocery' ); ?></span>
							<span class="countdown-timer-display"><?php esc_html_e( 'Calculating...', 'organic-grocery' ); ?></span>
						</div>
						<?php
						if ( function_exists( 'wc_get_template_part' ) ) {
							wc_get_template_part( 'content', 'product' );
						} else {
							the_title();
						}
						?>
					</div>
				<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p class="no-specials"><?php esc_html_e( 'No current flash deals. Check back soon for fresh discounts!', 'organic-grocery' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
