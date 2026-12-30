<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Piutang - Sistem Keuangan Maulida</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1f2937;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            padding: 25px 15px;
            z-index: 1000;
            overflow-y: auto;
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: 700;
            padding: 10px 15px 30px;
        }

        .brand small {
            display: block;
            font-size: 11px;
            color: #9ca3af;
            font-weight: 400;
            margin-top: 4px;
        }

        .brand i {
            margin-right: 8px;
        }

        .menu-title {
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 10px 15px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #d1d5db;
            padding: 13px 15px;
            margin: 5px 0;
            border-radius: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .page-title h4 {
            margin: 0;
            font-weight: 700;
        }

        .page-title small {
            color: #6b7280;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-info strong {
            display: block;
            font-size: 14px;
        }

        .user-info span {
            color: #6b7280;
            font-size: 12px;
        }

        .content {
            padding: 30px;
        }

        .welcome h3 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .welcome p {
            color: #6b7280;
        }

        .summary-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 20px;
            height: 100%;
        }

        .summary-card h6 {
            color: #6b7280;
            font-size: 13px;
        }

        .summary-card h3 {
            font-weight: 700;
            margin: 0;
        }

        .summary-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .icon-blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .icon-red {
            background: #fee2e2;
            color: #dc2626;
        }

        .icon-green {
            background: #dcfce7;
            color: #16a34a;
        }

        .data-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 25px;
            margin-top: 25px;
        }

        .data-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .data-header h5 {
            font-weight: 700;
            margin: 0;
        }

        .btn-tambah {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
            color: white;
        }

        table th {
            background: #f8fafc !important;
            font-size: 13px;
            color: #475569;
            white-space: nowrap;
        }

        table td {
            font-size: 13px;
            vertical-align: middle;
        }

        .badge-belum {
            background: #fee2e2;
            color: #dc2626;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .badge-lunas {
            background: #dcfce7;
            color: #15803d;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .btn-action {
            padding: 6px 9px;
            border-radius: 7px;
            text-decoration: none;
            display: inline-block;
            margin: 2px;
        }

        .btn-bayar {
            background: #dcfce7;
            color: #15803d;
        }

        .btn-edit {
            background: #dbeafe;
            color: #2563eb;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .footer {
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
            padding: 25px;
        }

        @media (max-width: 992px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

        }

        @media (max-width: 768px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 20px 15px;
            }

        }

    </style>

</head>


<body>


<!-- SIDEBAR -->

<div class="sidebar">

    <div class="brand">

        <i class="bi bi-wallet2"></i>

        Sistem Keuangan

        <small>
            Toko Sembako Maulida
        </small>

    </div>


    <div class="menu-title">
        Menu Utama
    </div>


    <a href="<?= base_url('dashboard'); ?>">
        <i class="bi bi-grid-1x2-fill"></i>
        Dashboard
    </a>


    <a href="<?= base_url('kategori_transaksi'); ?>">
        <i class="bi bi-tags-fill"></i>
        Kategori Transaksi
    </a>


    <a href="<?= base_url('barang'); ?>">
        <i class="bi bi-box-seam-fill"></i>
        Barang / Stok
    </a>


    <a href="<?= base_url('transaksi'); ?>">
        <i class="bi bi-cash-stack"></i>
        Transaksi
    </a>


    <div class="menu-title mt-3">
        Keuangan
    </div>


    <a href="<?= base_url('piutang'); ?>" class="active">
        <i class="bi bi-receipt"></i>
        Piutang
    </a>


    <a href="<?= base_url('laporan/laba_rugi'); ?>">
        <i class="bi bi-bar-chart-fill"></i>
        Laporan Laba Rugi
    </a>


    <a href="<?= base_url('laporan/arus_kas'); ?>">
        <i class="bi bi-graph-up-arrow"></i>
        Laporan Arus Kas
    </a>


    <a href="<?= base_url('laporan/neraca'); ?>">
        <i class="bi bi-file-earmark-text-fill"></i>
        Neraca
    </a>


    <div class="menu-title mt-3">
        Akun
    </div>


    <a href="<?= base_url('auth/logout'); ?>"
       onclick="return confirm('Apakah Anda yakin ingin logout?');">

        <i class="bi bi-box-arrow-right"></i>

        Logout

    </a>

</div>


<!-- MAIN -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">

        <div class="page-title">

            <h4>
                Piutang
            </h4>

            <small>
                Kelola piutang pelanggan Toko Sembako Maulida
            </small>

        </div>


        <div class="user-area">

            <div class="user-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="user-info">

                <strong>
                    <?= htmlspecialchars($nama ?? 'Administrator'); ?>
                </strong>

                <span>
                    <?= htmlspecialchars($role ?? 'admin'); ?>
                </span>

            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <div class="welcome">

            <h3>
                Data Piutang
            </h3>

            <p>
                Pantau utang pelanggan dan pembayaran piutang.
            </p>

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


        <!-- SUMMARY -->

        <div class="row g-4">


            <div class="col-lg-4">

                <div class="summary-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6>
                                Total Piutang
                            </h6>

                            <h3 class="text-primary">

                                Rp
                                <?= number_format(
                                    $total_piutang ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </h3>

                        </div>


                        <div class="summary-icon icon-blue">

                            <i class="bi bi-wallet2"></i>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-4">

                <div class="summary-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6>
                                Belum Lunas
                            </h6>

                            <h3 class="text-danger">
                                <?= $jumlah_belum_lunas ?? 0; ?>
                            </h3>

                        </div>


                        <div class="summary-icon icon-red">

                            <i class="bi bi-exclamation-circle"></i>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-4">

                <div class="summary-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6>
                                Sudah Lunas
                            </h6>

                            <h3 class="text-success">
                                <?= $jumlah_lunas ?? 0; ?>
                            </h3>

                        </div>


                        <div class="summary-icon icon-green">

                            <i class="bi bi-check-circle"></i>

                        </div>

                    </div>

                </div>

            </div>


        </div>


        <!-- DATA -->

        <div class="data-card">


            <div class="data-header">

                <h5>

                    <i class="bi bi-receipt text-primary"></i>

                    Daftar Piutang

                </h5>


                <a
                    href="<?= base_url('piutang/tambah'); ?>"
                    class="btn-tambah">

                    <i class="bi bi-plus-lg"></i>

                    Tambah Piutang

                </a>

            </div>


            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>No. Piutang</th>

                            <th>Pelanggan</th>

                            <th>Tanggal</th>

                            <th>Jatuh Tempo</th>

                            <th>Total</th>

                            <th>Dibayar</th>

                            <th>Sisa</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (!empty($piutang)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($piutang as $row): ?>

                            <tr>

                                <td>
                                    <?= $no++; ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= html_escape($row->no_piutang); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= html_escape($row->nama_pelanggan); ?>
                                </td>

                                <td>
                                    <?= date(
                                        'd-m-Y',
                                        strtotime($row->tanggal)
                                    ); ?>
                                </td>

                                <td>

                                    <?php if (!empty($row->jatuh_tempo)): ?>

                                        <?= date(
                                            'd-m-Y',
                                            strtotime($row->jatuh_tempo)
                                        ); ?>

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>

                                <td>
                                    Rp <?= number_format(
                                        $row->total_piutang,
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td class="text-success">
                                    Rp <?= number_format(
                                        $row->sudah_dibayar,
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td class="text-danger fw-bold">
                                    Rp <?= number_format(
                                        $row->sisa_piutang,
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td>

                                    <?php if ($row->status == 'Lunas'): ?>

                                        <span class="badge-lunas">
                                            Lunas
                                        </span>

                                    <?php else: ?>

                                        <span class="badge-belum">
                                            Belum Lunas
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if ($row->status != 'Lunas'): ?>

                                        <a
                                            href="<?= base_url('piutang/bayar/' . $row->id_piutang); ?>"
                                            class="btn-action btn-bayar"
                                            title="Bayar">

                                            <i class="bi bi-cash"></i>

                                        </a>

                                    <?php endif; ?>


                                    <a
                                        href="<?= base_url('piutang/edit/' . $row->id_piutang); ?>"
                                        class="btn-action btn-edit"
                                        title="Edit">

                                        <i class="bi bi-pencil"></i>

                                    </a>


                                    <a
                                        href="<?= base_url('piutang/hapus/' . $row->id_piutang); ?>"
                                        class="btn-action btn-delete"
                                        title="Hapus"
                                        onclick="return confirm('Yakin ingin menghapus piutang ini?');">

                                        <i class="bi bi-trash"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="10"
                                class="text-center py-5 text-muted">

                                <i class="bi bi-receipt fs-1"></i>

                                <br>

                                Belum ada data piutang.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>


    </div>


    <div class="footer">

        © <?= date('Y'); ?>

        Sistem Keuangan

        <strong>
            Toko Sembako Maulida
        </strong>

    </div>


</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>