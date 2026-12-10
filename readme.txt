=== Grumeria Search ===
Contributors: grumeria
Tags: woocommerce, search, product search, ajax search, typo tolerance
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Typo-tolerant product search with filters for WooCommerce, hosted by Grumeria. No feed plugin needed.

== Description ==

Grumeria replaces the default WooCommerce search with a hosted product search: results while typing, tolerance for typos, your own synonyms, and filters built from your product data. The search runs on Grumeria's servers, not in your WordPress database.

This plugin connects your store to a Grumeria account:

* It adds the Grumeria search widget to your store's search fields once you enter your Engine ID.
* It shows the feed address for your store. Grumeria reads your catalogue from the public WooCommerce Store API, so you do not need a feed plugin. A Google Shopping, CSV or XML feed from another plugin works too.

A Grumeria account is required. Plans start at 29 EUR per month (net), with a 14-day free trial. Prices: https://grumeria.com/pricing

You can check whether Grumeria can read your store before signing up: https://grumeria.com/feed-check

== Installation ==

1. Install and activate the plugin.
2. Go to Settings > Grumeria Search and copy the feed address shown there.
3. Create a Grumeria account at https://grumeria.com/signup and enter the feed address as your product feed.
4. Copy the Engine ID from your Grumeria account into Settings > Grumeria Search and save.

== Frequently Asked Questions ==

= Do I need a feed plugin? =

Usually not. Grumeria builds the feed from the public WooCommerce Store API (/wp-json/wc/store/v1/products). If your host or a security plugin blocks that address, use a Google Shopping feed from a feed plugin instead.

= Does the plugin slow down my store? =

It adds one deferred script in the footer and nothing else. Searches run on Grumeria's servers.

= Does it set cookies? =

The widget works without cookies. Search and click statistics are only sent if you enable "Search analytics" in the settings.

== External services ==

This plugin connects your store to Grumeria (https://grumeria.com), a hosted search service operated by webpowers UG (haftungsbeschränkt), Germany.

* When an Engine ID is saved, every page of your store loads the search widget from https://grumeria.com/widget-consent-v1.js.
* When a visitor types into a search field, the search term is sent to Grumeria to return results.
* If "Search analytics" is enabled, search and click statistics are also sent to Grumeria.
* Grumeria reads your public product data from the WooCommerce Store API of your store to build the search index.

Terms of service: https://grumeria.com/terms
Privacy policy: https://grumeria.com/privacy

== Screenshots ==

1. Search results with typo tolerance and filters: "nesspreso" finds the Nespresso machines. Shown in the live demo on grumeria.com.

== Changelog ==

= 1.0.1 =
* The widget script is now loaded with wp_enqueue_script (deferred, in the footer). Requires WordPress 6.3 or later.

= 1.0.0 =
* First release: widget integration with Engine ID, feed address for the WooCommerce Store API, optional search analytics.
