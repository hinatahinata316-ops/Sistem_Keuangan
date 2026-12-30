
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Barang - Sistem Keuangan Maulida</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f5f7fb;
        }

        .navbar {
            margin-bottom: 25px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .stok-rendah {
            background: #fff3cd;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand"
           href="<?= base_url('dashboard'); ?>">

            <i class="bi bi-shop"></i>
            Sistem Keuangan Maulida

        </a>

        <a href="<?= base_url('dashboard'); ?>"
           class="btn btn-light">

            <i class="bi bi-house"></i>
            Dashboard

        </a>

    </div>
</nav>


<div class="container">

    <!-- JUDUL -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>
                <i class="bi bi-box-seam"></i>
                Data Barang / Stok
            </h2>

            <p class="text-muted mb-0">
                Kelola data barang dan stok toko.
            </p>

        </div>

        <a href="<?= base_url('barang/tambah'); ?>"
           class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>
            Tambah Barang

        </a>

    </div>


    <!-- ALERT SUCCESS -->
    <?php if ($this->session->flashdata('success')): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle"></i>

            <?= $this->session->flashdata('success'); ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- ALERT ERROR -->
    <?php if ($this->session->flashdata('error')): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-triangle"></i>

            <?= $this->session->flashdata('error'); ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- TABEL DATA BARANG -->
    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="mb-0">
                    <i class="bi bi-list-ul"></i>
                    Daftar Barang
                </h5>

                <span class="badge bg-primary">
                    Total Barang: <?= !empty($barang) ? count($barang) : 0; ?>
                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">

                        <tr>
                            <th>No</th>
                            <th>Kode Barcode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($barang)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($barang as $b): ?>

                                <tr class="<?= ($b->stok <= $b->stok_minimum) ? 'stok-rendah' : ''; ?>">

                                    <td>
                                        <?= $no++; ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= html_escape($b->kode_barang); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= html_escape($b->nama_barang); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($b->kategori); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($b->satuan); ?>
                                    </td>

                                    <td>

                                        <?php if ($b->stok <= $b->stok_minimum): ?>

                                            <span class="badge bg-danger">
                                                <?= $b->stok; ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-success">
                                                <?= $b->stok; ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>
                                        <?= $b->stok_minimum; ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format($b->harga_beli, 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format($b->harga_jual, 0, ',', '.'); ?>
                                    </td>

                                    <td>

                                        <a href="<?= base_url('barang/edit/' . $b->id_barang); ?>"
                                           class="btn btn-warning btn-sm"
                                           title="Edit Barang">

                                            <i class="bi bi-pencil"></i>

                                        </a>

                                        <a href="<?= base_url('barang/hapus/' . $b->id_barang); ?>"
                                           class="btn btn-danger btn-sm"
                                           title="Hapus Barang"
                                           onclick="return confirm('Yakin ingin menghapus barang ini?');">

                                            <i class="bi bi-trash"></i>

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="10" class="text-center py-4">

                                    <i class="bi bi-box-seam fs-1 text-muted"></i>

                                    <br>

                                    <span class="text-muted">
                                        Belum ada data barang.
                                    </span>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
