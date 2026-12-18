=== SEOPul ===
Contributors: seopul
Tags: seo, backlinks, guest posts, textlinks, link building
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.2.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Integrate your WordPress site with SEOPul to automatically sync textlinks and auto guest posts. No coding required.

== Description ==

SEOPul connects your WordPress site to the SEOPul platform, enabling:

* **Automatic textlink sync** — fetch approved textlinks from SEOPul and display them in your chosen placements (header, body, footer, breadcrumb, sidebar).
* **Auto Guest Post hosting** — serve guest posts from SEOPul on your domain via clean rewrite URLs (for example `/gposts/your-post-slug`).
* **Webhook cache invalidation** — receive authenticated webhook notifications from SEOPul to clear caches immediately when content changes.
* **Stale-while-revalidate caching** — fast page loads with configurable cache TTL and fail-open fallback.
* **Shortcode & Widget** — display textlinks anywhere with `[seopul_textlink position="footer"]` or the sidebar widget.

= External Services =

This plugin connects to the SEOPul API to retrieve textlinks and guest post content configured in your SEOPul publisher account.

* **Service:** SEOPul API (`https://api.seopul.com`)
* **Data sent:** Your configured Domain Key and request parameters (such as guest post slug, pagination, and visitor IP forwarded via `X-Forwarded-For` when applicable).
* **When:** On cache miss, manual preview/check in WordPress admin, or guest post page render.
* **Terms of Service:** [https://seopul.com/terms-of-service/](https://seopul.com/terms-of-service/)
* **Privacy Policy:** [https://seopul.com/privacy-policy/](https://seopul.com/privacy-policy/)

No data is transmitted to external services beyond what is required to retrieve your approved SEOPul content.

== Installation ==

1. Install **SEOPul** directly from **Plugins → Add New** in WordPress, or upload the ZIP file via **Plugins → Add New → Upload Plugin**.
2. Activate the plugin through the **Plugins** menu.
3. Open **SEOPul** in the WordPress admin sidebar.
4. Enter your **Domain Key** from the SEOPul Publisher Dashboard.
5. Enable your desired Textlink placements and/or configure your Auto Guest Post URL prefix.
6. Optionally configure your Webhook Token in the **Webhook** tab for instant cache invalidation.
7. Save settings.

== Frequently Asked Questions ==

= Where do I find my Domain Key? =

Log in to your SEOPul Publisher Dashboard and open **Domains → Manage Domain**. Your Domain Key is displayed in the Domain Integration section.

= How do I display guest posts on a custom page? =

Configure your Guest Post URL Prefix in **SEOPul → Auto Guest Post**, optionally select a display page, and add the `[seopul_guestpost_list]` shortcode to that page.

= How do I verify the plugin connection? =

After configuring your Domain Key and Guest Post URL Prefix, click **Check Connection** in the SEOPul Publisher Dashboard or call `GET https://yourdomain.com/{prefix}/_seopul/health` with the `X-Domain-Key` header.

== Changelog ==

= 1.2.0 =
* Added unified prefix webhook route `POST /{prefix}/_seopul/webhook` alongside `/wp-json/seopul/v1/webhook` with selective cache invalidation.
* Added authenticated health check endpoint `GET /{prefix}/_seopul/health` reporting `guest_post`, `textlink`, and `webhook` capabilities.
* Standardized WordPress.org text domain (`seopul`), default production API endpoint (`https://api.seopul.com`), and external services documentation.

= 1.1.0 =
* Added authenticated health check endpoint and Textlink v2 payload support.

= 1.0.0 =
* Initial release with Textlink placements, Auto Guest Post routing, shortcode, widget, and webhook support.
