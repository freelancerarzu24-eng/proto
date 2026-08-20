<?php
/**
 * Template Part: Newsletter Signup Form
 * Posts to admin-post.php handler (stores email in 'newsletter_sub' CPT)
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$status = isset( $_GET['newsletter'] ) ? sanitize_text_field( $_GET['newsletter'] ) : '';
?>

<section class="newsletter-section">
	<div class="container">
		<div class="newsletter-box">
			<div class="newsletter-text">
				<h2 class="newsletter-title"><?php esc_html_e( 'Subscribe to Our Fresh Grocery Deals!', 'organic-grocery' ); ?></h2>
				<p class="newsletter-desc"><?php esc_html_e( 'Get $10 OFF your first organic produce order plus weekly farm-fresh discount codes.', 'organic-grocery' ); ?></p>
			</div>

			<div class="newsletter-form-wrapper">
				<?php if ( 'subscribed' === $status ) : ?>
					<p class="newsletter-msg success-msg">🎉 <?php esc_html_e( 'Thank you for subscribing! Check your inbox for your $10 voucher.', 'organic-grocery' ); ?></p>
				<?php elseif ( 'invalid' === $status ) : ?>
					<p class="newsletter-msg error-msg">⚠️ <?php esc_html_e( 'Please enter a valid email address.', 'organic-grocery' ); ?></p>
				<?php endif; ?>

				<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="newsletter-form">
					<input type="hidden" name="action" value="og_newsletter_submit" />
					<?php wp_nonce_field( 'og_newsletter_subscribe', 'og_newsletter_nonce' ); ?>
					<input type="email" name="newsletter_email" class="newsletter-email-input" placeholder="<?php esc_attr_e( 'Enter your email address...', 'organic-grocery' ); ?>" required />
					<button type="submit" class="btn btn-primary newsletter-submit-btn"><?php esc_html_e( 'Subscribe Now', 'organic-grocery' ); ?></button>
				</form>
			</div>
		</div>
	</div>
</section>
