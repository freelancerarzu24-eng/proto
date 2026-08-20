<?php
/**
 * Footer template
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</div><!-- #content -->

<footer id="colophon" class="site-footer">
	<div class="footer-widgets-area">
		<div class="container footer-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div class="footer-column footer-col-<?php echo esc_attr( $i ); ?>">
					<?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
						<?php dynamic_sidebar( 'footer-' . $i ); ?>
					<?php else : ?>
						<!-- CLIENT EDITABLE DEFAULT FOOTER WIDGET CONTENT -->
						<div class="widget">
							<h4 class="widget-title">
								<?php
								switch ( $i ) {
									case 1:
										esc_html_e( 'About Organic Grocery', 'organic-grocery' );
										break;
									case 2:
										esc_html_e( 'Shop Categories', 'organic-grocery' );
										break;
									case 3:
										esc_html_e( 'Customer Care', 'organic-grocery' );
										break;
									case 4:
										esc_html_e( 'Contact Info', 'organic-grocery' );
										break;
								}
								?>
							</h4>
							<p>
								<?php
								if ( 1 === $i ) {
									esc_html_e( 'Your premier source for 100% organic, farm-fresh produce and healthy grocery essentials delivered to your door.', 'organic-grocery' );
								} elseif ( 4 === $i ) {
									esc_html_e( '📍 123 Organic Way, Green Valley, CA', 'organic-grocery' );
									echo '<br>';
									esc_html_e( '📞 +1 (800) 555-ORGANIC', 'organic-grocery' );
									echo '<br>';
									esc_html_e( '✉️ support@organicgrocery.com', 'organic-grocery' );
								} else {
									esc_html_e( 'Manage this column in WP Admin -> Appearance -> Widgets.', 'organic-grocery' );
								}
								?>
							</p>
						</div>
					<?php endif; ?>
				</div>
			<?php endfor; ?>
		</div>
	</div>

	<!-- FOOTER BOTTOM -->
	<div class="footer-bottom">
		<div class="container footer-bottom-container">
			<div class="copyright-info">
				<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'organic-grocery' ); ?></p>
			</div>
			<div class="payment-icons-row">
				<span class="payment-icon" title="Visa">💳 Visa</span>
				<span class="payment-icon" title="MasterCard">💳 MasterCard</span>
				<span class="payment-icon" title="PayPal">🅿️ PayPal</span>
				<span class="payment-icon" title="Apple Pay">🍎 Apple Pay</span>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
