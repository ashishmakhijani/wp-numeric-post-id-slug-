# WP Numeric Post-ID Slug Generator

A lightweight, zero-configuration WordPress plugin that automatically converts post slugs into clean numeric Post IDs upon publishing.

## The Problem It Solves
Regional language publishers (Hindi, Gujarati, Marathi, etc.) often face broken or ugly percent-encoded URLs (e.g., `%e0%a4%a8%e0%a5%8d%e0%a4%af%e0%a5%82%e0%a4%9c`) when sharing articles on WhatsApp, Facebook, and Instagram. This plugin ensures every published article gets a short, clean, numeric URL slug automatically.

## Features
- **Zero Configuration:** Works immediately upon activation.
- **Clean Social Sharing:** Prevents long, encoded non-ASCII URLs on social platforms.
- **Lightweight:** Less than 50 lines of clean PHP with zero database overhead.
- **Safe Execution:** Automatically skips revisions, autosaves, and non-post types.

## Installation
1. Download the `wp-numeric-post-id-slug.php` file.
2. Upload it to your WordPress site's `/wp-content/plugins/` directory.
3. Activate the plugin through the **Plugins** menu in WordPress.

## Roadmap
- [ ] Add admin settings toggle for custom post types.
- [ ] Option to prefix slugs with category codes.
- [ ] Bulk slug cleanup tool for existing posts.

## License
This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
