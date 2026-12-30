<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $title; ?> - Sistem Keuangan Maulida</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #111827;
            color: white;
            padding: 25px 13px;
            overflow-y: auto;
        }

        .brand {
            padding: 5px 13px 30px;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 700;
        }

        .brand-subtitle {
            color: #94a3b8;
            font-size: 11px;
            margin-top: 4px;
        }

        .menu-title {
            color: #64748b;
            font-size: 11px;
            margin: 12px 13px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 13px;
            border-radius: 10px;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: #1e293b;
            color: white;
        }

        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar i {
            font-size: 18px;
        }

        /* MAIN */
        .main {
            margin-left: 220px;
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            height: 65px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .header-title {
            font-size: 16px;
            font-weight: 700;
        }

        .header-subtitle {
            font-size: 12px;
            color: #64748b;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 11px;
            color: #64748b;
        }

        /* CONTENT */
        .content {
            padding: 30px;
        }

        .page-title {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-description {
            color: #64748b;
            margin-bottom: 25px;
        }

        /* CARD */
        .card-custom {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-header-title {
            font-size: 18px;
            font-weight: 700;
        }

        /* BUTTON */
        .btn-tambah {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
            color: white;
        }

        /* TABLE */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody td {
            padding: 14px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .badge-pemasukan {
            background: #dcfce7;
            color: #15803d;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-pengeluaran {
            background: #fee2e2;
            color: #dc2626;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-edit {
            background: #eff6ff;
            color: #2563eb;
            border: none;
            padding: 7px 10px;
            border-radius: 7px;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .btn-hapus {
            background: #fef2f2;
            color: #dc2626;
            border: none;
            padding: 7px 10px;
            border-radius: 7px;
            text-decoration: none;
        }

        .btn-hapus:hover {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty-data {
            text-align: center;
            padding: 50px 20px !important;
            color: #94a3b8;
        }

        .empty-data i {
            font-size: 45px;
            display: block;
            margin-bottom: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand-title,
            .brand-subtitle,
            .menu-title,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
            }

            .main {
                margin-left: 70px;
            }

            .content {
                padding: 20px;
            }

            .header {
                padding: 0 15px;
            }

            .profile-name,
            .profile-role {
                display: none;
            }

            .table-responsive {
                overflow-x: auto;
            }
        }

    </style>

</head>

<body>

<!-- ===================================================== -->
<!-- SIDEBAR -->
<!-- ===================================================== -->

<div class="sidebar">

    <div class="brand">

        <div class="brand-title">
            <i class="bi bi-wallet2"></i>
            Sistem Keuangan
        </div>

        <div class="brand-subtitle">
            Toko Sembako Maulida
        </div>

    </div>


    <div class="menu-title">
        Menu Utama
    </div>


    <a href="<?= base_url('dashboard'); ?>">

        <i class="bi bi-grid-fill"></i>

        <span>Dashboard</span>

    </a>


    <a href="<?= base_url('kategori_transaksi'); ?>"
       class="active">

        <i class="bi bi-tags-fill"></i>

        <span>Kategori Transaksi</span>

    </a>


    <a href="<?= base_url('barang'); ?>">

        <i class="bi bi-box-seam-fill"></i>

        <span>Barang / Stok</span>

    </a>


    <a href="<?= base_url('transaksi'); ?>">

        <i class="bi bi-cash-stack"></i>

        <span>Transaksi</span>

    </a>


    <div class="menu-title">
        Keuangan
    </div>


    <a href="<?= base_url('piutang'); ?>">

        <i class="bi bi-journal-text"></i>

        <span>Piutang</span>

    </a>


    <a href="<?= base_url('laporan/laba_rugi'); ?>">

        <i class="bi bi-bar-chart-fill"></i>

        <span>Laporan Laba Rugi</span>

    </a>


    <a href="<?= base_url('laporan/arus_kas'); ?>">

        <i class="bi bi-graph-up-arrow"></i>

        <span>Laporan Arus Kas</span>

    </a>


    <a href="<?= base_url('laporan/neraca'); ?>">

        <i class="bi bi-file-earmark-text-fill"></i>

        <span>Neraca</span>

    </a>

</div>


<!-- ===================================================== -->
<!-- MAIN -->
<!-- ===================================================== -->

<div class="main">

    <!-- HEADER -->

    <div class="header">

        <div>

            <div class="header-title">
                <?= $title; ?>
            </div>

            <div class="header-subtitle">
                Sistem Keuangan Maulida
            </div>

        </div>


        <div class="profile">

            <div class="profile-icon">

                <i class="bi bi-person-fill"></i>

            </div>

            <div>

                <div class="profile-name">
                    <?= !empty($nama) ? $nama : 'Administrator'; ?>
                </div>

                <div class="profile-role">
                    <?= !empty($role) ? $role : 'admin'; ?>
                </div>

            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <div class="page-title">
            Kategori Transaksi
        </div>

        <div class="page-description">
            Kelola kategori pemasukan dan pengeluaran toko.
        </div>


        <!-- FLASH MESSAGE -->

        <?php if ($this->session->flashdata('success')): ?>

            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle-fill"></i>

                <?= $this->session->flashdata('success'); ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        <?php endif; ?>


        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-circle-fill"></i>

                <?= $this->session->flashdata('error'); ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        <?php endif; ?>


        <!-- CARD -->

        <div class="card-custom">

            <div class="card-header-custom">

                <div class="card-header-title">

                    <i class="bi bi-tags-fill text-primary"></i>

                    Data Kategori

                </div>


                <a href="<?= base_url('kategori_transaksi/tambah'); ?>"
                   class="btn-tambah">

                    <i class="bi bi-plus-lg"></i>

                    Tambah Kategori

                </a>

            </div>


            <!-- TABLE -->

            <div class="table-responsive">

                <table class="table">

                    <thead>

                        <tr>

                            <th width="70">
                                No
                            </th>

                            <th>
                                Nama Kategori
                            </th>

                            <th width="160">
                                Jenis
                            </th>

                            <th>
                                Keterangan
                            </th>

                            <th width="150">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (!empty($kategori)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($kategori as $row): ?>

                            <tr>

                                <td>
                                    <?= $no++; ?>
                                </td>


                                <td>

                                    <strong>
                                        <?= html_escape($row->nama_kategori); ?>
                                    </strong>

                                </td>


                                <td>

                                    <?php if ($row->jenis == 'pemasukan'): ?>

                                        <span class="badge-pemasukan">

                                            <i class="bi bi-arrow-down-left"></i>

                                            Pemasukan

                                        </span>

                                    <?php else: ?>

                                        <span class="badge-pengeluaran">

                                            <i class="bi bi-arrow-up-right"></i>

                                            Pengeluaran

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?= !empty($row->keterangan)
                                        ? html_escape($row->keterangan)
                                        : '<span class="text-muted">-</span>'; ?>

                                </td>


                                <td>

                                    <a href="<?= base_url('kategori_transaksi/edit/' . $row->id_kategori); ?>"
                                       class="btn-edit"
                                       title="Edit">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>


                                    <a href="<?= base_url('kategori_transaksi/hapus/' . $row->id_kategori); ?>"
                                       class="btn-hapus"
                                       title="Hapus"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">

                                        <i class="bi bi-trash"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5"
                                class="empty-data">

                                <i class="bi bi-tags"></i>

                                Belum ada kategori transaksi.

                                <br>

                                Silakan tambahkan kategori baru.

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

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>