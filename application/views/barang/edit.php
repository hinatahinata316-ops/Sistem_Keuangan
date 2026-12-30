<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Barang</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <span class="navbar-brand">
            Sistem Keuangan
        </span>

        <a
            href="<?= base_url('barang'); ?>"
            class="btn btn-light">

            Kembali

        </a>

    </div>

</nav>


<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-body">

            <h3 class="mb-4">
                Edit Data Barang
            </h3>


            <?php if ($this->session->flashdata('error')): ?>

                <div class="alert alert-danger">

                    <?= $this->session->flashdata('error'); ?>

                </div>

            <?php endif; ?>


            <form
                method="post"
                action="<?= base_url('barang/update/' . $barang->id_barang); ?>">


                <div class="mb-3">

                    <label class="form-label">
                        Kode Barang / Barcode
                    </label>

                    <input
                        type="text"
                        name="kode_barang"
                        class="form-control"
                        value="<?= html_escape($barang->kode_barang); ?>"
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
                        value="<?= html_escape($barang->nama_barang); ?>"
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
                            value="<?= html_escape($barang->kategori); ?>"
                            required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Satuan
                        </label>

                        <input
                            type="text"
                            name="satuan"
                            class="form-control"
                            value="<?= html_escape($barang->satuan); ?>"
                            required>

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
                            value="<?= $barang->stok; ?>"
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
                            value="<?= $barang->stok_minimum; ?>"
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
                            value="<?= $barang->harga_beli; ?>"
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
                        value="<?= $barang->harga_jual; ?>"
                        required>

                </div>


                <button
                    type="submit"
                    class="btn btn-success">

                    Simpan Perubahan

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

</body>

</html>