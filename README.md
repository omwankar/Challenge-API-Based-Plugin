# Challenge API Based Plugin

WordPress plugin by **Vaibhav** that retrieves data from the [Miusage API](https://miusage.com/v1/challenge/1/), caches it hourly, and exposes it via AJAX, a Gutenberg block, an admin page, and WP-CLI.

## Plugin

The plugin lives in the [`vaibhav-miusage`](vaibhav-miusage/) folder. Copy it to `wp-content/plugins/` and activate **Vaibhav Miusage Data** in WordPress.

## Features

- Public AJAX endpoint with one-hour remote API caching
- Custom Gutenberg block with toggleable table columns
- Admin page with data table and refresh button
- WP-CLI command to force refresh on the next AJAX request

## Installation

1. Copy `vaibhav-miusage` to `wp-content/plugins/`
2. Activate the plugin in **Plugins**
3. Optional development setup:

```bash
cd vaibhav-miusage
composer install
npm install
npm run build
```

## Usage

| Feature | Details |
|---|---|
| **AJAX** | `admin-ajax.php?action=vaibhav_miusage_get_data` |
| **Admin page** | **Vaibhav Miusage** in the WordPress admin menu |
| **Block** | Add **Vaibhav Miusage Data Table** in the block editor |
| **WP-CLI** | `wp vaibhav-miusage refresh` |

## Requirements

- WordPress 6.0+
- PHP 7.4+

## Author

Vaibhav
