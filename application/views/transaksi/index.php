
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= isset($title) ? $title : 'Transaksi Penjualan'; ?> - Sistem Keuangan Maulida</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f5f7fb;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .container-box {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .total-box {
            font-size: 30px;
            font-weight: bold;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .jumlah-input {
            width: 45px;
            text-align: center;
        }

        #pesan .alert {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .container-box {
                margin-top: 15px;
            }

            .total-box {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="container-box">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-cart-check"></i>
                Transaksi Penjualan
            </h2>

            <div class="text-muted">
                Sistem Keuangan Maulida
            </div>
        </div>

        <a href="<?= base_url('dashboard'); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Dashboard
        </a>
    </div>

    <div class="row g-4">

        <!-- INPUT BARCODE -->
        <div class="col-lg-5">
            <div class="card p-4">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-upc-scan"></i>
                    Input Barcode Barang
                </h5>

                <p class="text-muted">
                    Masukkan barcode secara manual atau gunakan scanner barcode USB.
                </p>

                <label class="form-label fw-bold">
                    Barcode Barang
                </label>

                <div class="input-group">
                    <input
                        type="text"
                        id="manualBarcode"
                        class="form-control"
                        placeholder="Scan / masukkan barcode"
                        autocomplete="off">

                    <button
                        class="btn btn-dark"
                        type="button"
                        id="btnCari">

                        <i class="bi bi-search"></i>
                        Cari
                    </button>
                </div>

                <div id="pesan" class="mt-3"></div>

                <div class="alert alert-light border mt-3 mb-0">
                    <i class="bi bi-info-circle"></i>
                    Setiap barang yang berhasil masuk ke keranjang akan menghasilkan bunyi beep.
                </div>

            </div>
        </div>

        <!-- KERANJANG -->
        <div class="col-lg-7">
            <div class="card p-4">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-cart3"></i>
                    Keranjang Belanja
                </h5>

                <!-- PELANGGAN -->
                <div class="mb-3">
                    <label class="form-label">
                        Nama Pelanggan
                    </label>

                    <input
                        type="text"
                        id="namaPelanggan"
                        class="form-control"
                        placeholder="Opsional">
                </div>

                <!-- TABEL -->
                <div class="table-responsive">
                    <table class="table table-bordered" id="tabelKeranjang">

                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Barang</th>
                                <th width="120">Harga</th>
                                <th width="130">Jumlah</th>
                                <th width="140">Subtotal</th>
                                <th width="50"></th>
                            </tr>
                        </thead>

                        <tbody id="cartBody">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Keranjang masih kosong
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <!-- TOTAL -->
                <div class="border-top pt-3 mt-3">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <span class="text-muted">
                                Total Belanja
                            </span>

                            <div class="total-box" id="total">
                                Rp 0
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Uang Bayar
                            </label>

                            <input
                                type="number"
                                min="0"
                                id="bayar"
                                class="form-control form-control-lg"
                                placeholder="Masukkan uang pembayaran">
                        </div>

                    </div>

                    <!-- KEMBALIAN -->
                    <div class="alert alert-info mt-2 mb-0">
                        <div class="d-flex justify-content-between">
                            <span>Kembalian</span>

                            <strong id="kembalian">
                                Rp 0
                            </strong>
                        </div>
                    </div>

                </div>

                <!-- SIMPAN -->
                <button
                    type="button"
                    id="btnSimpan"
                    class="btn btn-success btn-lg w-100 mt-4">

                    <i class="bi bi-check-circle"></i>
                    Simpan Transaksi
                </button>

                <!-- KOSONGKAN -->
                <button
                    type="button"
                    id="btnKosongkan"
                    class="btn btn-outline-danger w-100 mt-2">

                    <i class="bi bi-trash"></i>
                    Kosongkan Keranjang
                </button>

            </div>
        </div>

    </div>
</div>


<script>

// ==================================================
// DATA KERANJANG
// ==================================================

let cart = [];

let audioContext = null;


// ==================================================
// URL SISTEM
// ==================================================

const URL_CARI_BARCODE =
    "<?= base_url('transaksi/cari_barcode'); ?>";

const URL_SIMPAN =
    "<?= base_url('transaksi/simpan'); ?>";

const URL_STRUK =
    "<?= base_url('transaksi/struk/'); ?>";


// ==================================================
// AKTIFKAN AUDIO
// ==================================================

function aktifkanAudio() {

    try {

        if (!audioContext) {

            const AudioContext =
                window.AudioContext ||
                window.webkitAudioContext;

            if (!AudioContext) {
                return;
            }

            audioContext = new AudioContext();
        }

        if (audioContext.state === 'suspended') {
            audioContext.resume();
        }

    } catch (error) {

        console.log('Audio tidak tersedia:', error);

    }
}


// ==================================================
// SUARA BEEP BARANG MASUK
// ==================================================

function bunyiBarangMasuk() {

    try {

        if (!audioContext) {
            return;
        }

        if (audioContext.state !== 'running') {
            return;
        }

        const oscillator =
            audioContext.createOscillator();

        const gain =
            audioContext.createGain();

        oscillator.connect(gain);

        gain.connect(audioContext.destination);

        oscillator.type = 'sine';

        oscillator.frequency.setValueAtTime(
            1000,
            audioContext.currentTime
        );

        gain.gain.setValueAtTime(
            0.3,
            audioContext.currentTime
        );

        gain.gain.exponentialRampToValueAtTime(
            0.001,
            audioContext.currentTime + 0.15
        );

        oscillator.start();

        oscillator.stop(
            audioContext.currentTime + 0.15
        );

    } catch (error) {

        console.log('Gagal mengeluarkan bunyi:', error);

    }
}


// ==================================================
// FORMAT RUPIAH
// ==================================================

function rupiah(angka) {

    return 'Rp ' +
        Number(angka || 0).toLocaleString('id-ID');

}


// ==================================================
// ESCAPE HTML
// ==================================================

function escapeHtml(text) {

    const div = document.createElement('div');

    div.textContent = text == null ? '' : text;

    return div.innerHTML;

}


// ==================================================
// PESAN
// ==================================================

function pesan(text, type = 'info') {

    document.getElementById('pesan').innerHTML =

        '<div class="alert alert-' +
        type +
        '">' +
        text +
        '</div>';

}


// ==================================================
// CARI BARCODE
// ==================================================

async function cariBarcode(kode) {

    kode = String(kode || '').trim();

    if (!kode) {

        pesan('Barcode masih kosong.', 'warning');

        return;

    }

    pesan('Mencari barang...', 'info');

    try {

        const response = await fetch(
            URL_CARI_BARCODE +
            '?kode_barang=' +
            encodeURIComponent(kode),
            {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        if (!response.ok) {

            throw new Error(
                'HTTP Error ' + response.status
            );

        }

        const result = await response.json();

        console.log('Hasil pencarian:', result);

        if (!result.status) {

            pesan(
                result.message || 'Barang tidak ditemukan.',
                'danger'
            );

            return;

        }

        // TAMBAHKAN BARANG
        const berhasil = tambahKeKeranjang(result.data);

        if (!berhasil) {
            return;
        }

        // BUNYI SETELAH BERHASIL MASUK
        bunyiBarangMasuk();

        pesan(
            'Barang berhasil ditambahkan: ' +
            escapeHtml(result.data.nama_barang),
            'success'
        );

        document.getElementById('manualBarcode').value = '';

        document.getElementById('manualBarcode').focus();

    } catch (error) {

        console.error('Error barcode:', error);

        pesan(
            'Tidak dapat menghubungi database. Periksa controller Transaksi.',
            'danger'
        );

    }

}


// ==================================================
// TAMBAH BARANG KE KERANJANG
// ==================================================

function tambahKeKeranjang(barang) {

    const stok = Number(barang.stok);

    const harga = Number(barang.harga_jual);

    if (stok <= 0) {

        pesan('Stok barang habis.', 'warning');

        return false;

    }

    if (harga < 0 || !Number.isFinite(harga)) {

        pesan('Harga barang tidak valid.', 'danger');

        return false;

    }

    const index = cart.findIndex(function(item) {

        return Number(item.id_barang) ===
            Number(barang.id_barang);

    });


    // BARANG SUDAH ADA

    if (index !== -1) {

        if (cart[index].jumlah >= stok) {

            pesan(
                'Jumlah barang sudah mencapai stok tersedia.',
                'warning'
            );

            return false;

        }

        cart[index].jumlah++;

    }

    // BARANG BARU

    else {

        cart.push({

            id_barang: Number(barang.id_barang),

            kode_barang: String(barang.kode_barang),

            nama_barang: String(barang.nama_barang),

            harga: harga,

            jumlah: 1,

            stok: stok

        });

    }

    renderCart();

    return true;

}


// ==================================================
// TAMPILKAN KERANJANG
// ==================================================

function renderCart() {

    const body =
        document.getElementById('cartBody');

    if (cart.length === 0) {

        body.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    Keranjang masih kosong
                </td>
            </tr>
        `;

        updateTotal();

        return;

    }

    let html = '';

    cart.forEach(function(item, index) {

        const subtotal =
            Number(item.harga) * Number(item.jumlah);

        html += `
            <tr>
                <td>${index + 1}</td>

                <td>
                    <strong>${escapeHtml(item.nama_barang)}</strong>
                    <br>
                    <small class="text-muted">
                        ${escapeHtml(item.kode_barang)}
                    </small>
                </td>

                <td>${rupiah(item.harga)}</td>

                <td>
                    <div class="input-group input-group-sm">

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="ubahJumlah(${index}, -1)">
                            −
                        </button>

                        <input
                            type="text"
                            class="form-control jumlah-input"
                            value="${item.jumlah}"
                            readonly>

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="ubahJumlah(${index}, 1)">
                            +
                        </button>

                    </div>
                </td>

                <td>
                    <strong>${rupiah(subtotal)}</strong>
                </td>

                <td>
                    <button
                        type="button"
                        class="btn btn-sm btn-danger"
                        onclick="hapusItem(${index})">

                        <i class="bi bi-trash"></i>

                    </button>
                </td>
            </tr>
        `;

    });

    body.innerHTML = html;

    updateTotal();

}


// ==================================================
// UBAH JUMLAH BARANG
// ==================================================

function ubahJumlah(index, perubahan) {

    if (!cart[index]) {
        return;
    }

    const jumlahBaru =
        Number(cart[index].jumlah) + perubahan;

    if (jumlahBaru <= 0) {

        hapusItem(index);

        return;

    }

    if (jumlahBaru > Number(cart[index].stok)) {

        pesan(
            'Jumlah melebihi stok tersedia.',
            'warning'
        );

        return;

    }

    cart[index].jumlah = jumlahBaru;

    renderCart();

}


// ==================================================
// HAPUS BARANG
// ==================================================

function hapusItem(index) {

    if (!cart[index]) {
        return;
    }

    cart.splice(index, 1);

    renderCart();

}


// ==================================================
// HITUNG TOTAL
// ==================================================

function hitungTotal() {

    let total = 0;

    cart.forEach(function(item) {

        total +=
            Number(item.harga) *
            Number(item.jumlah);

    });

    return total;

}


// ==================================================
// UPDATE TOTAL
// ==================================================

function updateTotal() {

    const total = hitungTotal();

    document.getElementById('total').innerText =
        rupiah(total);

    hitungKembalian();

}


// ==================================================
// HITUNG KEMBALIAN
// ==================================================

function hitungKembalian() {

    const total = hitungTotal();

    const bayar = Number(
        document.getElementById('bayar').value
    ) || 0;

    let kembalian = bayar - total;

    if (kembalian < 0) {
        kembalian = 0;
    }

    document.getElementById('kembalian').innerText =
        rupiah(kembalian);

}


// ==================================================
// EVENT INPUT BARCODE
// ==================================================

document.getElementById('btnCari').addEventListener(
    'click',
    function() {

        aktifkanAudio();

        const kode = document.getElementById(
            'manualBarcode'
        ).value;

        cariBarcode(kode);

    }
);


// ==================================================
// ENTER BARCODE / SCANNER USB
// ==================================================

document.getElementById('manualBarcode').addEventListener(
    'keydown',
    function(e) {

        if (e.key === 'Enter') {

            e.preventDefault();

            aktifkanAudio();

            cariBarcode(this.value);

        }

    }
);


// ==================================================
// EVENT PEMBAYARAN
// ==================================================

document.getElementById('bayar').addEventListener(
    'input',
    hitungKembalian
);


// ==================================================
// SIMPAN TRANSAKSI
// ==================================================

document.getElementById('btnSimpan').addEventListener(
    'click',
    async function() {

        aktifkanAudio();

        if (cart.length === 0) {

            pesan(
                'Keranjang masih kosong.',
                'warning'
            );

            return;

        }

        const total = hitungTotal();

        const bayar = Number(
            document.getElementById('bayar').value
        ) || 0;

        if (bayar < total) {

            pesan(
                'Uang pembayaran masih kurang. Total belanja ' +
                rupiah(total),
                'danger'
            );

            return;

        }

        const button = this;

        button.disabled = true;

        button.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

        const formData = new FormData();

        formData.append(
            'items',
            JSON.stringify(cart)
        );

        formData.append(
            'bayar',
            bayar
        );

        formData.append(
            'nama_pelanggan',
            document.getElementById('namaPelanggan').value
        );

        try {

            const response = await fetch(
                URL_SIMPAN,
                {
                    method: 'POST',
                    body: formData
                }
            );

            if (!response.ok) {

                throw new Error(
                    'HTTP Error ' + response.status
                );

            }

            const result = await response.json();

            console.log('Hasil simpan:', result);

            if (!result.status) {

                pesan(
                    result.message || 'Transaksi gagal disimpan.',
                    'danger'
                );

                return;

            }

            pesan(
                'Transaksi berhasil disimpan.',
                'success'
            );

            // CETAK STRUK

            if (result.id_transaksi) {

                window.open(
                    URL_STRUK + result.id_transaksi,
                    '_blank'
                );

            }

            // RESET DATA

            cart = [];

            document.getElementById('bayar').value = '';

            document.getElementById('namaPelanggan').value = '';

            document.getElementById('manualBarcode').value = '';

            renderCart();

            document.getElementById('manualBarcode').focus();

        } catch (error) {

            console.error('Error simpan:', error);

            pesan(
                'Terjadi kesalahan saat menyimpan transaksi.',
                'danger'
            );

        } finally {

            button.disabled = false;

            button.innerHTML =
                '<i class="bi bi-check-circle"></i> Simpan Transaksi';

        }

    }
);


// ==================================================
// KOSONGKAN KERANJANG
// ==================================================

document.getElementById('btnKosongkan').addEventListener(
    'click',
    function() {

        if (cart.length === 0) {

            pesan(
                'Keranjang sudah kosong.',
                'info'
            );

            return;

        }

        const yakin = confirm(
            'Kosongkan semua barang dari keranjang?'
        );

        if (!yakin) {
            return;
        }

        cart = [];

        renderCart();

        pesan(
            'Keranjang berhasil dikosongkan.',
            'info'
        );

    }
);


// ==================================================
// TAMPILAN AWAL
// ==================================================

renderCart();

</script>

</body>
</html>
