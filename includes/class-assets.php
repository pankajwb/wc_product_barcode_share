<?php

class WC_Barcode_Assets {

    public function register() {

        add_action(
            'wp_enqueue_scripts',
            [$this, 'enqueue']
        );

    }

    public function enqueue() {

        wp_enqueue_script(
            'jsbarcode',
            'https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js',
            [],
            null,
            true
        );

        wp_enqueue_script(
            'wc-barcode-script',
            plugin_dir_url(__FILE__) . '../assets/js/barcode.js',
            ['jsbarcode'],
            '1.0',
            true
        );

        wp_enqueue_style(
            'wc-barcode-style',
            plugin_dir_url(__FILE__) . '../assets/css/style.css'
        );

    }

}
?>