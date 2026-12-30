<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= isset($title) ? $title : 'Data Pengeluaran'; ?> - Sistem Keuangan Maulida</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">


    <style>

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f7fb;
            color: #172033;
        }

        .sidebar {

            position: fixed;

            top: 0;
            left: 0;

            width: 255px;
            height: 100vh;

            background: linear-gradient(
                180deg,
                #111827 0%,
                #0f172a 100%
            );

            color: white;

            padding: 18px 14px;

            overflow-y: auto;

            z-index: 1000;
        }

        .sidebar-brand {

            padding: 12px 5px 24px;

            text-align: center;

            border-bottom:
                1px solid rgba(255,255,255,0.10);

            margin-bottom: 20px;
        }

        .brand-icon {

            width: 62px;
            height: 62px;

            margin: 0 auto 12px;

            border-radius: 18px;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #3b82f6
                );

            display: flex;

            align-items: center;
            justify-content: center;
        }

        .brand-icon i {
            font-size: 30px;
        }

        .sidebar-brand h4 {

            margin: 0;

            font-size: 19px;

            font-weight: 700;
        }

        .sidebar-brand small {

            color: #94a3b8;

            font-size: 12px;
        }

        .menu-title {

            color: #64748b;

            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 1px;

            font-weight: 700;

            margin:
                18px 10px 8px;
        }

        .sidebar a {

            display: flex;

            align-items: center;

            gap: 12px;

            color: #cbd5e1;

            text-decoration: none;

            padding: 11px 13px;

            border-radius: 10px;

            margin-bottom: 5px;

            font-size: 14px;

            transition: all 0.25s ease;
        }

        .sidebar a i {

            width: 23px;

            font-size: 18px;

            text-align: center;
        }

        .sidebar a:hover {

            background:
                rgba(255,255,255,0.07);

            color: white;

            transform:
                translateX(3px);
        }

        .sidebar a.active {

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #3b82f6
                );

            color: white;

            box-shadow:
                0 8px 18px
                rgba(37, 99, 235, 0.25);
        }

        .logout {

            margin-top: 25px;

            padding-top: 15px;

            border-top:
                1px solid
                rgba(255,255,255,0.10);
        }

        .logout a {

            color:
                #fca5a5 !important;
        }

        .main {

            margin-left: 255px;

            min-height: 100vh;
        }

        .topbar {

            height: 76px;

            background: white;

            border-bottom:
                1px solid #e5e7eb;

            padding:
                0 30px;

            display: flex;

            align-items: center;

            justify-content:
                space-between;

            position: sticky;

            top: 0;

            z-index: 900;
        }

        .topbar-left h5 {

            margin: 0;

            font-size: 18px;

            font-weight: 700;
        }

        .topbar-left small {

            color: #94a3b8;

            font-size: 12px;
        }

        .topbar-right {

            display: flex;

            align-items: center;

            gap: 18px;
        }

        .user-info {

            display: flex;

            align-items: center;

            gap: 10px;
        }

        .user-icon {

            width: 42px;

            height: 42px;

            background: #eff6ff;

            color: #2563eb;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;
        }

        .user-text strong {

            display: block;

            font-size: 13px;
        }

        .user-text small {

            color: #94a3b8;

            font-size: 11px;
        }

        .content {

            padding: 30px;
        }

        .page-header {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            margin-bottom: 25px;
        }

        .page-header h4 {

            margin: 0;

            font-size: 22px;

            font-weight: 700;
        }

        .page-header p {

            margin: 5px 0 0;

            color: #94a3b8;

            font-size: 13px;
        }

        .btn-tambah {

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #3b82f6
                );

            color: white;

            border: none;

            border-radius: 10px;

            padding: 11px 18px;

            font-size: 13px;

            text-decoration: none;

            display: inline-flex;

            align-items: center;

            gap: 8px;

            transition: 0.2s;
        }

        .btn-tambah:hover {

            color: white;

            transform:
                translateY(-2px);

            box-shadow:
                0 8px 18px
                rgba(37,99,235,0.25);
        }

        .card-custom {

            background: white;

            border:
                1px solid #e8edf3;

            border-radius: 16px;

            box-shadow:
                0 5px 18px
                rgba(15,23,42,0.035);

            overflow: hidden;
        }

        .card-header-custom {

            padding: 20px 22px;

            border-bottom:
                1px solid #eef2f7;

            display: flex;

            align-items: center;

            justify-content:
                space-between;
        }

        .card-header-custom h6 {

            margin: 0;

            font-size: 15px;

            font-weight: 700;
        }

        .table {

            margin: 0;
        }

        .table thead th {

            background: #f8fafc;

            color: #64748b;

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: .5px;

            padding: 15px;

            border: none;
        }

        .table tbody td {

            padding: 15px;

            vertical-align: middle;

            font-size: 13px;

            border-color: #f1f5f9;
        }

        .nominal {

            color: #dc2626;

            font-weight: 700;
        }

        .badge-kategori {

            background: #fee2e2;

            color: #dc2626;

            padding: 6px 10px;

            border-radius: 8px;

            font-size: 11px;
        }

        .btn-hapus {

            background: #fee2e2;

            color: #dc2626;

            border: none;

            border-radius: 8px;

            padding: 7px 10px;

            text-decoration: none;

            font-size: 12px;
        }

        .btn-hapus:hover {

            background: #fecaca;

            color: #b91c1c;
        }

        .alert {

            border-radius: 10px;

            font-size: 13px;
        }

        .empty-data {

            text-align: center;

            padding: 50px 20px;

            color: #94a3b8;
        }

        .empty-data i {

            font-size: 45px;

            display: block;

            margin-bottom: 12px;
        }

        @media(max-width: 768px) {

            .sidebar {

                position: relative;

                width: 100%;

                height: auto;
            }

            .main {

                margin-left: 0;
            }

            .content {

                padding: 15px;
            }

            .page-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
====================================================== -->

<div class="sidebar">


    <div class="sidebar-brand">

        <div class="brand-icon">

            <i class="bi bi-shop"></i>

        </div>

        <h4>
            Sistem Keuangan
        </h4>

        <small>
            Toko Sembako Maulida
        </small>

    </div>


    <div class="menu-title">
        Menu Utama
    </div>


    <a href="<?= base_url('dashboard'); ?>">

        <i class="bi bi-grid-1x2-fill"></i>

        <span>
            Dashboard
        </span>

    </a>


    <a href="<?= base_url('kategori_transaksi'); ?>">

        <i class="bi bi-tags"></i>

        <span>
            Kategori Transaksi
        </span>

    </a>


    <a href="<?= base_url('barang'); ?>">

        <i class="bi bi-box-seam"></i>

        <span>
            Barang / Stok
        </span>

    </a>


    <a href="<?= base_url('transaksi'); ?>">

        <i class="bi bi-cart-check"></i>

        <span>
            Transaksi
        </span>

    </a>


    <!-- PENGELUARAN AKTIF -->

    <a
        href="<?= base_url('pengeluaran'); ?>"
        class="active"
    >

        <i class="bi bi-cash-stack"></i>

        <span>
            Pengeluaran
        </span>

    </a>


    <a href="<?= base_url('piutang'); ?>">

        <i class="bi bi-receipt"></i>

        <span>
            Piutang
        </span>

    </a>


    <div class="menu-title">
        Laporan
    </div>


    <a href="<?= base_url('laporan/laba_rugi'); ?>">

        <i class="bi bi-graph-up-arrow"></i>

        <span>
            Laporan Laba Rugi
        </span>

    </a>


    <a href="<?= base_url('laporan/arus_kas'); ?>">

        <i class="bi bi-cash-stack"></i>

        <span>
            Laporan Arus Kas
        </span>

    </a>


    <a href="<?= base_url('laporan/neraca'); ?>">

        <i class="bi bi-bar-chart-fill"></i>

        <span>
            Neraca
        </span>

    </a>


    <div class="logout">

        <a href="<?= base_url('auth/logout'); ?>">

            <i class="bi bi-box-arrow-right"></i>

            <span>
                Logout
            </span>

        </a>

    </div>

</div>


<!-- =====================================================
     MAIN
====================================================== -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">

            <h5>
                Pengeluaran
            </h5>

            <small>
                Sistem Keuangan Maulida
            </small>

        </div>


        <div class="topbar-right">

            <div class="user-info">

                <div class="user-icon">

                    <i class="bi bi-person-fill"></i>

                </div>

                <div class="user-text">

                    <strong>

                        <?= isset($nama) && $nama != ''
                            ? $nama
                            : 'Administrator'; ?>

                    </strong>

                    <small>

                        <?= isset($role) && $role != ''
                            ? $role
                            : 'Admin'; ?>

                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <!-- HEADER -->

        <div class="page-header">

            <div>

                <h4>
                    Data Pengeluaran
                </h4>

                <p>
                    Kelola seluruh data pengeluaran Toko Sembako Maulida.
                </p>

            </div>


            <a
                href="<?= base_url('pengeluaran/tambah'); ?>"
                class="btn-tambah"
            >

                <i class="bi bi-plus-lg"></i>

                Tambah Pengeluaran

            </a>

        </div>


        <!-- FLASH MESSAGE -->

        <?php if ($this->session->flashdata('success')): ?>

            <div class="alert alert-success">

                <i class="bi bi-check-circle-fill"></i>

                <?= $this->session->flashdata('success'); ?>

            </div>

        <?php endif; ?>


        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger">

                <i class="bi bi-exclamation-circle-fill"></i>

                <?= $this->session->flashdata('error'); ?>

            </div>

        <?php endif; ?>


        <!-- TABLE -->

        <div class="card-custom">


            <div class="card-header-custom">

                <h6>

                    <i class="bi bi-cash-stack me-2"></i>

                    Daftar Pengeluaran

                </h6>


                <span class="text-muted"
                      style="font-size:12px;">

                    <?= isset($pengeluaran)
                        ? count($pengeluaran)
                        : 0; ?>

                    Data

                </span>

            </div>


            <div class="table-responsive">

                <table class="table">

                    <thead>

                        <tr>

                            <th width="60">
                                No
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Kategori
                            </th>

                            <th>
                                Keterangan
                            </th>

                            <th>
                                Nominal
                            </th>

                            <th width="100">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php if (!empty($pengeluaran)): ?>


                            <?php $no = 1; ?>


                            <?php foreach ($pengeluaran as $row): ?>


                                <tr>


                                    <td>
                                        <?= $no++; ?>
                                    </td>


                                    <td>

                                        <?= date(
                                            'd-m-Y',
                                            strtotime($row->tanggal)
                                        ); ?>

                                    </td>


                                    <td>

                                        <span class="badge-kategori">

                                            <?= htmlspecialchars(
                                                $row->nama_kategori
                                                ?? '-'
                                            ); ?>

                                        </span>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $row->keterangan
                                            ?? '-'
                                        ); ?>

                                    </td>


                                    <td class="nominal">

                                        Rp
                                        <?= number_format(
                                            $row->nominal,
                                            0,
                                            ',',
                                            '.'
                                        ); ?>

                                    </td>


                                    <td>

                                        <a
                                            href="<?= base_url(
                                                'pengeluaran/hapus/'
                                                . $row->id_pengeluaran
                                            ); ?>"
                                            class="btn-hapus"
                                            onclick="return confirm(
                                                'Yakin ingin menghapus data pengeluaran ini?'
                                            );"
                                        >

                                            <i class="bi bi-trash"></i>

                                            Hapus

                                        </a>

                                    </td>

                                </tr>


                            <?php endforeach; ?>


                        <?php else: ?>


                            <tr>

                                <td
                                    colspan="6"
                                    class="empty-data"
                                >

                                    <i class="bi bi-wallet2"></i>

                                    Belum ada data pengeluaran.

                                    <br>

                                    <small>
                                        Klik tombol
                                        "Tambah Pengeluaran"
                                        untuk menambahkan data.
                                    </small>

                                </td>

                            </tr>


                        <?php endif; ?>


                    </tbody>

                </table>

            </div>

        </div>


        <!-- FOOTER -->

        <div class="text-center text-muted mt-4"
             style="font-size:11px;">

            Sistem Keuangan Maulida
            &copy;
            <?= date('Y'); ?>

        </div>


    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>