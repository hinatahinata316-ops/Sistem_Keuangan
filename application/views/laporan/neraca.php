
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= isset($title) ? $title : 'Laporan Neraca'; ?>
        - Sistem Keuangan Maulida
    </title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6fb;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1e293b;
        }

        /* =========================================
           SIDEBAR
        ========================================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
            padding: 20px 15px;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #2563eb;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand-text {
            font-size: 16px;
            font-weight: 700;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 2px;
        }

        .menu-title {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 700;
            padding: 0 10px;
            margin-bottom: 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #d1d5db;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: white;
        }

        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a i {
            font-size: 17px;
            width: 20px;
        }

        .logout {
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,.1);
            padding-top: 15px;
        }

        /* =========================================
           MAIN
        ========================================= */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* =========================================
           TOPBAR
        ========================================= */

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .topbar-subtitle {
            font-size: 12px;
            color: #6b7280;
            margin-top: 2px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
        }

        .user-role {
            font-size: 11px;
            color: #6b7280;
        }

        /* =========================================
           CONTENT
        ========================================= */

        .content {
            padding: 30px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
        }

        .page-heading p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        /* =========================================
           FILTER
        ========================================= */

        .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(15,23,42,.04);
        }

        .filter-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }

        .form-control {
            border-radius: 8px;
            font-size: 13px;
        }

        .btn {
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        /* =========================================
           NERACA DIAGRAM
        ========================================= */

        .neraca-wrapper {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
        }

        .neraca-header {
            background: #173f67;
            color: white;
            border-radius: 14px;
            padding: 25px;
            text-align: center;
            margin-bottom: 30px;
        }

        .neraca-header h1 {
            font-size: 32px;
            font-weight: 800;
            margin: 0 0 5px;
            letter-spacing: 1px;
        }

        .neraca-header h3 {
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .neraca-header p {
            margin: 0;
            font-size: 14px;
            opacity: .9;
        }

        /* =========================================
           DUA BALOK
        ========================================= */

        .neraca-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            align-items: stretch;
        }

        .neraca-block {
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 8px 18px rgba(15,23,42,.12);
            border: 1px solid #dbe2ea;
        }

        /* HEADER ASET */

        .aset-header {
            background: #3b8f58;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .aset-header i {
            font-size: 38px;
            display: block;
            margin-bottom: 5px;
        }

        .aset-header h2 {
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .aset-header span {
            font-size: 14px;
        }

        /* HEADER PASIVA */

        .pasiva-header {
            background: #2f72b7;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .pasiva-header i {
            font-size: 38px;
            display: block;
            margin-bottom: 5px;
        }

        .pasiva-header h2 {
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .pasiva-header span {
            font-size: 14px;
        }

        /* =========================================
           ITEM BALOK
        ========================================= */

        .neraca-item {
            min-height: 100px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid rgba(0,0,0,.08);
        }

        .item-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .item-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .item-name {
            font-size: 16px;
            font-weight: 700;
        }

        .item-desc {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        .item-value {
            font-size: 16px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* WARNA ITEM ASET */

        .kas-item {
            background: #eefaf1;
        }

        .kas-item .item-icon {
            background: #cdebd4;
            color: #287342;
        }

        .piutang-item {
            background: #edf5ff;
        }

        .piutang-item .item-icon {
            background: #cfe2ff;
            color: #2563a8;
        }

        .persediaan-item {
            background: #fff9e5;
        }

        .persediaan-item .item-icon {
            background: #f5e4a9;
            color: #916f08;
        }

        /* KEWAJIBAN */

        .kewajiban-item {
            background: #fff0f0;
        }

        .kewajiban-item .item-icon {
            background: #ffd2d2;
            color: #bd3535;
        }

        /* EKUITAS */

        .ekuitas-title {
            background: #347abf;
            color: white;
            padding: 17px;
            text-align: center;
        }

        .ekuitas-title i {
            font-size: 28px;
            margin-right: 8px;
        }

        .ekuitas-title strong {
            font-size: 20px;
        }

        .modal-item {
            background: #edf5ff;
        }

        .modal-item .item-icon {
            background: #cfe2ff;
            color: #2563a8;
        }

        .laba-item {
            background: #edf8f0;
        }

        .laba-item .item-icon {
            background: #ccebd3;
            color: #2e7d45;
        }

        /* =========================================
           TOTAL
        ========================================= */

        .total-aset {
            background: #338653;
            color: white;
            padding: 22px;
            text-align: center;
        }

        .total-pasiva {
            background: #347abf;
            color: white;
            padding: 22px;
            text-align: center;
        }

        .total-label {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .total-value {
            font-size: 25px;
            font-weight: 900;
        }

        /* =========================================
           STATUS BALANCE
        ========================================= */

        .balance-status {
            margin-top: 25px;
            padding: 16px 20px;
            border-radius: 10px;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
        }

        .balance-ok {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .balance-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* =========================================
           FOOTER
        ========================================= */

        .print-area {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 900px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .neraca-columns {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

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
                padding: 15px;
            }

            .neraca-wrapper {
                padding: 15px;
            }

            .neraca-header h1 {
                font-size: 25px;
            }

            .neraca-item {
                padding: 15px;
            }

            .item-name {
                font-size: 14px;
            }

            .item-value {
                font-size: 13px;
            }

        }

        /* =========================================
           PRINT
        ========================================= */

        @media print {

            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .filter-card,
            .page-heading,
            .print-area,
            .btn-ubah-modal {
                display: none !important;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            .neraca-wrapper {
                box-shadow: none;
                border: none;
            }

            .neraca-columns {
                grid-template-columns: 1fr 1fr;
            }

        }

    </style>

</head>


<body>

<!-- ==========================================
     SIDEBAR
========================================== -->

<div class="sidebar">

    <div class="sidebar-brand">

        <div class="brand-icon">
            <i class="bi bi-wallet2"></i>
        </div>

        <div>

            <div class="brand-text">
                Sistem Keuangan
            </div>

            <div class="brand-subtitle">
                Toko Sembako Maulida
            </div>

        </div>

    </div>


    <div class="menu-title">
        Menu Utama
    </div>


    <a href="<?= base_url('dashboard'); ?>">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>


    <a href="<?= base_url('kategori_transaksi'); ?>">
        <i class="bi bi-tags"></i>
        Kategori Transaksi
    </a>


    <a href="<?= base_url('barang'); ?>">
        <i class="bi bi-box-seam"></i>
        Barang / Stok
    </a>


    <a href="<?= base_url('transaksi'); ?>">
        <i class="bi bi-cart3"></i>
        Transaksi
    </a>


    <a href="<?= base_url('piutang'); ?>">
        <i class="bi bi-person-lines-fill"></i>
        Piutang
    </a>


    <div class="menu-title mt-4">
        Laporan
    </div>


    <a href="<?= base_url('laporan/laba_rugi'); ?>">
        <i class="bi bi-graph-up-arrow"></i>
        Laba Rugi
    </a>


    <a href="<?= base_url('laporan/arus_kas'); ?>">
        <i class="bi bi-cash-stack"></i>
        Arus Kas
    </a>


    <a class="active"
       href="<?= base_url('laporan/neraca'); ?>">

        <i class="bi bi-bar-chart-line"></i>
        Neraca

    </a>


    <div class="logout">

        <a href="<?= base_url('auth/logout'); ?>">

            <i class="bi bi-box-arrow-right"></i>

            Keluar

        </a>

    </div>

</div>


<!-- ==========================================
     MAIN
========================================== -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">

        <div>

            <div class="topbar-title">
                Laporan Neraca
            </div>

            <div class="topbar-subtitle">
                Posisi keuangan Toko Sembako Maulida
            </div>

        </div>


        <div class="user-info">

            <div class="user-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>

                <div class="user-name">
                    <?= !empty($nama) ? htmlspecialchars($nama) : 'Administrator'; ?>
                </div>

                <div class="user-role">
                    <?= !empty($role) ? htmlspecialchars($role) : 'Admin'; ?>
                </div>

            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <!-- ======================================
             NOTIFIKASI
        ======================================= -->

        <?php if ($this->session->flashdata('success')): ?>

            <div class="alert alert-success alert-dismissible fade show"
                 role="alert">

                <i class="bi bi-check-circle-fill me-2"></i>

                <?= htmlspecialchars($this->session->flashdata('success')); ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>

            </div>

        <?php endif; ?>


        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger alert-dismissible fade show"
                 role="alert">

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                <?= htmlspecialchars($this->session->flashdata('error')); ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>

            </div>

        <?php endif; ?>


        <!-- HEADING -->

        <div class="page-heading">

            <div>

                <h2>
                    Neraca
                </h2>

                <p>
                    Ringkasan aset, kewajiban, dan ekuitas perusahaan.
                </p>

            </div>

        </div>


        <!-- FILTER -->

        <div class="filter-card">

            <div class="filter-title">

                <i class="bi bi-calendar3 me-2"></i>

                Pilih Tanggal Neraca

            </div>


            <form
                method="get"
                action="<?= base_url('laporan/neraca'); ?>"
            >

                <div class="row align-items-end">

                    <div class="col-md-4">

                        <label class="form-label">
                            Tanggal
                        </label>

                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="<?= htmlspecialchars($tanggal_akhir); ?>"
                            required
                        >

                    </div>


                    <div class="col-md-auto mt-3 mt-md-0">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            <i class="bi bi-search me-1"></i>

                            Tampilkan

                        </button>

                    </div>


                    <div class="col-md-auto mt-3 mt-md-0">

                        <button
                            type="button"
                            onclick="window.print()"
                            class="btn btn-outline-secondary"
                        >

                            <i class="bi bi-printer me-1"></i>

                            Cetak

                        </button>

                    </div>

                </div>

            </form>

        </div>


        <!-- ==========================================
             NERACA
        ========================================== -->

        <div class="neraca-wrapper">


            <!-- HEADER NERACA -->

            <div class="neraca-header">

                <h1>
                    NERACA
                </h1>

                <h3>
                    Toko Sembako Maulida
                </h3>

                <p>

                    Per tanggal

                    <?= date(
                        'd F Y',
                        strtotime($tanggal_akhir)
                    ); ?>

                </p>

            </div>


            <!-- ======================================
                 DUA BALOK
            ======================================= -->

            <div class="neraca-columns">


                <!-- ==================================
                     BALOK ASET
                =================================== -->

                <div class="neraca-block">


                    <div class="aset-header">

                        <i class="bi bi-piggy-bank"></i>

                        <h2>
                            ASET
                        </h2>

                        <span>
                            Aktiva
                        </span>

                    </div>


                    <!-- KAS -->

                    <div class="neraca-item kas-item">

                        <div class="item-left">

                            <div class="item-icon">

                                <i class="bi bi-cash-coin"></i>

                            </div>

                            <div>

                                <div class="item-name">
                                    Kas
                                </div>

                                <div class="item-desc">
                                    Uang kas perusahaan
                                </div>

                            </div>

                        </div>


                        <div class="item-value">

                            Rp
                            <?= number_format(
                                $kas ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </div>

                    </div>


                    <!-- PIUTANG -->

                    <div class="neraca-item piutang-item">

                        <div class="item-left">

                            <div class="item-icon">

                                <i class="bi bi-person-lines-fill"></i>

                            </div>

                            <div>

                                <div class="item-name">
                                    Piutang
                                </div>

                                <div class="item-desc">
                                    Piutang pelanggan
                                </div>

                            </div>

                        </div>


                        <div class="item-value">

                            Rp
                            <?= number_format(
                                $piutang ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </div>

                    </div>


                    <!-- PERSEDIAAN -->

                    <div class="neraca-item persediaan-item">

                        <div class="item-left">

                            <div class="item-icon">

                                <i class="bi bi-box-seam"></i>

                            </div>

                            <div>

                                <div class="item-name">
                                    Persediaan Barang
                                </div>

                                <div class="item-desc">
                                    Nilai barang persediaan
                                </div>

                            </div>

                        </div>


                        <div class="item-value">

                            Rp
                            <?= number_format(
                                $persediaan ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </div>

                    </div>


                    <!-- TOTAL ASET -->

                    <div class="total-aset">

                        <div class="total-label">
                            Total Aset
                        </div>

                        <div class="total-value">

                            Rp
                            <?= number_format(
                                $total_aset ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </div>

                    </div>


                </div>


                <!-- ==================================
                     BALOK PASIVA
                =================================== -->

                <div class="neraca-block">


                    <!-- KEWAJIBAN -->

                    <div class="pasiva-header">

                        <i class="bi bi-receipt"></i>

                        <h2>
                            KEWAJIBAN
                        </h2>

                        <span>
                            Pasiva
                        </span>

                    </div>


                    <!-- UTANG -->

                    <div class="neraca-item kewajiban-item">

                        <div class="item-left">

                            <div class="item-icon">

                                <i class="bi bi-credit-card"></i>

                            </div>

                            <div>

                                <div class="item-name">
                                    Utang
                                </div>

                                <div class="item-desc">
                                    Kewajiban perusahaan
                                </div>

                            </div>

                        </div>


                        <div class="item-value">

                            Rp
                            <?= number_format(
                                $kewajiban ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </div>

                    </div>


                    <!-- EKUITAS -->

                    <div class="ekuitas-title">

                        <i class="bi bi-bar-chart-line"></i>

                        <strong>
                            EKUITAS
                        </strong>

                    </div>


                    <!-- MODAL -->

                    <div class="neraca-item modal-item">

                        <div class="item-left">

                            <div class="item-icon">

                                <i class="bi bi-person-circle"></i>

                            </div>

                            <div>

                                <div class="item-name">
                                    Modal Pemilik
                                </div>

                                <div class="item-desc">
                                    Modal usaha
                                </div>

                            </div>

                        </div>


                        <div class="text-end">

                            <div class="item-value">

                                Rp
                                <?= number_format(
                                    $modal ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </div>

                            <button
                                type="button"
                                class="btn btn-sm btn-primary mt-2 btn-ubah-modal"
                                data-bs-toggle="modal"
                                data-bs-target="#modalUbahModal"
                            >

                                <i class="bi bi-pencil-square me-1"></i>

                                Ubah Modal

                            </button>

                        </div>

                    </div>


                    <!-- LABA RUGI -->

                    <div class="neraca-item laba-item">

                        <div class="item-left">

                            <div class="item-icon">

                                <i class="bi bi-graph-up-arrow"></i>

                            </div>

                            <div>

                                <div class="item-name">
                                    Laba / Rugi
                                </div>

                                <div class="item-desc">
                                    Hasil usaha
                                </div>

                            </div>

                        </div>


                        <div class="item-value">

                            Rp
                            <?= number_format(
                                $laba_rugi ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </div>

                    </div>


                    <!-- TOTAL PASIVA -->

                    <div class="total-pasiva">

                        <div class="total-label">
                            Total Pasiva
                        </div>

                        <div class="total-value">

                            Rp
                            <?= number_format(
                                $total_pasiva ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </div>

                    </div>


                </div>

            </div>


            <!-- ======================================
                 STATUS NERACA
            ======================================= -->

            <?php

            $nilai_selisih = $selisih ?? 0;

            ?>


            <?php if (abs($nilai_selisih) < 0.01): ?>

                <div class="balance-status balance-ok">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    Neraca Seimbang

                    <br>

                    <small>

                        Total Aset = Total Pasiva

                    </small>

                </div>

            <?php else: ?>

                <div class="balance-status balance-error">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    Neraca Belum Seimbang

                    <br>

                    <small>

                        Selisih:

                        Rp
                        <?= number_format(
                            abs($nilai_selisih),
                            0,
                            ',',
                            '.'
                        ); ?>

                    </small>

                </div>

            <?php endif; ?>


            <!-- FOOTER BUTTON -->

            <div class="print-area">

                <button
                    type="button"
                    onclick="window.print()"
                    class="btn btn-primary"
                >

                    <i class="bi bi-printer me-1"></i>

                    Cetak Neraca

                </button>

            </div>


        </div>

    </div>

</div>


<!-- ==========================================
     MODAL UBAH MODAL PEMILIK
========================================== -->

<div class="modal fade"
     id="modalUbahModal"
     tabindex="-1"
     aria-labelledby="modalUbahModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form
                method="post"
                action="<?= base_url('laporan/update_modal'); ?>"
            >

                <div class="modal-header">

                    <h5 class="modal-title"
                        id="modalUbahModalLabel">

                        <i class="bi bi-pencil-square me-2"></i>

                        Ubah Modal Pemilik

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    </button>

                </div>


                <div class="modal-body">

                    <div class="mb-3">

                        <label for="modal_awal"
                               class="form-label">

                            Nominal Modal Pemilik

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="modal_awal"
                                id="modal_awal"
                                class="form-control"
                                min="0"
                                step="1"
                                value="<?= htmlspecialchars((string)($modal_awal_input ?? $modal ?? 0)); ?>"
                                required
                            >

                        </div>

                        <small class="text-muted">
                            Masukkan nominal modal pemilik dalam rupiah.
                        </small>

                    </div>

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-exclamation-triangle me-2"></i>

                        Pastikan nominal modal yang dimasukkan sudah benar
                        sebelum menyimpan perubahan.

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>
