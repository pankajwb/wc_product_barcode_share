<?php
class WC_Barcode_Generator {

    public static function get_product_url($product_id) {

        return get_permalink($product_id);

    }

}
?>