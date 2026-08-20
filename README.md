# Organic Grocery - Custom WooCommerce-Ready WordPress Theme

A custom WordPress theme built from scratch for grocery and organic food WooCommerce stores using PHP, HTML5, CSS3, and Vanilla JavaScript.

---

## Features
- **WooCommerce Ready**: Built-in support for WooCommerce product categories, custom loop templates, single product views, cart, and checkout styling.
- **Custom Homepage Layout (`front-page.php`)**:
  - Hero slider carousel with vanilla JS.
  - 4-column trust badges.
  - Popular departments with product count and category thumbnails.
  - Most Popular product grid with live AJAX category filtering.
  - This Week's Specials & Flash Deals with live countdown timers.
  - Custom promo banners.
  - Custom taxonomy `brand` scrolling strip.
  - Healthy recipes & blog posts loop.
  - Newsletter subscription form handled by `admin-post.php` storing subscribers in a Custom Post Type (`newsletter_sub`).
- **Custom Mega Menu**: Includes a custom `Walker_Nav_Menu` class for multi-column dropdowns.
- **Responsive & Lightweight**: Pure vanilla JS (no jQuery required) and mobile-first responsive CSS styling.
- **Client Editable**: Theme Customizer settings for slider, announcement bar, trust badges, and promo banners.

---

## Installation & Setup Instructions

1. **Upload & Activate Theme**:
   - Compress all contents of this folder into a `.zip` archive or copy the folder directly to `wp-content/themes/organic-grocery`.
   - Go to **WP Admin → Appearance → Themes**, locate **Organic Grocery**, and click **Activate**.

2. **Install & Activate WooCommerce**:
   - Ensure the **WooCommerce** plugin is installed and activated from **WP Admin → Plugins**.

3. **Set Homepage**:
   - Go to **WP Admin → Settings → Reading**.
   - Select **A static page** under *Your homepage displays*.
   - Set **Homepage** to your desired home page (which will use `front-page.php`).

4. **Setup Navigation Menus**:
   - Go to **WP Admin → Appearance → Menus**.
   - Create menus and assign them to theme locations:
     - **Primary Mega Menu**: Main header navigation.
     - **Top Bar Menu**: Top bar links (Track Order, Wishlist, etc.).
     - **Footer Menu**: Footer links.

5. **Configure Theme Customizer (Client-Editable Content)**:
   - Go to **WP Admin → Appearance → Customize → Grocery Theme Settings**.
   - Configure:
     - **Top Bar Announcement** (e.g. shipping promo code).
     - **Hero Banner / Carousel** (Images, headings, subheadings, and button links).
     - **Trust Badges** (4 columns icons and titles).
     - **Homepage Promo Banners** (Images and links).

6. **Manage Footer Widgets**:
   - Go to **WP Admin → Appearance → Widgets**.
   - Customize **Footer Column 1**, **Footer Column 2**, **Footer Column 3**, and **Footer Column 4**.

7. **Add Sample Products & Brands**:
   - Go to **WP Admin → Products → Add New** to add products and sale prices.
   - Set sale dates (`_sale_price_dates_to`) on discounted products to activate the live countdown timer on the homepage.
   - Go to **WP Admin → Products → Brands** to create brands.

---

## Client vs. Developer Editable Code Comments

Throughout the theme code, key sections are marked with explanatory comments:
- `/* CLIENT EDITABLE: ... */`: Marks content editable from WP Admin (Customizer, Navigation Menus, Widgets, Custom Post Types, and Product Categories).
- `/* DEVELOPER NOTE: ... */`: Marks core theme architecture, PHP hook callbacks, AJAX actions, and asset enqueues.

---

## Out of Scope / Extension Points
- **Local Payment Gateways (bKash/Nagad/SSLCommerz)**: Can be added as standard WooCommerce payment extension plugins.
- **Multi-language**: All strings are wrapped in WordPress localization functions (`__('...', 'organic-grocery')`) ready for WPML or Loco Translate.
