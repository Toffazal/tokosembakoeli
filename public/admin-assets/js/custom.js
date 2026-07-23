$(function () {
    "use strict";

    $(".preloader").fadeOut();
    // this is for close icon when navigation open in mobile view
    $(".nav-toggler").on("click", function () {
        $("#main-wrapper").toggleClass("show-sidebar");
        $(".nav-toggler i").toggleClass("ti-menu");
    });
    $(".search-box a, .search-box .app-search .srh-btn").on(
        "click",
        function () {
            $(".app-search").toggle(200);
            $(".app-search input").focus();
        },
    );

    // ==============================================================
    // Resize all elements
    // ==============================================================
    $("body, .page-wrapper").trigger("resize");
    $(".page-wrapper").delay(20).show();

    //****************************
    /* This is for the mini-sidebar if width is less then 1170*/
    //****************************
    var setsidebartype = function () {
        var width =
            window.innerWidth > 0 ? window.innerWidth : this.screen.width;
        if (width < 1170) {
            $("#main-wrapper").attr("data-sidebartype", "mini-sidebar");
        } else {
            $("#main-wrapper").attr("data-sidebartype", "full");
        }
    };
    $(window).ready(setsidebartype);
    $(window).on("resize", setsidebartype);
});

function printDiv(divName) {
    const printElement = document.getElementById(divName);
    if (!printElement) {
        console.error("Element not found: " + divName);
        return;
    }

    const tables = printElement.querySelectorAll("table");
    const dataTablesInstances = [];

    tables.forEach((table) => {
        if ($.fn.DataTable.isDataTable(table)) {
            const dt = $(table).DataTable();
            dataTablesInstances.push({
                element: table,
                settings: dt.settings()[0],
            });
            dt.destroy();
        }
    });

    // Duplikat DOM untuk mengganti elemen <canvas> (Chart.js) dengan gambar <img>
    const clonedElement = printElement.cloneNode(true);
    const originalCanvases = printElement.querySelectorAll("canvas");
    const clonedCanvases = clonedElement.querySelectorAll("canvas");

    originalCanvases.forEach((origCanvas, index) => {
        try {
            const img = document.createElement("img");
            img.src = origCanvas.toDataURL("image/png");
            img.style.width = "100%";
            img.style.height = "auto";
            img.style.maxHeight = "300px";
            img.style.display = "block";

            if (clonedCanvases[index] && clonedCanvases[index].parentNode) {
                clonedCanvases[index].parentNode.replaceChild(
                    img,
                    clonedCanvases[index],
                );
            }
        } catch (e) {
            console.warn("Gagal konversi canvas ke image: ", e);
        }
    });

    const iframe = document.createElement("iframe");
    iframe.style.position = "fixed";
    iframe.style.right = "0";
    iframe.style.bottom = "0";
    iframe.style.width = "0";
    iframe.style.height = "0";
    iframe.style.border = "none";

    let stylesHtml = "";
    document
        .querySelectorAll('link[rel="stylesheet"], style')
        .forEach((node) => {
            stylesHtml += node.outerHTML;
        });

    iframe.onload = function () {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
        setTimeout(() => {
            if (document.body.contains(iframe)) {
                document.body.removeChild(iframe);
            }
        }, 500);
    };

    iframe.srcdoc =
        "<!DOCTYPE html><html><head><title>" +
        document.title +
        "</title>" +
        stylesHtml +
        "<style>" +
        "@media print {" +
        "  .no-print { display: none !important; }" +
        "  body, html, #printable-area, .row, .col-12, .col-md-6, .card, .card-body, .white-box {" +
        "    background: #ffffff !important;" +
        "    background-color: #ffffff !important;" +
        "    box-shadow: none !important;" +
        "    border: none !important;" +
        "  }" +
        "  body { color: #000000 !important; font-family: sans-serif; }" +
        "  img { max-width: 100% !important; }" +
        "}" +
        "</style>" +
        "</head><body>" +
        clonedElement.innerHTML +
        "</body></html>";

    document.body.appendChild(iframe);

    setTimeout(() => {
        dataTablesInstances.forEach((item) => {
            $(item.element).DataTable(item.settings);
        });
    }, 200);
}
