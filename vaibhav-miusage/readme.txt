=== Vaibhav Miusage Data ===
Contributors: vaibhav
Tags: api, gutenberg, cache, wp-cli
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Retrieves data from the Miusage API, caches it hourly, and exposes it via AJAX, a Gutenberg block, admin page, and WP-CLI.

== Description ==

Vaibhav Miusage Data fetches table data from the Miusage challenge API and makes it available throughout your WordPress site.

**Features:**

* Public AJAX endpoint with one-hour remote API caching
* Custom Gutenberg block with toggleable table columns
* Admin page styled for clarity and ease of use
* WP-CLI command to schedule a forced cache refresh

== Installation ==

1. Upload the `vaibhav-miusage` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Visit **Vaibhav Miusage** in the admin menu to view the data.

== Usage ==

**Gutenberg Block**

Add the **Vaibhav Miusage Data Table** block to any post or page. Use the block sidebar settings to show or hide individual columns.

**AJAX Endpoint**

`admin-ajax.php?action=vaibhav_miusage_get_data`

**WP-CLI**

`wp vaibhav-miusage refresh`

This schedules a forced refresh on the next AJAX request.

== Development ==

```
composer install
npm install
npm run build
```

== Changelog ==

= 1.0.0 =
* Initial release.
