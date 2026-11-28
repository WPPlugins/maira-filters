<?php
/**
 * Plugin Name: Maira Filters
 * Description: Flexible AJAX filtering for WordPress, WooCommerce and Elementor with visual styling controls.
 * Version: 1.0.3
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Maira Filters
 * License: GPL-2.0-or-later
 * Text Domain: maira-filters
 */
if (!defined('ABSPATH')) exit;

define('MAIRAFILTERS_VERSION','1.0.3');
define('MAIRAFILTERS_FILE',__FILE__);
define('MAIRAFILTERS_DIR',plugin_dir_path(__FILE__));
define('MAIRAFILTERS_URL',plugin_dir_url(__FILE__));

require_once MAIRAFILTERS_DIR.'includes/class-mairafilters-plugin.php';
MAIRAFILTERS_Plugin::instance();
