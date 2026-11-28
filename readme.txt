=== Maira Filters ===
Contributors: mqplugins
Tags: filters, ajax filter, elementor, woocommerce, search
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Flexible AJAX filters for WordPress, WooCommerce, and Elementor with detailed styling controls, shared Query IDs, utility widgets, and SEO rules.

== Description ==

Maira Filters is an AJAX filtering toolkit for WordPress content, WooCommerce products, and supported Elementor content providers.

All functionality included in this WordPress.org release is free and fully functional. There are no license checks, trials, usage limits, or locked built-in features.

= What makes Maira Filters different? =

Maira Filters is designed around a visual Elementor workflow instead of requiring users to style common filter interfaces with custom code.

* Detailed Elementor styling controls for supported filter widgets, including typography, colors, spacing, borders, layouts, hover states, checked/active states, and responsive settings where supported.
* A shared Query ID workflow that lets multiple filters and utility widgets work together with the same results provider.
* Filtering support for WordPress posts, WooCommerce products, taxonomies, custom fields, archives, and manual data sources where supported by the selected filter type.
* Multiple filter types in one interface, including checkbox, select, range, date, radio, rating, alphabet, search, and visual filters.
* Supporting widgets for sorting, active filters, active tags, pagination, removing filters, and Apply / Reset controls.
* Archive-aware behavior and URL-state support for filterable content.
* SEO Rules settings for filtered states and filter sitemap generation.
* Theme-independent frontend markup designed to inherit site styling while still exposing detailed Elementor controls.

= Filter types =

* Checkbox List
* Select
* Range
* Check Range
* Date Range
* Date Period
* Radio
* Rating
* Alphabet
* Search
* Visual Filter

= Elementor widgets =

* Maira Checkbox List Filter
* Maira Select Filter
* Maira Range Filter
* Maira Check Range Filter
* Maira Date Range Filter
* Maira Date Period Filter
* Maira Radio Filter
* Maira Rating Filter
* Maira Alphabet Filter
* Maira Search Filter
* Maira Visual Filter
* Maira Filters Results Grid
* Maira Sorting Filter
* Maira Active Filters
* Maira Active Tags
* Maira Pagination
* Maira Remove Filters
* Maira Apply / Reset

= Key features =

* AJAX, page reload, and mixed filtering modes where supported.
* Shared Query ID workflow for connecting multiple filters to the same provider.
* Taxonomy, manual input, posts, and custom-field data sources where supported by the selected filter type.
* Elementor styling controls for supported filter widgets.
* Search, More/Less, dropdown, scrolling, hierarchy, and other display options where supported.
* Active filter and active tag widgets.
* Sorting and pagination widgets.
* Apply / Reset and Remove Filters controls.
* URL structure settings.
* SEO Rules and sitemap-related settings.
* Provider preloader and accessibility settings.
* WooCommerce compatibility settings.

== Source Code ==

The complete human-readable JavaScript and CSS source files are included in this plugin package. These are the same files loaded by WordPress at runtime, not separate minified or compiled copies:

* `assets/front.js` — frontend filtering, AJAX requests, and filter interactions.
* `assets/admin.js` — administrative filter builder and settings interactions.
* `assets/front.css` — frontend filter and utility widget styles.
* `assets/admin.css` — administrative interface styles.
* `assets/widget-icons.css` — Elementor widget icon styles.

PHP source, including the code that generates inline settings scripts and styles, is available in `maira-filters.php` and `includes/`. The JavaScript and CSS files can be edited directly. No compilation, bundling, or minification step is required to run the plugin. WordPress and installed integrations provide their own dependencies; no separate compiled JavaScript or CSS library is bundled in this package.

== Installation ==

1. Upload the `maira-filters` folder to `/wp-content/plugins/`, or install the plugin ZIP from Plugins > Add New > Upload Plugin.
2. Activate Maira Filters from the Plugins screen.
3. Create and configure filters from the Maira Filters admin area.
4. In Elementor, add Maira Filters widgets and use matching Query IDs for filters and their target provider.
5. Configure provider, URL, SEO, AJAX, accessibility, preloader, and WooCommerce options from Maira Filters settings as needed.

== Frequently Asked Questions ==

= Is Maira Filters free? =

Yes. All functionality included in this WordPress.org release is free and fully functional.

= Does it work with Elementor? =

Yes. Maira Filters includes dedicated Elementor filter and utility widgets. Provider availability depends on the widgets and features installed in your Elementor setup.

= Does it work with WooCommerce? =

Yes. Maira Filters includes WooCommerce-related filtering and compatibility options. Availability of individual data sources depends on your WordPress and WooCommerce configuration.

= How do I connect multiple filters to the same results? =

Use the same Query ID on the filters and the target provider/widget so they share the same filtering state.

= Are filters applied with AJAX? =

AJAX filtering is supported for compatible providers. Individual widgets can also expose page reload or mixed behavior where available.

= Does the plugin execute downloaded code or provide a code editor? =

No. Maira Filters does not provide PHP or JavaScript code editors and does not download executable code from external services.

== Screenshots ==

1. Maira Filters admin filter types.
2. Filter configuration interface.
3. Maira Filters Elementor widgets.
4. Elementor style controls.
5. Maira Filters settings.
6. SEO Rules configuration.

== Changelog ==

= 1.0.3 =
* Reformatted all bundled JavaScript and CSS into human-readable source files, with no intended behavior or styling changes.
* Documented source locations and the absence of a required build step.

= 1.0.2 =
* Fixed Plugin Check escaping and URL parsing notices.
* Fixed More/Less behavior for grouped taxonomy filters so Visible Items counts top-level parent groups instead of child checkboxes.
* Preserved normal Visible Items behavior for ungrouped checkbox/radio filters.
* Added Elementor Show More / Less text color, hover color, and typography controls.
* Improved Elementor live preview refresh for More/Less controls.


= 1.0.0 =
* Prepared the full free release for WordPress.org distribution under the Maira Filters brand.
* All included filter types and utility widgets are available without licensing or feature locks.
* Updated WordPress identifiers and stored-data prefixes to use the distinctive `mairafilters_` prefix.
* Moved inline JavaScript and CSS output to WordPress enqueue APIs.
* Improved input sanitization and frontend output escaping for WordPress.org compatibility.
* Preserved existing Elementor styling controls and filtering behavior.

== Upgrade Notice ==

= 1.0.3 =
Includes readable JavaScript and CSS source and source-code documentation.
