// =========================================================================
// HELPER: DETEKSI PERANGKAT MOBILE / DESKTOP
// =========================================================================
function isMobileDevice() {
    return /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
}

// =========================================================================
// CETAK VIA WEB BLUETOOTH (MOBILE)
// =========================================================================
function printViaBluetooth(teks) {
    if (!navigator.bluetooth) {
        alert(
            "Web Bluetooth tidak didukung di browser ini. Pastikan menggunakan Chrome/Edge Android dan koneksi HTTPS.",
        );
        return;
    }

    const SPP_SERVICE_UUID = "00001101-0000-1000-8000-00805f9b34fb";

    navigator.bluetooth
        .requestDevice({
            acceptAllDevices: true,
            optionalServices: [SPP_SERVICE_UUID],
        })
        .then((device) => device.gatt.connect())
        .then((server) => server.getPrimaryService(SPP_SERVICE_UUID))
        .then((service) => service.getCharacteristic(SPP_SERVICE_UUID))
        .then((characteristic) => {
            const encoder = new TextEncoder("utf-8");
            return characteristic.writeValue(encoder.encode(teks));
        })
        .then(() => console.log("Proses cetak Bluetooth sukses."))
        .catch((err) => {
            console.error("Gagal cetak via Bluetooth:", err);
            alert("Koneksi printer Bluetooth gagal: " + err.message);
        });
}

// =========================================================================
// CETAK VIA QZ TRAY (DESKTOP)
// =========================================================================
function printViaQZTray(isiInvoice, printerName) {
    if (typeof qz === "undefined") {
        alert(
            "QZ Tray tidak tersedia. Pastikan file qz-tray.js sudah dimuat di halaman ini.",
        );
        return;
    }

    qz.websocket
        .connect()
        .then(() => qz.printers.find(printerName))
        .then((printer) => {
            if (!printer)
                throw new Error("Printer tidak ditemukan di sistem desktop.");
            const qzConfig = qz.configs.create(printer);
            return qz.print(qzConfig, isiInvoice);
        })
        .then(() => qz.websocket.disconnect())
        .catch((err) => {
            console.error("Gagal cetak via QZ Tray:", err);
            if (
                err.message.includes("not found") ||
                err.message.includes("tidak ditemukan")
            ) {
                alert(
                    "Printer tidak ditemukan. Pastikan nama printer di konfigurasi sudah sesuai dengan di Control Panel.",
                );
            } else {
                alert(
                    "Gagal mencetak. Pastikan aplikasi QZ Tray di desktop sudah dijalankan.",
                );
            }
        });
}

// =========================================================================
// PRINT STRUK TRANSAKSI (THERMAL)
// Desktop -> QZ Tray | Mobile -> Web Bluetooth
// =========================================================================
window.printTransaksiThermal = function (id) {
    const config = window.transaksiConfig || {};

    fetch(`${config.printThermalUrl}/${id}/print-thermal`)
        .then((response) => response.json())
        .then((data) => {
            const mobile = isMobileDevice();
            console.log(
                mobile
                    ? "Mendeteksi perangkat mobile. Menggunakan Web Bluetooth..."
                    : "Mendeteksi perangkat desktop. Menggunakan QZ Tray...",
            );

            if (mobile) {
                let teks = "";
                teks += "\x1B\x40";
                teks += "\x1B\x61\x01";
                teks += "\x1B\x21\x30";
                teks += "\n" + data.namaWebsite.toUpperCase() + "\n";
                teks += "\x1B\x21\x00";
                if (data.deskripsi) teks += data.deskripsi + "\n";
                if (data.alamat) teks += data.alamat + "\n";
                teks += "\x1B\x61\x00";
                teks += "==============================\n";
                teks += "Kode   : " + data.kodeTransaksi + "\n";
                teks += "Tanggal: " + data.tanggal + "\n";
                teks += "Hari   : " + data.hari + " / " + data.waktu + "\n";
                teks += "Kasir  : " + data.kasir + "\n";
                teks += "------------------------------\n";

                data.items.forEach(function (item) {
                    teks += item.nama + "\n";
                    teks +=
                        "  " +
                        item.qty +
                        " x Rp" +
                        Math.round(parseFloat(item.harga)).toLocaleString(
                            "id-ID",
                        ) +
                        " = Rp" +
                        Math.round(parseFloat(item.subtotal)).toLocaleString(
                            "id-ID",
                        ) +
                        "\n\n";
                });

                teks += "------------------------------\n";
                teks +=
                    "TOTAL     : Rp" +
                    Math.round(parseFloat(data.total)).toLocaleString("id-ID") +
                    "\n";
                teks +=
                    "BAYAR     : Rp" +
                    Math.round(parseFloat(data.bayar)).toLocaleString("id-ID") +
                    "\n";
                teks +=
                    "KEMBALIAN : Rp" +
                    Math.round(parseFloat(data.kembalian)).toLocaleString(
                        "id-ID",
                    ) +
                    "\n";
                teks += "------------------------------\n";
                teks += "\x1B\x61\x01";
                teks += "TERIMA KASIH\n";
                teks += "\x1D\x56\x41";

                printViaBluetooth(teks);
            } else {
                const isiInvoice = [
                    "\x1B\x40",
                    "\x1B\x61\x01",
                    "\x1B\x21\x30",
                    "\n",
                    data.namaWebsite.toUpperCase() + "\n",
                    "\x1B\x21\x00",
                ];

                if (data.deskripsi) isiInvoice.push(data.deskripsi + "\n");
                if (data.alamat) isiInvoice.push(data.alamat + "\n");

                isiInvoice.push(
                    "\x1B\x61\x00",
                    "==============================\n",
                    "Kode   : " + data.kodeTransaksi + "\n",
                    "Tanggal: " + data.tanggal + "\n",
                    "Hari   : " + data.hari + " / " + data.waktu + "\n",
                    "Kasir  : " + data.kasir + "\n",
                    "------------------------------\n",
                );

                data.items.forEach(function (item) {
                    isiInvoice.push(
                        item.nama + "\n",
                        "  " +
                            item.qty +
                            " x Rp" +
                            Math.round(parseFloat(item.harga)).toLocaleString(
                                "id-ID",
                            ) +
                            " = Rp" +
                            Math.round(
                                parseFloat(item.subtotal),
                            ).toLocaleString("id-ID") +
                            "\n\n",
                    );
                });

                isiInvoice.push(
                    "------------------------------\n",
                    "TOTAL     : Rp" +
                        Math.round(parseFloat(data.total)).toLocaleString(
                            "id-ID",
                        ) +
                        "\n",
                    "BAYAR     : Rp" +
                        Math.round(parseFloat(data.bayar)).toLocaleString(
                            "id-ID",
                        ) +
                        "\n",
                    "KEMBALIAN : Rp" +
                        Math.round(parseFloat(data.kembalian)).toLocaleString(
                            "id-ID",
                        ) +
                        "\n",
                    "------------------------------\n",
                    "\x1B\x61\x01",
                    "TERIMA KASIH\n",
                    "\x1D\x56\x41",
                );

                printViaQZTray(isiInvoice, config.printerName);
            }
        })
        .catch((err) => {
            console.error("Gagal mengambil data transaksi:", err);
            alert("Gagal mengambil data dari server.");
        });
};
