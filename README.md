# Elementor Basic Gallery Pagination

Adds a new Elementor widget named **Basic Gallery Pagination** in the Basic category.

## Key point
If **Items Per Page** is set to `20`, only the first 20 image elements are rendered on the initial page load. Other pages are loaded through WordPress AJAX only when the visitor clicks a pagination number.

## Install
1. Upload `elementor-basic-gallery-pagination.zip` in WordPress: Plugins → Add New → Upload Plugin.
2. Activate the plugin.
3. Edit a page with Elementor.
4. Search for **Basic Gallery Pagination**.

## Requirements
- WordPress
- Elementor active
- PHP 7.4+

## Notes
- The widget intentionally keeps the selected attachment IDs in the page HTML so pagination can request later pages, but it does not output or load all image tags/URLs on first load.
- Supports media-file links and Elementor lightbox attributes.
