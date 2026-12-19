=== Logix Portfolio Showcase ===
Contributors: talhaarshad
Author: Talha Arshad
Author URI: https://logixsols.com
Tags: portfolio, projects, elementor, masonry, popup
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later

Dynamic portfolio with category tabs, search, popup preview, 5 layouts, colour customizer and theme-font support (VamTam / Elementor Global Fonts).

== Description ==

* Portfolio post type: add title, description (editor), featured image (website screenshot), badge, year, client and live URL.
* Categories become filter tabs automatically (All / Websites / Ecommerce / Tools …).
* Live search by title or category.
* Click any project → popup with the full screenshot (scrollable), title, category / year, description and "Visit Website" button. Prev / next arrows, ESC and keyboard support.
* Layouts: Grid, Masonry, Overlay grid, List / Zig-zag, Carousel. Columns 1–4.
* Long screenshots scroll slowly on hover.
* Colour customizer: accent (default red), backgrounds, text, borders, badge, popup.
* Fonts: use your theme's Global Fonts (VamTam themes store them in Elementor → Site Settings → Global Fonts), any of 11 Google Fonts, or a custom font name.
* Elementor widget "Logix Portfolio" with style controls, or the shortcode.
* 8 demo projects are added on activation so you can see the design straight away.

== Installation ==

1. Plugins → Add New → Upload Plugin → choose logix-portfolio.zip → Install → Activate.
2. Go to Portfolio → Settings & Design to choose colours, fonts and the default layout.
3. Add the "Logix Portfolio" widget in Elementor, or paste [logix_portfolio] into any page.
4. Add your own projects under Portfolio → Add Portfolio. Remove the demo items from Settings & Design when you are done.

== Shortcode ==

[logix_portfolio]
[logix_portfolio layout="masonry" columns="3"]
[logix_portfolio layout="grid" columns="2" category="websites,ecommerce" limit="6"]
[logix_portfolio layout="list"]
[logix_portfolio layout="carousel" columns="3"]
[logix_portfolio layout="overlay" accent="#2b6cff"]
[logix_portfolio scheme="light" transparent="yes"]   (white websites)

Attributes: scheme (dark|light|custom), transparent (yes|no), layout (grid|masonry|overlay|list|carousel), columns (1-4), limit, category (slugs), filter (yes|no), search (yes|no), numbers (yes|no), hover_scroll (yes|no), orderby (menu_order|date|title|rand), order (ASC|DESC), accent, bg, text, card_bg (hex), gap (px), class.

Order projects with the "Order" box (Page Attributes) on each project: 1, 2, 3 …

Direct link to a project popup: add #project-ID to the page URL.

== Changelog ==

= 1.1.0 =
* Ready-made Light and Dark colour schemes (plus Custom).
* Transparent background option – blends into any page or Elementor section.
* Search box, tabs and buttons no longer pick up theme / Elementor form styles.

= 1.0.0 =
* First release.
