<?php 

class WC_Barcode_Share_Plugin {

    private $hooks;
    private $assets;

    public function init() {

        require_once __DIR__ . '/class-hooks.php';
        require_once __DIR__ . '/class-assets.php';
        require_once __DIR__ . '/class-barcode-generator.php';

        $this->assets = new WC_Barcode_Assets();
        $this->hooks  = new WC_Barcode_Hooks();

        $this->assets->register();
        $this->hooks->register();

    }

}