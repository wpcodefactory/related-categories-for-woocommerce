=== Related Categories for WooCommerce: Category Links, Grid & Block ===
Contributors: wpcodefactory, anbinder, karzin, omardabbas
Tags: woocommerce, related categories, product categories, internal linking, category grid
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.0.2
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Show related product categories on WooCommerce product and category pages, so shoppers find the shelves next to the one they are on.

== Description ==

**Related Categories for WooCommerce** adds a "Related categories" section to your product pages, your category pages, or both. Shoppers who like a rain jacket see Shirts, Men and Boots, not only more jackets.

The section prints normal links, with no slider and no JavaScript, so it works with your theme and helps shoppers and search engines move between your categories.

### Works by itself, or by hand ###

* **Automatic:** categories next to it, subcategories and parent categories, found through your category tree.
* **By hand:** choose the related categories of each category in Products > Categories.
* **Shops without subcategories:** show your main categories instead of an empty space.
* **Closest first:** the nearest categories come first. Or sort by name, number of products, ID, slug, menu order or random.

### Looks like your shop ###

* Image grid, simple list or pills. All use your theme's colors and fonts.
* Your own heading, number of categories, columns and place on the page.
* Your own HTML template for full control.
* Works with block themes: add the "Related Categories" block anywhere in the product or category template.
* Also as a sidebar widget and as shortcodes: `[alg_wc_related_categories_single]` and `[alg_wc_related_categories_loop]`.

### See it before your shoppers do ###

* **Preview:** pick a product or a category and see its section, with the reason each category is there, or why the page shows nothing.

### Related Categories for WooCommerce Pro ###

[Related Categories for WooCommerce Pro](https://wpfactory.com/item/related-categories-for-woocommerce/) adds:

* **Link map:** all your categories in one table. See what each page shows, find categories nobody links to, and edit many at once.
* **AI suggestions** in the link map. You check them, then save. Uses WPFactory AI credits.
* Related categories chosen **per product**, **per tag** and **per brand** or other group.
* **WPML and Polylang:** choose the categories once and use them in every language.

== Installation ==

1. Go to Plugins > Add New, search for "Related Categories for WooCommerce" and install it.
2. Activate the plugin. The section shows on your product pages right away.
3. Change it in WPFactory > Related Categories.

== Frequently Asked Questions ==

= I activated the plugin. Where do I see it? =

Open a product page: the section is below the description. To see why a page shows certain categories, or none, use WPFactory > Related Categories > Preview.

= Can I choose the related categories myself? =

Yes. Edit a category in Products > Categories and fill in "Related categories". With Pro you can also choose them per product, tag and brand, or for all categories in one table.

= Can I show it on category pages too? =

Yes. Switch it on in WPFactory > Related Categories > Category pages.

= Does it work with block themes? =

Yes. The section shows by itself, and there is a "Related Categories" block for the Site Editor.

= Does it slow my shop down? =

It adds no JavaScript to your shop. For very large category trees you can let the plugin remember the lists in the Tools tab.

= Does your plugin support multi-language? =

Yes. Use the `[alg_wc_related_categories_translate]` shortcode in the heading or the templates for WPML and Polylang. Example: `[alg_wc_related_categories_translate lang="DE" lang_text="Verwandte Kategorien" not_lang_text="Related categories"]`.

= I updated from version 2. Did my pages change? =

Your settings stay the same, they moved to WPFactory > Related Categories. Since 3.0.2, categories you switched off no longer show, so some lists can be shorter.

== Screenshots ==

1. Related Categories for WooCommerce - Frontend.

== Changelog ==

= 3.0.2 - 28/12/2026 =
* Fix - The product's own categories no longer show when that option is off.
* Fix - "Categories next to it" no longer brings back parent categories or subcategories that are switched off.
* Fix - Preview: Other main categories are named correctly.
* Fix - "Transients" are cleared on every plugin update.
* Dev - Pro: WPFactory Key Manager - Library updated (to v1.1.3).

= 3.0.1 - 26/12/2026 =
* Dev - Settings screens use the plain WordPress look, with a new header bar. Settings, options and shop pages stay the same.

= 3.0.0 - 23/12/2026 =
* New - One screen at WPFactory > Related Categories. The old WooCommerce settings tab opens it.
* New - Preview: pick a product or category to see its section and why each category is there, or why it is empty.
* New - Choose related categories by hand for each category (was Pro).
* New - List and pills looks, next to the image grid. The heading has its own field.
* New - "Related Categories" block for block themes.
* New - "Closest first" order, and main categories for shops without subcategories. On for new shops, optional for current ones.
* New - Pro: Link map. All categories in one table with what each page shows, categories nobody links to, and bulk editing.
* New - Pro: AI suggestions in the link map (WPFactory AI credits). Nothing is saved until you click Save.
* New - Pro: Pick brands and other groups from a list instead of typing.
* Fix - An empty or 0 "Columns" value, or a wrong shortcode setting, no longer breaks the page.
* Fix - "Transients" now follow edits, can be cleared, and no longer mix the lists of tags and brands.
* Fix - Saving in the free version no longer switches off Pro settings.
* Fix - A widget that was added but not edited showed nothing.
* Fix - SVG icons in your own template are kept.
* Fix - Pro: Categories chosen per tag or brand show when all automatic options are off.
* Fix - Pro: The shortcode with a product ID uses that product's own categories.
* Fix - Pro: "Always show first" no longer lists a tag or brand as a category.
* Fix - Pro: Polylang products without a main language version keep their chosen categories.
* Dev - Pro: WPFactory AI library added (v1.8.0).
* Dev - Requires WordPress 6.0 and PHP 7.4.
* Tested up to: 7.2.

= 2.1.1 - 23/11/2026 =
* WC tested up to: 11.3.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.4).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.7).

= 2.1.0 - 17/09/2026 =
* Dev - Output escaped.
* Dev - Input sanitized.
* Dev - Nonces added.
* Dev - User capability checks added.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.2).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.5).
* Dev - WPFactory Key Manager - Library updated (to v1.1.1).
* WC tested up to: 11.1.
* Tested up to: 7.1.

= 2.0.2 - 24/05/2026 =
* WC tested up to: 10.7.
* Tested up to: 7.0.

= 2.0.1 - 02/09/2025 =
* WC tested up to: 10.1.

= 2.0.0 - 20/06/2025 =
* Fix - Translation loading fixed.
* Fix - Deprecated "Creation of dynamic property".
* Dev - WPFactory Key Manager - Move to the `init` hook.
* Dev - Security - Escape output.
* Dev - Code refactoring.
* Dev - Coding standards improved.

= 1.9.9 - 18/06/2025 =
* Fix - Meta boxes were missing.
* Dev - Improved WPFactory menu.

= 1.9.8 - 13/06/2025 =
* Fix - Deprecated "Creation of dynamic property".
* Dev - Added key manager.
* Dev - Added WPFactory menu.
* WC tested up to: 9.9.
* Tested up to: 6.8.

= 1.9.7 - 31/07/2023 =
* WC tested up to: 9.1.
* Tested up to: 6.6.

= 1.9.6 - 26/09/2023 =
* WC tested up to: 8.1.
* Tested up to: 6.3.
* Update plugin logo, banner.

= 1.9.5 - 02/07/2023 =
* Dev - "High-Performance Order Storage (HPOS)" compatibility.

= 1.9.4 - 18/06/2023 =
* WC tested up to: 7.8.
* Tested up to: 6.2.

= 1.9.3 - 14/11/2022 =
* WC tested up to: 7.1.
* Tested up to: 6.1.
* Readme.txt updated.
* Deploy script added.

= 1.9.2 - 13/04/2022 =
* Dev - Single - Position Options - "Before single product" and "After single product" positions added.
* WC tested up to: 6.4.
* Tested up to: 5.9.

= 1.9.1 - 15/11/2021 =
* Dev - Developers - `alg_wc_related_categories_single_product_category_ids` filter added.
* Dev - Settings - Descriptions updated.
* WC tested up to: 5.9.

= 1.9.0 - 22/09/2021 =
* Fix - Possible PHP parse error fixed.
* Dev - All admin settings input is properly sanitized now.
* Dev - Plugin is initialized on the `plugins_loaded` action now.
* Dev - Code refactoring.
* WC tested up to: 5.7.
* Tested up to: 5.8.

= 1.8.1 - 06/05/2021 =
* Fix - Template Options - Template type - Custom - "Hide empty" option fixed.
* WC tested up to: 5.2.

= 1.8.0 - 16/03/2021 =
* Fix - Frontend - `output_related_categories_single()` - `global $product` removed.
* Dev - Advanced - "Transients" options added.
* Dev - Archives - Relate Options - Current - "Always show first" option added.
* Dev - Archives - Template Options - Template type: Custom - `%is_active%` placeholder added.
* Dev - Archives - Advanced - "Visibility" option added. Same option added to the "Related Categories: Archives" widget settings as well.
* Dev - Widget - 'Override "Relate Options" in widget settings' option added.
* Dev - Widget - Template Options - Default values updated.
* Dev - Widget - Settings restyled (section titles added).
* Dev - Settings - Relate Options - Section split into "Relate Options" and "Relate Manually".
* Dev - Settings - Descriptions updated.
* Dev - Settings - `alg_wc_related_categories_after_save_settings` action added.
* Dev - Code refactoring.
* WC tested up to: 5.1.
* Tested up to: 5.7.

= 1.7.0 - 17/01/2021 =
* Fix - Image Options - Image size - Was applied only if the "Placeholder image" option was not empty. This is fixed now.
* Fix - Loading "per product" and "per category" settings only if section ("Single" or "Archives") is enabled.
* Dev - Relate Options - "Per tag" option added.
* Dev - Relate Options - "Per custom taxonomy" option added.
* Dev - Position Options - "Widget" option added.
* Dev - Template Options - "Template type", "Template type: Custom" and "Template type: Custom: Glue" options added.
* Dev - Image Options - "Remove image" option added.
* Dev - Shortcodes - Atts are now customizable in `[alg_wc_related_categories_single]` and `[alg_wc_related_categories_loop]` shortcodes.
* Dev - Localization - `load_plugin_textdomain()` moved to the `init` action.
* Dev - Admin settings descriptions updated.
* Dev - Code refactoring.
* Dev - Developers - `alg_wc_related_categories_single` and `alg_wc_related_categories_loop` filters added.
* WC tested up to: 4.9.

= 1.6.0 - 17/12/2020 =
* Dev - Advanced - "Multi-language" options added.
* Dev - Settings - Order by - Description updated.
* Dev - Code refactoring.
* Dev - Free plugin version released.

= 1.5.0 - 14/12/2020 =
* Dev - General Options - Order by - "Count" option added.
* Dev - Image Options - "Image size" option added.
* Dev - Image Options - "Placeholder image" option added.
* WC tested up to: 4.8.
* Tested up to: 5.6.

= 1.4.0 - 17/04/2020 =
* Fix - Settings - Per product - Bug (when empty "Categories" value is not being saved) fixed.
* Dev - Relate Options - Siblings - "Include grandparents" option added (defaults to `yes`).
* Dev - Relate Options - Siblings - "Include top-level" option added (defaults to `no`).
* Dev - Relate Options - Siblings - "Include grandchildren" option added (defaults to `yes`).
* Dev - Relate Options - Children - "Include grandchildren" option added (defaults to `yes`).
* Dev - Relate Options - Parents - "Include grandparents" option added (defaults to `yes`).
* Dev - Single - Advanced Options - 'Hide "Related products"' option added.
* Dev - Settings - Restyled (`show_if_checked` properties added).
* Dev - Settings - "Reset settings" notice updated.
* Dev - Admin action link description updated.
* Dev - Code refactoring.
* Requires at least: 4.7.
* WC tested up to: 4.0.
* Tested up to: 5.4.

= 1.3.3 - 19/02/2020 =
* Dev - `get_related_categories_single()` - Additional `$product` safe checks added (produced log errors on some servers).

= 1.3.2 - 31/01/2020 =
* Fix - Relate Options - Siblings - Current category removed.
* Dev - `[alg_wc_related_categories_single]` and `[alg_wc_related_categories_loop]` shortcodes added (and "Disable" option added to "Position" in both single and archives settings).
* Dev - Admin settings descriptions updated.

= 1.3.1 - 30/01/2020 =
* Dev - Archives - Position - "Before main content" and "After main content" positions added.

= 1.3.0 - 22/01/2020 =
* Dev - "Archives" options section added.
* Dev - "General" options section renamed to "Single".
* Dev - "Plugin enabled" option removed.
* Dev - Code refactoring.
* WC tested up to: 3.9.

= 1.2.0 - 21/01/2020 =
* Dev - Relate Options - "Per category" option added.
* Dev - Relate Options - Per product - "Override" option added.
* Dev - Code refactoring.

= 1.1.0 - 03/01/2020 =
* Dev - Code refactoring.
* Dev - Admin settings descriptions updated.
* WC tested up to: 3.8.
* Tested up to: 5.3.

= 1.0.0 - 13/05/2019 =
* Initial Release.

== Upgrade Notice ==

= 3.0.2 =
Categories you switched off no longer show, so some lists can be shorter.

= 3.0.1 =
The settings screens use the plain WordPress look. Your settings and shop pages stay the same.

= 3.0.0 =
New screen with a preview, a block, and categories chosen by hand. Your settings and shop pages stay the same.

= 1.0.0 =
This is the first release of the plugin.
