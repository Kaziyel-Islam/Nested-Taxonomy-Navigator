<?php
namespace Kaz_Ntn_Elementor_Widgets\Includes;

if ( ! defined( 'ABSPATH' ) ) exit;

class Widget_Loader {

    public function init() {
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
    }

    public function register_widgets( $widgets_manager ) {

        require_once NTN_PATH . 'includes/widgets/class-ntn-widget.php';

        $widgets_manager->register( new \Kaz_Ntn_Elementor_Widgets\Widgets\Ntn_Widget() );
    }
}