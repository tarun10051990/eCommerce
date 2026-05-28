# NatureVeda - Natural Wellness eCommerce Store

A modern WooCommerce-based eCommerce website for natural wellness and herbal products. Built with WordPress and WooCommerce, featuring a custom theme with an earthy, elegant design.

![WordPress](https://img.shields.io/badge/WordPress-6.5-blue)
![WooCommerce](https://img.shields.io/badge/WooCommerce-8.x-purple)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4)
![License](https://img.shields.io/badge/License-GPL--2.0-green)

## Features

- **Custom WooCommerce Theme** — Fully responsive "NatureVeda" theme with earthy teal and gold color palette
- **Homepage Sections** — Hero slider, featured products, categories, testimonials, certifications marquee, shop by concern, newsletter, and more
- **WooCommerce Integration** — Full shop, cart, checkout, my account, product search, and AJAX cart
- **Mobile-First Design** — Responsive layout with mobile menu, touch-friendly sliders, and optimized typography
- **Theme Customizer** — Change colors, hero content, and footer settings from the WordPress admin
- **Sample Data Plugin** — One-click import of 12 sample products, 6 categories, pages, and navigation menus
- **Docker Setup** — Ready-to-run Docker Compose configuration for local development

## Quick Start

### Prerequisites

- [Docker](https://docs.docker.com/get-docker/) and [Docker Compose](https://docs.docker.com/compose/install/)

### Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/tarun10051990/eCommerce.git
   cd eCommerce
   ```

2. **Copy the environment file:**
   ```bash
   cp .env.example .env
   ```

3. **Start the containers:**
   ```bash
   docker-compose up -d
   ```

4. **Access the site:**
   - WordPress: [http://localhost:8080](http://localhost:8080)
   - phpMyAdmin: [http://localhost:8081](http://localhost:8081)

5. **Complete WordPress Setup:**
   - Follow the WordPress installation wizard
   - Set your site title to "NatureVeda"
   - Set tagline to "Natural Wellness Store"

6. **Activate the Theme & Plugins:**
   - Go to **Appearance > Themes** and activate "NatureVeda"
   - Go to **Plugins** and install/activate "WooCommerce"
   - Activate "NatureVeda Sample Data Setup"

7. **Import Sample Data:**
   - Go to **Tools > NatureVeda Setup**
   - Click "Import Sample Products" to create categories and products
   - Click "Create Pages" to create About, Contact, and FAQ pages
   - Click "Setup Menus" to create navigation menus

## Project Structure

```
eCommerce/
├── docker-compose.yml          # Docker services configuration
├── .env.example                # Environment variables template
├── README.md
├── wp-content/
│   ├── themes/
│   │   └── natureveda/         # Custom WooCommerce theme
│   │       ├── style.css       # Theme metadata
│   │       ├── functions.php   # Theme setup, enqueue, WC support
│   │       ├── header.php      # Site header with nav, search, cart
│   │       ├── footer.php      # Features bar + full footer
│   │       ├── front-page.php  # Homepage template
│   │       ├── page.php        # Generic page template
│   │       ├── single.php      # Blog post template
│   │       ├── archive.php     # Archive/category template
│   │       ├── search.php      # Search results
│   │       ├── 404.php         # Not found page
│   │       ├── sidebar.php     # Sidebar widgets
│   │       ├── comments.php    # Comments template
│   │       ├── woocommerce.php # WooCommerce wrapper template
│   │       ├── template-parts/ # Reusable template sections
│   │       │   ├── hero.php
│   │       │   ├── featured-products.php
│   │       │   ├── categories.php
│   │       │   ├── values.php
│   │       │   ├── concerns.php
│   │       │   ├── certifications.php
│   │       │   ├── testimonials.php
│   │       │   ├── about-banner.php
│   │       │   └── newsletter.php
│   │       ├── inc/            # PHP includes
│   │       │   ├── customizer.php
│   │       │   ├── template-tags.php
│   │       │   └── woocommerce.php
│   │       └── assets/
│   │           ├── css/
│   │           │   ├── main.css
│   │           │   └── woocommerce.css
│   │           └── js/
│   │               └── main.js
│   └── plugins/
│       └── natureveda-setup/   # Sample data import plugin
│           └── natureveda-setup.php
```

## Theme Design

The NatureVeda theme features:

| Element | Details |
|---------|---------|
| **Primary Color** | Deep Teal (`#1a5e4b`) |
| **Accent Color** | Warm Gold (`#c9a84c`) |
| **Heading Font** | Playfair Display |
| **Body Font** | Poppins |
| **Accent Font** | Lora (italic) |
| **Layout** | Up to 1280px container |

### Homepage Sections

1. **Top Bar** — Contact info, shipping & return policy
2. **Header** — Logo, navigation, search, account, cart
3. **Hero Slider** — 3-slide auto-rotating banner with CTA buttons
4. **Featured Products** — 8-product grid with tabs (Featured / Best Sellers / New / Sale)
5. **Shop by Category** — 6 category cards with icons
6. **Why Choose Us** — 6 value propositions with icons
7. **Shop by Concern** — Horizontal scrollable concern cards
8. **Certifications** — Auto-scrolling marquee of certification badges
9. **Testimonials** — Customer review carousel
10. **About Banners** — 3 informational cards (Retreat, Centre, Academy)
11. **Newsletter** — Email subscription form
12. **Features Bar** — Free shipping, returns, support, etc.
13. **Footer** — 5-column layout with links, newsletter, social, contact

## Sample Products

The setup plugin includes 12 products across 6 categories:

- **Natural Skincare** — Radiance Facial Serum, Aloe Vera Moisturizer, Turmeric Face Wash
- **Herbal Hair Care** — Herbal Hair Growth Oil
- **Pain Relief Oils** — Herbal Joint Relief Oil, Body Pain Relief Balm
- **Herbal Teas** — Detox Green Tea, Calming Chamomile Tea
- **Wellness Supplements** — Ashwagandha Capsules, Weight Management Capsules
- **Treatment Kits** — Immunity Booster Kit, Complete Skin Care Kit

## Customization

### Theme Customizer

Go to **Appearance > Customize** to modify:
- Site logo and identity
- Primary and accent colors
- Hero section title and subtitle
- Footer about text
- Social media URLs

### Adding Products

Use the standard WooCommerce product editor to add new products. The theme automatically styles them to match.

## Development

### Local Development

```bash
# Start services
docker-compose up -d

# View logs
docker-compose logs -f wordpress

# Stop services
docker-compose down

# Reset everything (including database)
docker-compose down -v
```

### Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| `DB_NAME` | wordpress | Database name |
| `DB_USER` | wordpress | Database user |
| `DB_PASSWORD` | wordpress | Database password |
| `DB_ROOT_PASSWORD` | rootpassword | MySQL root password |
| `WP_PORT` | 8080 | WordPress port |
| `WP_DEBUG` | 1 | Enable WordPress debug |
| `PMA_PORT` | 8081 | phpMyAdmin port |

## License

This project is licensed under the GNU General Public License v2 or later — see the [LICENSE](http://www.gnu.org/licenses/gpl-2.0.html) for details.
