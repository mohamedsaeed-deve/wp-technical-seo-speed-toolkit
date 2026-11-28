# WordPress Technical SEO & Core Web Vitals Toolkit

Production-tested modular PHP snippets for WordPress child themes using **Rank Math SEO**, **Polylang Pro**, **Elementor Pro**, and **LiteSpeed Cache**.

## Modules Included

1. **`inc/canonical-hreflang-guard.php`**
   - Preserves valid self-referencing canonicals on paginated bilingual blog archives (`/en/blog/page/2/`..).
   - Suppresses `rel="next/prev"` on unpaginated portfolio archives.
   - Prevents `Hreflang: Noindex Return Links` and `Self Reference Only` crawl errors by stripping `hreflang` on `noindex`, 404, and untranslated posts, while auto-adding `x-default`.
2. **`inc/litespeed-safe-assets.php`**
   - Excludes critical LCP hero visuals from LiteSpeed lazy-loading.
   - Safely dequeues unused icon packs without breaking Elementor Swiper carousels, Isotope grids, or off-canvas menus.
3. **`inc/semantic-h1-accessibility.php`**
   - Normalizes legacy `<h3>` entry titles into semantic `<h1>` headings server-side and sanitizes empty `href=""` attributes.

## Usage

Copy the `inc/` directory into your active child theme and require the modules you need from `functions.php`:

```php
require_once get_stylesheet_directory() . '/inc/canonical-hreflang-guard.php';
require_once get_stylesheet_directory() . '/inc/litespeed-safe-assets.php';
require_once get_stylesheet_directory() . '/inc/semantic-h1-accessibility.php';
```

## Author

Built and maintained by **Mohamed ElSaeed** — Senior WordPress Developer & Technical SEO Specialist ([mohamedelsaeed.com](https://mohamedelsaeed.com)).
