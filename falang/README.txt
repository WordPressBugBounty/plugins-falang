=== Falang multilanguage for WordPress ===
Contributors: sbouey
Donate link: www.faboba.com/falangw/
Tags: multilingual, translation, translate, bilingual, localization
Requires at least: 4.7
Tested up to: 7.1
Requires PHP: 5.6
Stable tag: 1.4.10
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Translate WordPress manually or with Google, DeepL, Azure or ChatGPT. Supports WooCommerce. Original content remains unchanged.

== Description ==

Falang is a multilanguage plugin for WordPress. It allows you to translate an existing WordPress site to other languages. Falang natively supports WooCommerce (product, variation, category, tag, attribute, etc.)
You can use translation services such as Google, Azure, DeepL (Pro), or ChatGPT (Pro) to assist you.
= Free vs Pro =

Pro version:
- Enabled popup translation for (menu/post,product...)
- ChatGPT translation service
- DeepL translation service
- Translate/configure WooCommerce email
- has on-site support and language filtering - [documentation](https://www.faboba.com/en/wordpress/falang-for-wordpress/documentation/134-how-to-use-lang-filtering.html)
- WP User Manager
- YITH WooCommerce Compare
- WC Product addons
- CookieYes
- and more....

= Concept =

* Easy setup
* Supports all languages supported by WordPress (RTL and LTR)
* Translate additional plugins like WooCommerce, Yoast SEO, etc.
* You can use Google, Azure, Lingvanex to help you with the translation (DeepL services available in Pro version)
* Translation are set in the meta, the original content is not modified.
* When you add a language in Falang, WP language packages are automatically downloaded and updated
* Easy to use: Translate Posts, Pages, Menus, Categories from the plugin or linked from the WP interface
* Translate Posts and Terms permalinks
* Displays the default language if the content is not yet translated
* The Language Switcher widget is configurable to display flags and/or language names
* Language Switcher can be put in Menu, Header, Footer, Sidebars
* Image captions, alt text and other media text translation without duplicating the media files
* Language Code directly in the URL
* No extra database tables created, no content duplication
* Very good website speed performance (low impact)
* Contains translations for IT, FR, DE, ES, NL
* Falang is not meant for WordPress multisite installations!

= Falang's goal is to let you translate everything on your page =

* Taxonomies
* Menu items
* Theme and plugin strings
* Custom fields
* Page builder content
* Widgets
* Shortcode outputs
* URL slugs
* WooCommerce products
* Page title and description
* Image alt text and captions

= Quick start video =


Falang and Falang for Elementor Lite
_(English version)_
[youtube https://youtu.be/ZEgIMY5mock]

_(French version with english subtitles)_
[youtube https://youtu.be/BibeMgPEgME]

= Also available =

* Falang WPML Importer [Falang WPML Importer](https://wordpress.org/plugins/falang-wpml-importer/)
* Falang Q-Importer [qTranslateX to Falang](https://wordpress.org/plugins/falang-q-importer/)
* Falang for Divi [Falang for Divi](https://wordpress.org/plugins/falang-for-divi-lite/)
* Falang for Elementor [Falang for Elementor](https://wordpress.org/plugins/falang-for-elementor-lite/)
* Falang for WPBakery [Falang for WPBakery](https://wordpress.org/plugins/falang-for-wpbakery-lite/)
* Falang for YooTheme [Falang for YOOtheme](https://wordpress.org/plugins/falang-for-yootheme-lite/)

= Falang integration =

* My Agile Privacy

== Installation ==

1. Upload the entire Falang folder to the /wp-content/plugins/ directory or install from WP Plugins
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Add languages
4. Set the default language (main language of your site)
5. Add the  Language Switcher to your site (by shortcode or menu) [Documentation for language switcher](https://www.faboba.com/en/wordpress/falang-for-wordpress/documentation/119-how-to-configure-language-switcher.html)
6. Translate your post / pages / menus etc. to the other languages

== Frequently Asked Questions ==

* Is Falang Translate free?
Yes, but without on-site support.
Purchased licenses come with 1 year on-site support.

* Where to find help?
  First time users should read the [Falang - Documentation](https://www.faboba.com/falangw/), which explains the basics (with screenshots - in English).

== Screenshots ==

1. The Post Listing translation panel
2. The Post translation panel
3. The Language Listing panel

== Changelog ==
1.4.10 (2026/12/08)
* Added:  use permanent redirect (301) for uncanonical url, keep 302 when autodetect is enabled
* Security: Fixed a stored cross-site scripting (XSS) vulnerability in the Post Options popup (custom field value sample, attribute breakout), exploitable by Contributor-level users. Update strongly recommended for all users.
* Security: Escaped custom field and term meta keys and value samples in the post type and taxonomy options popups.
* Security: Fixed a cross-site request forgery (CSRF) vulnerability in option translations that could lead to privilege escalation (site registration enabled with an administrator default role). Update strongly recommended for all users.
* Security: Security sensitive WordPress options (registration, roles, site URLs, active plugins and theme, salts…) can no longer be translated, and existing translations of these options are ignored.
* Security: Added a nonce check when deleting an option translation.
* Security release: fixes a CSRF that could lead to privilege escalation and a stored XSS. Update immediately.
* Fixed: Yoast schema - WebPage isPartOf / about not localized for WebPage, CollectionPage, SearchResultsPage... (only ItemPage was handled), the reference to the WebSite / Organization @id was broken
* Fixed: Yoast schema - WebPage name not translated (now uses the same translation as the title tag)
* Fixed: Yoast schema - WebPage description not translated (now uses the same translation as the meta description)
* Fixed: Yoast twitter:title and twitter:description not translated
* Fixed: Yoast schema - wrong urls when the default language slug is displayed in urls

1.4.9 (2026/12/03)
* Security: Fixed a stored cross-site scripting (XSS) vulnerability in the Translate Menus editor (post title of the linked page, attribute breakout). Update strongly recommended for all users.
* Security: Escaped all outputs in the post, ACF, menu, term, option and string translation screens.
* Security: Added a nonce and capability check when saving a menu item translation.
* Fixed: translator not working in the menu item popup (Falang Pro)

1.4.8 (2026/11/26)
* Security: Fixed a privilege escalation issue in the WooCommerce lost-password flow. The redirect URL taken from the request is now validated and limited to the site's own domain. Update strongly recommended for all users.
* Security: Fixed a reflected cross-site scripting (XSS) issue on the post translation edit screen (pt-filter and paged parameters).
* Security: Hardened request parameter sanitization and escaped form and link URLs in the translation, menu, language and settings admin screens.
* Fixed: Lost-password redirection on sites installed in a subfolder
* Fixed: Fatal error on the translation list when the paged parameter is not numeric
* Fixed: Translated page slugs now work for private pages
* Fixed: Rewrite rules are now flushed when a page is published, made private, unpublished or trashed, so translated slugs are available right away (including scheduled pages published by WP-Cron)
* Removed: Unused code in the translation list table and the menu translation screen

1.4.7 (2026/11/06)
* Fixed: 404 Yootheme (wp-activate) black list filter + keep YOOtheme routes unchanged
* Fixed: Warning on Woocommerce Filter
* Fixed: Security fix for a stored XSS in term translations. Update recommended for all users.
* Fixed:  ignore requests where the handled query vars are not strings (?name[0]=jetpack_options)

* 1.4.6 (2026/08/12)
* Security: Fixed stored cross-site scripting (XSS) in term translation
* Fixed: Terms not displaying correctly in Rank Math SEO (added labels to the languages group)
* Fixed: Slash (/) now allowed in custom post type archive link settings
* Removed: Unnecessary filter on Rank Math title
* Compatibility: WordPress 7.1

* 1.4.5 (2026/08/19)
* Improved Yoast product category translations
* Added translation support for new Yoast metadata
* Fixed YOOtheme rewrite rules with invalid language slugs

* 1.4.4 (2026/06/11)
* fix chatCPT translation
* WordPress 7.0 compatible

* 1.4.3 (2026/05/18)
* security fix

* 1.4.2 (2026/05/07)
* add filter menu item by language (Pro)
* fix warning display on hreflang (post not set)
* change flush to soft on post update.

* 1.4.1 (2026/03/18)
* display hreflang only for cpt not set to a specific langauge
* fix dynamic warning

* 1.4.0 (2026/01/26)
* add ChatGPT translation service (Pro)
* improve DeepL translation service (Pro)
* change tips display link color and fadOut
* WordPress 6.9 compatible

* 1.3.68 (2025/12/03)
* fix meta translation with serialised object

== Known issues ==
* The WooCommerce attribute slug doesn't have to be translated

== Upgrade Notice ==
* No notice yet
