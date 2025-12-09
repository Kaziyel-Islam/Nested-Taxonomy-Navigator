<?php
/**
 * Plugin Name: Nested Taxonomy Navigator
 * Description: Nested Taxonomy Navigator for Elementor.
 * Version: 1.0.0
 * Author: Kaziyel Islam
 * Author URI: https://www.linkedin.com/in/kaziyel-islam/
 * Text Domain: ntn-addon
 *
 * Requires Plugins: elementor
 * Elementor tested up to: 3.33.3
 * Elementor Pro tested up to: 3.33.3
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once __DIR__ . '/plugin.php';

Kaz_Ntn_Elementor_Widgets\Plugin::instance();

?>


