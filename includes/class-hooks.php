<?php

class WC_Barcode_Hooks {

    public function register() {

        add_action(
            'woocommerce_after_add_to_cart_button',
            [$this, 'render_button']
        );

        add_action(
            'woocommerce_after_shop_loop_item',
            [$this, 'render_button']
        );

    }

    public function render_button() {

        global $product;

        $url = get_permalink($product->get_id());

        echo '<span class="wc-barcode-share"
              data-url="'.$url.'">
              📷
              </span>';

        echo '<div class="wc-barcode-popup">
                <svg class="barcode"></svg>
              </div>';

    }

}