<?php
namespace Kaz_Ntn_Elementor_Widgets\Includes;

if ( ! defined( 'ABSPATH' ) ) exit;

use Kaz_Ntn_Elementor_Widgets\Includes\Widget_Loader;

class Plugin_Loader {

    public function __construct() {

        // Elementor loaded
        add_action( 'elementor/init', [ $this, 'init' ] );
    }

    public function init() {

        // Load widget loader
        require_once NTN_PATH . 'includes/class-ntn-widget-loader.php';

        $widget_loader = new Widget_Loader();
        $widget_loader->init();
    }
}