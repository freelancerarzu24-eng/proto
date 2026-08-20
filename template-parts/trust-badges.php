<?php
/**
 * Template Part: Trust Badges
 * CLIENT EDITABLE: Customize trust badge text and icons in WP Admin -> Appearance -> Customize -> Trust Badges
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$badges = array(
	1 => array( 'title' => __( 'Free Shipping', 'organic-grocery' ), 'sub' => __( 'On all orders over $50', 'organic-grocery' ), 'icon' => '🚚' ),
	2 => array( 'title' => __( '100% Organic', 'organic-grocery' ), 'sub' => __( 'Guaranteed fresh farm goods', 'organic-grocery' ), 'icon' => '🌱' ),
	3 => array( 'title' => __( 'Secure Payment', 'organic-grocery' ), 'sub' => __( '100% protected checkout', 'organic-grocery' ), 'icon' => '🔒' ),
	4 => array( 'title' => __( '24/7 Support', 'organic-grocery' ), 'sub' => __( 'Dedicated customer help line', 'organic-grocery' ), 'icon' => '🎧' ),
);
?>

<section class="trust-badges-section">
	<div class="container">
		<div class="trust-badges-grid">
			<?php foreach ( $badges as $idx => $default_badge ) : ?>
				<?php
				$icon  = get_theme_mod( "og_badge_{$idx}_icon", $default_badge['icon'] );
				$title = get_theme_mod( "og_badge_{$idx}_title", $default_badge['title'] );
				$sub   = get_theme_mod( "og_badge_{$idx}_sub", $default_badge['sub'] );
				?>
				<div class="trust-badge-item">
					<div class="badge-icon"><?php echo esc_html( $icon ); ?></div>
					<div class="badge-text">
						<h4 class="badge-title"><?php echo esc_html( $title ); ?></h4>
						<p class="badge-sub"><?php echo esc_html( $sub ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
