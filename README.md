<div align="center">

# Logix Portfolio Showcase

**A dynamic, Elementor-ready portfolio plugin for WordPress, with popups, five layouts and Light/Dark themes.**

![Version](https://img.shields.io/badge/version-1.1.0-e5252a?style=flat-square)
![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759b?style=flat-square&logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?style=flat-square&logo=php&logoColor=white)
![Elementor](https://img.shields.io/badge/Elementor-widget-92003b?style=flat-square&logo=elementor)
![License](https://img.shields.io/badge/license-GPLv2%2B-555?style=flat-square)

By **Talha Arshad** · [Logixsols.com](https://logixsols.com)

<img src="screenshots/grid-dark.png" alt="Logix Portfolio, grid layout, dark theme" width="100%">

</div>

---

## Contents

- [Why this plugin](#why-this-plugin)
- [Features](#features)
- [Screenshots](#screenshots)
- [Installation](#installation)
- [Quick start](#quick-start)
- [Adding a project](#adding-a-project)
- [Using it in Elementor](#using-it-in-elementor)
- [Shortcode](#shortcode)
- [Themes and colours](#themes-and-colours)
- [Fonts (VamTam / Elementor)](#fonts-vamtam--elementor)
- [Layouts](#layouts)
- [Demo content](#demo-content)
- [Tips](#tips)
- [File structure](#file-structure)
- [FAQ](#faq)
- [Changelog](#changelog)
- [Credits and license](#credits-and-license)

---

## Why this plugin

A portfolio section that is copied in as hard-coded HTML has to be edited by hand every time a project changes. With **Logix Portfolio** you add projects from the WordPress dashboard, like posts, and the grid, filters, numbering and popup update on their own.

## Features

| | |
|---|---|
| 🗂️ **Portfolio post type** | Each project has a title, description, featured image, category, badge, year, client, website URL and button text |
| 🪟 **Project popup** | Click a card to open a large popup with the full website screenshot, title, details and description. It has previous/next buttons, keyboard support (← → Esc) and a direct link (`#project-ID`) |
| 🧱 **5 layouts** | Grid · Masonry · Overlay · List (zig-zag) · Carousel, in 1 to 4 columns |
| 🎨 **Prebuilt themes** | **Dark**, **Light** or **Custom**, plus a **transparent background** so the portfolio sits on your own section |
| 🔴 **Accent colour** | Pick any colour for the numbers, active tab and buttons |
| 🔤 **Theme fonts** | Uses your VamTam / Elementor Global Fonts by default, or any Google Font |
| 🔍 **Filter and search** | Category tabs and a live search box; the numbers re-count as you filter |
| 🖱️ **Hover scroll** | Long full-page screenshots scroll slowly on hover |
| 🧩 **Elementor widget** | Drag the **Logix Portfolio** widget onto any page and style it from the panel |
| 🛡️ **Theme-proof styling** | Theme or Elementor form styles do not affect the search box, tabs or buttons |
| 📱 **Responsive** | 3 columns on desktop, 2 on tablet, 1 on mobile, with a stacked popup on phones |
| 📦 **Demo content** | 8 sample projects are added on activation so you can see the design straight away |

## Screenshots

### Dark theme, grid
![Grid layout, dark theme](screenshots/grid-dark.png)

### Light theme with transparent background (for white websites)
![Grid layout, light theme](screenshots/grid-light.png)

### Project popup
![Project popup](screenshots/popup-dark.png)

<details>
<summary><b>More layouts (click to open)</b></summary>

#### Masonry
![Masonry layout](screenshots/masonry.png)

#### Overlay
![Overlay layout](screenshots/overlay.png)

#### List / zig-zag (Light)
![List layout](screenshots/list.png)

#### Carousel (blue accent)
![Carousel layout](screenshots/carousel.png)

#### Light popup
![Light popup](screenshots/popup-light.png)

</details>

### Mobile
<p align="center"><img src="screenshots/mobile.png" alt="Mobile view and popup" width="720"></p>

> The screenshots use the built-in demo projects. Your own projects will show your own images.

## Installation

1. Download this repository: **Code → Download ZIP**.
   *(If the zip's folder is named `logix-portfolio-main`, you can rename it to `logix-portfolio`.)*
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, choose the zip and click **Install Now**.
3. Click **Activate**.

A new **Portfolio** menu appears in the dashboard, with the 8 demo projects already added.

**Updating:** deactivate and delete the old version, then upload the new zip. Your projects stay in the database and are not deleted.

## Quick start

1. Open a page in **Elementor**.
2. Search for **Logix Portfolio** in the widget panel and drag it onto the page.
3. Choose a layout and columns, and you're done.

No shortcode is needed with Elementor.

## Adding a project

**Portfolio → Add New**

| Field | Where it shows |
|---|---|
| **Title** | Card title and popup title |
| **Description** (editor) | Popup description. Headings, lists and links are all supported |
| **Excerpt** | Short text in the List layout |
| **Featured image** | Card image. A full-page screenshot works best, e.g. 1440 px wide |
| **Categories** | Filter tabs and the "WEBSITES / 2023" line |
| **Badge** | Small label on the image, e.g. `WEBSITE`, `STILL / UI` |
| **Year** | Shown next to the category |
| **Client** | Popup details |
| **Website URL** + **Button text** | The "Visit Website" button in the popup |
| **Popup image** *(optional)* | A different, larger image for the popup only |
| **Order** (Page Attributes) | Sort order: 1, 2, 3 … |

## Using it in Elementor

**Content tab**
- Layout, columns, category, number of items, order
- Show/hide filter tabs, search box and numbers, and turn hover scroll on or off

**Style tab → Colours & Spacing**
- **Colour scheme:** Dark / Light / Custom
- **Transparent background:** on or off
- Accent, background, card, text, muted, border, badge and popup colours
- Gap, corner radius and padding

**Style tab → Typography**
- Separate controls for the title, number, meta line, tabs and badge

## Shortcode

Use it anywhere outside Elementor, e.g. the block editor or a widget area:

```text
[logix_portfolio]
[logix_portfolio layout="masonry" columns="3"]
[logix_portfolio layout="grid" columns="2" category="websites,ecommerce" limit="6"]
[logix_portfolio layout="list"]
[logix_portfolio layout="carousel" columns="3"]
[logix_portfolio layout="overlay" accent="#2b6cff"]
[logix_portfolio scheme="light" transparent="yes"]
```

| Attribute | Values | Default |
|---|---|---|
| `layout` | `grid` `masonry` `overlay` `list` `carousel` | `grid` |
| `columns` | `1` – `4` | `3` |
| `scheme` | `dark` `light` `custom` | from Settings |
| `transparent` | `yes` `no` | `no` |
| `limit` | number, `-1` = all | from Settings |
| `category` | category slugs, comma separated | all |
| `filter` / `search` / `numbers` | `yes` `no` | `yes` |
| `hover_scroll` | `yes` `no` | `yes` |
| `orderby` | `menu_order` `date` `title` `rand` | `menu_order` |
| `order` | `ASC` `DESC` | `ASC` |
| `accent` `bg` `text` `card_bg` | hex colour | from Settings |
| `gap` | pixels | from Settings |
| `class` | extra CSS class | — |

## Themes and colours

**Portfolio → Settings & Design**

| Scheme | Best for |
|---|---|
| **Dark** | Dark sections and dark websites |
| **Light** | White or light websites: dark text on white |
| **Custom** | Your own background, card, text, border, badge and popup colours |

**Transparent background** removes the plugin's own background and side padding, so the portfolio uses your Elementor section's background and lines up with your theme's container.

> 💡 For a white website, use **Light** with **Transparent** turned on.

The settings page is the site-wide default. Elementor widget settings and shortcode attributes override it on a single page.

## Fonts (VamTam / Elementor)

Fonts follow your theme by default, so the portfolio matches the rest of the site:

| Option | Uses |
|---|---|
| **Theme – Primary** | Elementor/VamTam Global *Primary* font (headings) |
| **Theme – Secondary / Text / Accent** | The other global fonts |
| **Inherit** | Whatever font the page already uses |
| **Google Fonts** | Inter, Poppins, Montserrat, Manrope, DM Sans and more |
| **Custom** | Any font-family name you type |

Set the heading, body and number fonts separately in **Settings & Design**.

## Layouts

| Layout | Description |
|---|---|
| **Grid** | Equal cards with big numbers, the classic look |
| **Masonry** | Cards keep the image's natural height. Numbers still read left to right |
| **Overlay** | Title and number sit on the image with a dark gradient |
| **List** | One project per row with a large image and excerpt, alternating sides (zig-zag) |
| **Carousel** | Horizontal slider with previous/next buttons and swipe |

## Demo content

The 8 demo projects (Apex Growth Agency, Pura Baby Care, MockFrame Tool …) are fictional, with built-in SVG screenshots.

- **Remove:** Portfolio → Settings & Design → **Remove demo items**
- **Re-import:** the **Import demo items** button on the same page

Demo content is only imported once, on first activation. Your own projects are never touched.

## Tips

- **Link straight to a project:** add `#project-123` to the page URL, using the project's post ID, and that popup opens on load.
- **Ordering:** set the **Order** number on each project. Lower numbers show first.
- **Image size:** full-page screenshots about 1440 px wide look best, and hover scroll shows the whole page.
- **Category tab labels** come from the category names, and the **All** label can be changed in Settings.

## File structure

```text
logix-portfolio/
├── logix-portfolio.php            # Main plugin file, constants, activation
├── readme.txt                     # WordPress.org-style readme
├── includes/
│   ├── class-lxp-post-type.php    # Portfolio post type, categories, meta box
│   ├── class-lxp-settings.php     # Settings & Design page, defaults, fonts
│   ├── class-lxp-frontend.php     # Rendering, shortcode, assets, inline CSS
│   ├── class-lxp-elementor-widget.php  # Elementor widget
│   └── class-lxp-demo.php         # Demo import / remove
├── assets/
│   ├── css/  frontend.css, admin.css
│   ├── js/   frontend.js (popup, filter, masonry, carousel), admin.js
│   └── demo/ demo-1.svg … demo-8.svg
└── screenshots/                   # Images used in this README
```

## FAQ

<details>
<summary><b>Do I need a shortcode?</b></summary>

No. With Elementor, use the **Logix Portfolio** widget. The shortcode is only for places without Elementor.
</details>

<details>
<summary><b>Will my theme change the search box or buttons?</b></summary>

No. Version 1.1.0 protects the search box, tabs and buttons from theme and Elementor form styles.
</details>

<details>
<summary><b>The text is invisible on my white page</b></summary>

Set **Colour scheme → Light**, in the widget or in Settings. Dark text will then show on white.
</details>

<details>
<summary><b>Can I use more than one portfolio on a page?</b></summary>

Yes. Each widget or shortcode works independently, with its own layout, category and colours.
</details>

<details>
<summary><b>Does it work without Elementor?</b></summary>

Yes. Use the shortcode in the block editor, the classic editor or any widget area.
</details>

## Changelog

### 1.1.0
- New prebuilt colour schemes: Dark, Light and Custom
- New transparent background option for white or custom sections
- Search box, tabs and buttons protected from theme form styles
- Scheme and transparent options added to the Elementor widget and shortcode

### 1.0.0
- First release: portfolio post type, popup, 5 layouts, accent colour, theme fonts, Elementor widget, shortcode and demo content

## Credits and license

Made by **Talha Arshad** · [Logixsols.com](https://logixsols.com)

Licensed under **GPLv2 or later**, like WordPress itself.
