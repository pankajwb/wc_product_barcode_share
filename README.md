# wc_product_barcode_share
On shop page and single product page:  
1. A barcode icon appears near Add to Cart
2. Clicking it opens a popup
3. Popup shows barcode of product URL
4. User can:  screenshot it  share it
5. Scanning the barcode opens the product page

Plugin Structure:

wc-product-barcode-share/
├── assets/
│   ├── css/
│   │   └── style.css            # Plugin stylesheets
│   └── js/
│       └── barcode.js           # Frontend barcode logic
├── includes/
│   ├── class-assets.php         # Enqueues CSS and JS
│   ├── class-barcode-generator.php # Core barcode logic
│   ├── class-hooks.php          # Action and filter management
│   └── class-plugin.php         # Main plugin controller class
└── wc-product-barcode-share.php # Main plugin entry point


