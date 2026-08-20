<?php
/**
 * Header template
 *
 * @package Organic_Grocery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header">
	<!-- TOP BAR -->
	<div class="top-bar">
		<div class="container top-bar-container">
			<div class="top-bar-left">
				<span class="shipping-notice">
					<?php echo esc_html( get_theme_mod( 'og_topbar_text', __( 'Free Express Shipping on Orders Over $50! Use Code: ORGANIC50', 'organic-grocery' ) ) ); ?>
				</span>
			</div>
			<div class="top-bar-right">
				<div class="switcher-stub">
					<span class="lang-select">🌐 EN</span>
					<span class="currency-select">💵 USD</span>
				</div>
				<?php
				if ( has_nav_menu( 'top_bar' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'top_bar',
						'menu_class'     => 'top-bar-menu',
						'container'      => false,
						'depth'          => 1,
					) );
				} else {
					?>
					<ul class="top-bar-menu">
						<li><a href="#"><?php esc_html_e( 'Track Order', 'organic-grocery' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Wishlist', 'organic-grocery' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>
		</div>
	</div>

	<!-- MAIN HEADER -->
	<div class="main-header">
		<div class="container main-header-container">
			<!-- LOGO -->
			<div class="site-branding">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
					<p class="site-description"><?php bloginfo( 'description' ); ?></p>
					<?php
				}
				?>
			</div>

			<!-- SEARCH FORM WITH CATEGORY DROPDOWN -->
			<div class="header-search">
				<form role="search" method="get" class="search-form product-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						<?php
						$categories = get_terms( array(
							'taxonomy'   => 'product_cat',
							'hide_empty' => false,
							'parent'     => 0,
						) );
						?>
						<select name="product_cat" class="search-category-select">
							<option value=""><?php esc_html_e( 'All Categories', 'organic-grocery' ); ?></option>
							<?php
							if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
								foreach ( $categories as $cat ) {
									echo '<option value="' . esc_attr( $cat->slug ) . '">' . esc_html( $cat->name ) . '</option>';
								}
							}
							?>
						</select>
						<input type="hidden" name="post_type" value="product" />
					<?php endif; ?>
					<input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search products, organic items...', 'organic-grocery' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
					<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( 'Search', 'organic-grocery' ); ?>">🔍</button>
				</form>
			</div>

			<!-- HEADER ACTIONS (ACCOUNT & CART) -->
			<div class="header-actions">
				<div class="header-account">
					<?php
					$myaccount_page_id = class_exists( 'WooCommerce' ) ? wc_get_page_id( 'myaccount' ) : 0;
					$account_url       = $myaccount_page_id ? get_permalink( $myaccount_page_id ) : wp_login_url();
					?>
					<a href="<?php echo esc_url( $account_url ); ?>" class="account-link">
						<span class="account-icon">👤</span>
						<span class="account-text">
							<?php if ( is_user_logged_in() ) : ?>
								<?php esc_html_e( 'My Account', 'organic-grocery' ); ?>
							<?php else : ?>
								<?php esc_html_e( 'Sign In / Register', 'organic-grocery' ); ?>
							<?php endif; ?>
						</span>
					</a>
				</div>

				<div class="header-cart">
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						<a class="cart-contents header-cart-button" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View shopping cart', 'organic-grocery' ); ?>">
							<span class="cart-icon">🛒</span>
							<span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
							<span class="cart-total-amount"><?php echo WC()->cart->get_cart_total(); ?></span>
						</a>
					<?php else : ?>
						<a href="#" class="header-cart-button"><span class="cart-icon">🛒</span> <span class="cart-count">0</span></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<!-- NAVIGATION / MEGA MENU BAR -->
	<nav class="navigation-bar">
		<div class="container nav-container">
			<button class="mobile-menu-toggle" aria-expanded="false" aria-controls="primary-menu">
				<span class="hamburger-icon">☰</span>
				<span class="menu-text"><?php esc_html_e( 'Menu', 'organic-grocery' ); ?></span>
			</button>

			<div class="primary-nav-wrapper" id="primary-nav-wrapper">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-menu-list',
						'container'      => false,
						'walker'         => new Organic_Grocery_Walker_Nav_Menu(),
					) );
				} else {
					echo '<ul id="primary-menu" class="primary-menu-list"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'organic-grocery' ) . '</a></li></ul>';
				}
				?>
			</div>
		</div>
	</nav>
</header>
<div id="content" class="site-content">
