# Plandalf Checkouts for Piwigo

Add a Buy button, an inline Checkout or a Deadline timer. Sellers need a Plandalf account. Free for your first $2k in sales.

The browser loads Plandalf's script at `https://<host>/js/plandalf-sdk.js` asynchronously once on pages with an element, or on every page if enabled. No API key or server requests to Plandalf are needed. For Deadline timers use your shop's own host. See https://plandalf.com/docs/help/troubleshooting#csp for content security policy settings.

## Install

Download [v1.0.0](https://github.com/plandalf/piwigo-plandalf/releases/download/v1.0.0/piwigo-plandalf-1.0.0.zip). Extract the plandalf folder into plugins. In the admin, open Plugins, switch Plandalf on and click Settings. Plandalf host defaults to admin.plandalf.dev and accepts only subdomains of plandalf.dev. Mode defaults to Live and Load on every page defaults to off.

## Place an element

Choose Buy button to open a Checkout, Inline Checkout to show the form in the page, or Deadline timer to show a countdown. Enter the link or slug, then select Album or Photo, enter the numeric ID and choose Add placement. Repeat for more pages. Use Remove to delete a placement.

For a description tag, select the checkbox for [plandalf] and put that exact text in the matching description. Only the administrator’s saved placements for that ID can appear. In albums the element replaces the first marker. On photo pages it appears directly below the image, outside the description paragraph. The marker needs to be present on the displayed page. Remove markers before uninstalling to avoid visible text.
- Checkout link (link) accepts a slug or the final path segment of an HTTP or HTTPS link. Timer slug (timer) is required for a Deadline timer and optional on Buy buttons. Use letters, numbers, underscores and hyphens.
- Button text (label) defaults to Buy now. CSS class (class) defaults to plandalf-button. Alignment (align) accepts left, center or right.
- Opens as (frame) accepts modal (Centred box), slideout (Panel from the side), bottom (Sheet from the bottom) or fullscreen (Full screen). Checkout size (size) accepts standard, compact, wide or fullscreen.
- Shows as (frame) accepts inline (In the page), bar (Floating bar) or banner (Strip at the top of the page).
- Mode (mode) accepts live or test. Leave out for the site default. For Test, add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.

Setup guide with screenshots: https://plandalf.com/docs/websites/piwigo

## Checks and licence

Tested with Piwigo 16.5.0, PHP 8.4.19 and MariaDB 11.4: switching on, saving settings, placing and removing elements in the admin, with public pages in Chrome at 1280 and 390 pixels. No test payment was made. Run php84 test.php for the unit tests. GPL version 2.
