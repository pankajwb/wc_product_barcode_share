document.addEventListener("DOMContentLoaded", function () {

    const buttons = document.querySelectorAll(".wc-barcode-share");

    buttons.forEach(button => {

        button.addEventListener("click", function(){

            const url = this.dataset.url;

            const popup = this.nextElementSibling;

            popup.style.display = "block";

            const svg = popup.querySelector(".barcode");

            JsBarcode(svg, url, {
                format: "CODE128",
                width: 2,
                height: 80
            });

        });

    });

});