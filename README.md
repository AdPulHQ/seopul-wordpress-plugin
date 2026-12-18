# SEOPul WordPress Plugin

Official WordPress plugin for integrating **SEOPul Textlinks**, **Auto Guest Post**, and **Webhooks** with zero coding required.

## Requirements

- WordPress `>= 6.0`
- PHP `>= 7.4`

## Installation

### WordPress Plugin Directory (Recommended)

1. In WordPress Admin, open **Plugins → Add New**.
2. Search for **SEOPul** or visit [wordpress.org/plugins/seopul](https://wordpress.org/plugins/seopul/).
3. Click **Install Now** and **Activate**.

### GitHub Release Archive

Download the latest ZIP from [GitHub Releases](https://github.com/AdPulHQ/seopul-wordpress-plugin/releases/latest) (`seopul-wordpress-plugin-latest.zip`) and upload it via **Plugins → Add New → Upload Plugin**.

## Configuration

1. Open **SEOPul** in WordPress Admin.
2. Enter your **Domain Key** from the SEOPul Publisher Dashboard.
3. Configure Textlink placements (`top`, `body`, `footer`, `breadcrumb`, `sidebar`) or use `[seopul_textlink position="footer"]`.
4. Configure your **Auto Guest Post** URL prefix (for example `gposts`) and save settings.
5. Optionally set your **Webhook Token** in the **Webhook** tab and point SEOPul webhooks to:
   - `POST https://yourdomain.com/{prefix}/_seopul/webhook`
   - or `POST https://yourdomain.com/wp-json/seopul/v1/webhook`

## Verification

```bash
curl -i -H "X-Domain-Key: YOUR_DOMAIN_KEY" "https://yourdomain.com/gposts/_seopul/health"
```

## Documentation

Full integration documentation is available at [docs.seopul.com/publisher/domain-integration](https://docs.seopul.com/publisher/domain-integration).

## License

GPL-2.0-or-later
