<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Barang</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {
            background: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        #reader {
            max-width: 500px;
            margin: auto;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand"
           href="<?= base_url('dashboard'); ?>">

            Sistem Keuangan

        </a>

        <a
            href="<?= base_url('barang'); ?>"
            class="btn btn-light">

            Kembali

        </a>

    </div>

</nav>


<div class="container mt-4">

    <div class="card">

        <div class="card-body">

            <h3 class="mb-4">

                <i class="bi bi-plus-circle"></i>

                Tambah Barang

            </h3>


            <?php if ($this->session->flashdata('error')): ?>

                <div class="alert alert-danger">

                    <?= $this->session->flashdata('error'); ?>

                </div>

            <?php endif; ?>


            <!-- SCANNER -->

            <div class="mb-4">

                <label class="form-label">
                    Scan Barcode
                </label>

                <div class="mb-3">

                    <button
                        type="button"
                        class="btn btn-primary"
                        onclick="mulaiScanner()">

                        <i class="bi bi-camera"></i>

                        Scan Barcode Kamera

                    </button>

                </div>


                <div id="reader"
                     style="display:none;">
                </div>


                <button
                    type="button"
                    id="btnStop"
                    class="btn btn-danger mt-3"
                    style="display:none;"
                    onclick="stopScanner()">

                    Tutup Kamera

                </button>

            </div>


            <!-- FORM -->

            <form
                method="post"
                action="<?= base_url('barang/simpan'); ?>">


                <div class="mb-3">

                    <label class="form-label">
                        Kode Barang / Barcode
                    </label>

                    <input
                        type="text"
                        name="kode_barang"
                        id="kode_barang"
                        class="form-control"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Nama Barang
                    </label>

                    <input
                        type="text"
                        name="nama_barang"
                        class="form-control"
                        required>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <input
                            type="text"
                            name="kategori"
                            class="form-control"
                            required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Satuan
                        </label>

                        <select
                            name="satuan"
                            class="form-control"
                            required>

                            <option value="">
                                -- Pilih Satuan --
                            </option>

                            <option value="pcs">
                                pcs
                            </option>

                            <option value="kg">
                                kg
                            </option>

                            <option value="liter">
                                liter
                            </option>

                            <option value="botol">
                                botol
                            </option>

                            <option value="dus">
                                dus
                            </option>

                            <option value="pack">
                                pack
                            </option>

                        </select>

                    </div>

                </div>


                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Stok
                        </label>

                        <input
                            type="number"
                            name="stok"
                            class="form-control"
                            value="0"
                            min="0"
                            required>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Stok Minimum
                        </label>

                        <input
                            type="number"
                            name="stok_minimum"
                            class="form-control"
                            value="5"
                            min="0"
                            required>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Harga Beli
                        </label>

                        <input
                            type="number"
                            name="harga_beli"
                            class="form-control"
                            min="0"
                            required>

                    </div>

                </div>


                <div class="mb-4">

                    <label class="form-label">
                        Harga Jual
                    </label>

                    <input
                        type="number"
                        name="harga_jual"
                        class="form-control"
                        min="0"
                        required>

                </div>


                <button
                    type="submit"
                    class="btn btn-success">

                    <i class="bi bi-save"></i>

                    Simpan Barang

                </button>


                <a
                    href="<?= base_url('barang'); ?>"
                    class="btn btn-secondary">

                    Batal

                </a>

            </form>

        </div>

    </div>

</div>


<script
    src="https://unpkg.com/html5-qrcode"
    type="text/javascript">
</script>


<script>

let scanner = null;


// =====================================================
// MULAI SCANNER
// =====================================================

function mulaiScanner()
{
    document
        .getElementById('reader')
        .style.display = 'block';

    document
        .getElementById('btnStop')
        .style.display = 'inline-block';


    scanner = new Html5Qrcode("reader");


    scanner.start(

        {
            facingMode: "environment"
        },

        {
            fps: 10,

            qrbox: {
                width: 300,
                height: 150
            }
        },

        function(decodedText, decodedResult)
        {

            // Masukkan barcode ke form
            document
                .getElementById('kode_barang')
                .value = decodedText;


            alert(
                "Barcode berhasil dibaca:\n" +
                decodedText
            );


            stopScanner();

        },

        function(errorMessage)
        {

            // Abaikan error scan sementara

        }

    ).catch(function(err)
    {

        console.error(err);

        alert(
            "Kamera tidak dapat digunakan."
        );

    });
}


// =====================================================
// STOP SCANNER
// =====================================================

function stopScanner()
{

    if (scanner) {

        scanner.stop()
            .then(function()
            {

                scanner.clear();

                document
                    .getElementById('reader')
                    .style.display = 'none';

                document
                    .getElementById('btnStop')
                    .style.display = 'none';

            })
            .catch(function(err)
            {

                console.error(err);

            });

    }

}

</script>

</body>

</html>