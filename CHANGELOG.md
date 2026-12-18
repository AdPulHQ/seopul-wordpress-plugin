# Changelog

All notable changes to the SEOPul WordPress Plugin are documented in this file.

## [1.2.0]

### Added
- Unified prefix webhook route (`POST /{prefix}/_seopul/webhook`) alongside WordPress REST API endpoint (`POST /wp-json/seopul/v1/webhook`) with constant-time `X-Token` authentication and selective cache invalidation.
- Authenticated health check endpoint (`GET /{prefix}/_seopul/health`) reporting `guest_post`, `textlink`, and `webhook` capabilities.
- Automatic Textlink placements (header, body, footer, breadcrumb, sidebar) and `[seopul_textlink]` shortcode support.
- Auto Guest Post virtual rewrite routing with stale-while-revalidate caching.
