<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= isset($title) ? $title : 'Dashboard'; ?>
        - Sistem Keuangan Maulida
    </title>


    <!-- =====================================================
         BOOTSTRAP
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">


    <!-- =====================================================
         CHART JS
    ====================================================== -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <style>

        /* =====================================================
           GLOBAL
        ====================================================== */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f7fb;
            color: #172033;
        }


        /* =====================================================
           SIDEBAR
        ====================================================== */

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

            box-shadow:
                5px 0 20px rgba(15, 23, 42, 0.08);
        }


        .sidebar::-webkit-scrollbar {
            width: 5px;
        }


        .sidebar::-webkit-scrollbar-thumb {

            background: #374151;

            border-radius: 10px;
        }


        /* =====================================================
           BRAND
        ====================================================== */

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

            box-shadow:
                0 10px 25px rgba(37, 99, 235, 0.30);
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


        /* =====================================================
           MENU TITLE
        ====================================================== */

        .menu-title {

            color: #64748b;

            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 1px;

            font-weight: 700;

            margin:
                18px 10px 8px;
        }


        /* =====================================================
           SIDEBAR LINK
        ====================================================== */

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

            transition:
                all 0.25s ease;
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


        /* =====================================================
           LOGOUT
        ====================================================== */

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


        .logout a:hover {

            background:
                rgba(220,38,38,0.15)
                !important;

            color:
                #fecaca !important;
        }


        /* =====================================================
           MAIN
        ====================================================== */

        .main {

            margin-left: 255px;

            min-height: 100vh;
        }


        /* =====================================================
           TOPBAR
        ====================================================== */

        .topbar {

            height: 76px;

            background:
                rgba(255,255,255,0.96);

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

            backdrop-filter:
                blur(10px);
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


        /* =====================================================
           DATE
        ====================================================== */

        .date-box {

            display: flex;

            align-items: center;

            gap: 8px;

            color: #64748b;

            font-size: 13px;
        }


        .date-box i {

            font-size: 17px;

            color: #2563eb;
        }


        /* =====================================================
           USER
        ====================================================== */

        .user-info {

            display: flex;

            align-items: center;

            gap: 10px;

            padding-left: 18px;

            border-left:
                1px solid #e5e7eb;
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

            color: #172033;
        }


        .user-text small {

            color: #94a3b8;

            font-size: 11px;
        }


        /* =====================================================
           CONTENT
        ====================================================== */

        .content {

            padding: 30px;
        }


        /* =====================================================
           WELCOME
        ====================================================== */

        .welcome-box {

            display: flex;

            align-items: center;

            justify-content:
                space-between;

            background:
                linear-gradient(
                    135deg,
                    #1d4ed8,
                    #2563eb,
                    #3b82f6
                );

            border-radius: 18px;

            padding:
                27px 30px;

            color: white;

            margin-bottom: 25px;

            box-shadow:
                0 12px 30px
                rgba(37,99,235,0.18);

            overflow: hidden;

            position: relative;
        }


        .welcome-box::after {

            content: "";

            position: absolute;

            width: 180px;

            height: 180px;

            right: 40px;

            top: -80px;

            border-radius: 50%;

            background:
                rgba(255,255,255,0.08);
        }


        .welcome-text {

            position: relative;

            z-index: 2;
        }


        .welcome-text h2 {

            margin:
                0 0 7px;

            font-size: 24px;

            font-weight: 700;
        }


        .welcome-text p {

            margin: 0;

            color: #dbeafe;

            font-size: 13px;
        }


        .welcome-icon {

            position: relative;

            z-index: 2;

            width: 75px;

            height: 75px;

            border-radius: 20px;

            background:
                rgba(255,255,255,0.13);

            display: flex;

            align-items: center;

            justify-content: center;
        }


        .welcome-icon i {

            font-size: 38px;
        }


        /* =====================================================
           STAT CARD
        ====================================================== */

        .stat-card {

            background: white;

            border:
                1px solid #e8edf3;

            border-radius: 16px;

            padding: 21px;

            height: 100%;

            position: relative;

            overflow: hidden;

            transition:
                all 0.25s ease;

            box-shadow:
                0 5px 18px
                rgba(15,23,42,0.035);
        }


        .stat-card:hover {

            transform:
                translateY(-4px);

            box-shadow:
                0 12px 25px
                rgba(15,23,42,0.08);
        }


        .stat-top {

            display: flex;

            justify-content:
                space-between;

            align-items:
                flex-start;
        }


        .stat-icon {

            width: 48px;

            height: 48px;

            border-radius: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 22px;
        }


        .stat-arrow {

            font-size: 11px;

            font-weight: 600;
        }


        .stat-card h6 {

            color: #64748b;

            font-size: 12px;

            margin:
                17px 0 7px;

            font-weight: 600;
        }


        .stat-card h4 {

            margin: 0;

            font-size: 21px;

            font-weight: 750;

            color: #172033;
        }


        .stat-footer {

            margin-top: 12px;

            font-size: 10px;

            color: #94a3b8;
        }


        .icon-income {

            background: #dcfce7;

            color: #16a34a;
        }


        .icon-expense {

            background: #fee2e2;

            color: #dc2626;
        }


        .icon-profit {

            background: #dbeafe;

            color: #2563eb;
        }


        .icon-debt {

            background: #fef3c7;

            color: #d97706;
        }


        .green {

            color: #16a34a;
        }


        .red {

            color: #dc2626;
        }


        .blue {

            color: #2563eb;
        }


        /* =====================================================
           SECTION TITLE
        ====================================================== */

        .section-title {

            margin-top: 32px;

            margin-bottom: 17px;

            display: flex;

            align-items: center;

            justify-content:
                space-between;
        }


        .section-title h5 {

            margin: 0;

            font-size: 17px;

            font-weight: 700;
        }


        .section-title small {

            color: #94a3b8;

            font-size: 11px;
        }


        /* =====================================================
           GRAPH CARD
        ====================================================== */

        .chart-card {

            background: white;

            border:
                1px solid #e8edf3;

            border-radius: 16px;

            padding: 24px;

            height: 100%;

            box-shadow:
                0 5px 18px
                rgba(15,23,42,0.035);
        }


        .chart-header {

            display: flex;

            align-items: center;

            justify-content:
                space-between;

            margin-bottom: 20px;
        }


        .chart-header h6 {

            margin:
                0 0 5px;

            font-size: 15px;

            font-weight: 700;
        }


        .chart-header span {

            font-size: 11px;

            color: #94a3b8;
        }


        .chart-icon {

            width: 42px;

            height: 42px;

            border-radius: 12px;

            background: #eff6ff;

            color: #2563eb;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 19px;
        }


        .chart-container {

            position: relative;

            height: 320px;
        }


        /* =====================================================
           SUMMARY
        ====================================================== */

        .summary-card {

            background: white;

            border:
                1px solid #e8edf3;

            border-radius: 16px;

            padding: 24px;

            height: 100%;

            box-shadow:
                0 5px 18px
                rgba(15,23,42,0.035);
        }


        .summary-title {

            display: flex;

            align-items: center;

            justify-content:
                space-between;

            margin-bottom: 18px;
        }


        .summary-title h6 {

            margin: 0;

            font-size: 15px;

            font-weight: 700;
        }


        .summary-title i {

            color: #2563eb;

            font-size: 20px;
        }


        .summary-item {

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 15px 0;

            border-bottom:
                1px solid #f1f5f9;
        }


        .summary-icon {

            width: 43px;

            height: 43px;

            border-radius: 11px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 19px;
        }


        .summary-icon.income {

            background: #dcfce7;

            color: #16a34a;
        }


        .summary-icon.expense {

            background: #fee2e2;

            color: #dc2626;
        }


        .summary-icon.profit {

            background: #dbeafe;

            color: #2563eb;
        }


        .summary-text {

            display: flex;

            flex-direction: column;
        }


        .summary-text span {

            color: #94a3b8;

            font-size: 11px;

            margin-bottom: 3px;
        }


        .summary-text strong {

            color: #172033;

            font-size: 14px;
        }


        /* =====================================================
           STATUS
        ====================================================== */

        .financial-status {

            margin-top: 20px;

            padding: 13px;

            background: #f8fafc;

            border-radius: 10px;

            display: flex;

            align-items: center;

            gap: 9px;

            color: #64748b;

            font-size: 11px;
        }


        .financial-status i {

            color: #16a34a;

            font-size: 16px;
        }


        /* =====================================================
           FOOTER
        ====================================================== */

        .footer {

            text-align: center;

            padding:
                25px 0 10px;

            color: #94a3b8;

            font-size: 11px;
        }


        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 992px) {

            .sidebar {

                width: 220px;
            }


            .main {

                margin-left: 220px;
            }


            .date-box {

                display: none;
            }


            .content {

                padding: 22px;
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

                padding: 15px;
            }


            .welcome-box {

                padding: 22px;
            }


            .welcome-icon {

                display: none;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
====================================================== -->

<div class="sidebar">


    <!-- BRAND -->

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


    <!-- =================================================
         MENU UTAMA
    ================================================== -->

    <div class="menu-title">
        Menu Utama
    </div>


    <!-- DASHBOARD -->

    <a
        href="<?= base_url('dashboard'); ?>"
        class="active"
    >

        <i class="bi bi-grid-1x2-fill"></i>

        <span>
            Dashboard
        </span>

    </a>


    <!-- KATEGORI -->

    <a
        href="<?= base_url('kategori_transaksi'); ?>"
    >

        <i class="bi bi-tags"></i>

        <span>
            Kategori Transaksi
        </span>

    </a>


    <!-- BARANG -->

    <a
        href="<?= base_url('barang'); ?>"
    >

        <i class="bi bi-box-seam"></i>

        <span>
            Barang / Stok
        </span>

    </a>


    <!-- TRANSAKSI -->

    <a
        href="<?= base_url('transaksi'); ?>"
    >

        <i class="bi bi-cart-check"></i>

        <span>
            Transaksi
        </span>

    </a>


    <!-- =================================================
         PENGELUARAN
    ================================================== -->

    <a
        href="<?= base_url('pengeluaran'); ?>"
    >

        <i class="bi bi-cash-stack"></i>

        <span>
            Pengeluaran
        </span>

    </a>


    <!-- PIUTANG -->

    <a
        href="<?= base_url('piutang'); ?>"
    >

        <i class="bi bi-receipt"></i>

        <span>
            Piutang
        </span>

    </a>


    <!-- =================================================
         LAPORAN
    ================================================== -->

    <div class="menu-title">
        Laporan
    </div>


    <!-- LABA RUGI -->

    <a
        href="<?= base_url('laporan/laba_rugi'); ?>"
    >

        <i class="bi bi-graph-up-arrow"></i>

        <span>
            Laporan Laba Rugi
        </span>

    </a>


    <!-- ARUS KAS -->

    <a
        href="<?= base_url('laporan/arus_kas'); ?>"
    >

        <i class="bi bi-cash-stack"></i>

        <span>
            Laporan Arus Kas
        </span>

    </a>


    <!-- NERACA -->

    <a
        href="<?= base_url('laporan/neraca'); ?>"
    >

        <i class="bi bi-bar-chart-fill"></i>

        <span>
            Neraca
        </span>

    </a>


    <!-- =================================================
         LOGOUT
    ================================================== -->

    <div class="logout">

        <a
            href="<?= base_url('auth/logout'); ?>"
        >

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


    <!-- =================================================
         TOPBAR
    ================================================== -->

    <div class="topbar">


        <div class="topbar-left">

            <h5>
                Dashboard
            </h5>

            <small>
                Sistem Keuangan Maulida
            </small>

        </div>


        <div class="topbar-right">


            <!-- TANGGAL -->

            <div class="date-box">

                <i class="bi bi-calendar3"></i>

                <span id="tanggalSekarang"></span>

            </div>


            <!-- USER -->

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


    <!-- =================================================
         CONTENT
    ================================================== -->

    <div class="content">


        <!-- =================================================
             WELCOME
        ================================================== -->

        <div class="welcome-box">


            <div class="welcome-text">

                <h2>

                    Selamat Datang,
                    <?= isset($nama) && $nama != ''
                        ? $nama
                        : 'Administrator'; ?>!

                </h2>


                <p>

                    Pantau dan kelola kondisi keuangan
                    Toko Sembako Maulida dengan mudah.

                </p>

            </div>


            <div class="welcome-icon">

                <i class="bi bi-bar-chart-line-fill"></i>

            </div>

        </div>


        <!-- =================================================
             STATISTIK
        ================================================== -->

        <div class="row g-4">


            <!-- PEMASUKAN -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-top">


                        <div class="stat-icon icon-income">

                            <i class="bi bi-arrow-down-circle-fill"></i>

                        </div>


                        <span class="stat-arrow green">

                            <i class="bi bi-arrow-up"></i>

                            Masuk

                        </span>

                    </div>


                    <h6>
                        Total Pemasukan
                    </h6>


                    <h4>

                        Rp
                        <?= number_format(
                            isset($total_pemasukan)
                                ? $total_pemasukan
                                : 0,
                            0,
                            ',',
                            '.'
                        ); ?>

                    </h4>


                    <div class="stat-footer">

                        Total seluruh pemasukan

                    </div>

                </div>

            </div>


            <!-- PENGELUARAN -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-top">


                        <div class="stat-icon icon-expense">

                            <i class="bi bi-arrow-up-circle-fill"></i>

                        </div>


                        <span class="stat-arrow red">

                            <i class="bi bi-arrow-up"></i>

                            Keluar

                        </span>

                    </div>


                    <h6>
                        Total Pengeluaran
                    </h6>


                    <h4>

                        Rp
                        <?= number_format(
                            isset($total_pengeluaran)
                                ? $total_pengeluaran
                                : 0,
                            0,
                            ',',
                            '.'
                        ); ?>

                    </h4>


                    <div class="stat-footer">

                        Total seluruh pengeluaran

                    </div>

                </div>

            </div>


            <!-- LABA RUGI -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-top">


                        <div class="stat-icon icon-profit">

                            <i class="bi bi-graph-up-arrow"></i>

                        </div>


                        <span class="stat-arrow blue">

                            <i class="bi bi-bar-chart"></i>

                            Finansial

                        </span>

                    </div>


                    <h6>
                        Laba / Rugi
                    </h6>


                    <h4>

                        Rp
                        <?= number_format(
                            isset($laba_rugi)
                                ? $laba_rugi
                                : 0,
                            0,
                            ',',
                            '.'
                        ); ?>

                    </h4>


                    <div class="stat-footer">

                        Pemasukan dikurangi pengeluaran

                    </div>

                </div>

            </div>


            <!-- PIUTANG -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-top">


                        <div class="stat-icon icon-debt">

                            <i class="bi bi-receipt-cutoff"></i>

                        </div>


                        <span
                            class="stat-arrow"
                            style="color:#d97706;"
                        >

                            <i class="bi bi-clock"></i>

                            Belum Lunas

                        </span>

                    </div>


                    <h6>
                        Total Piutang
                    </h6>


                    <h4>

                        Rp
                        <?= number_format(
                            isset($total_piutang)
                                ? $total_piutang
                                : 0,
                            0,
                            ',',
                            '.'
                        ); ?>

                    </h4>


                    <div class="stat-footer">

                        Piutang pelanggan

                    </div>

                </div>

            </div>

        </div>


        <!-- =================================================
             GRAFIK
        ================================================== -->

        <div class="section-title">


            <div>

                <h5>
                    Grafik Keuangan
                </h5>

                <small>
                    Perbandingan pemasukan dan pengeluaran
                </small>

            </div>

        </div>


        <div class="row g-4">


            <!-- =================================================
                 CHART
            ================================================== -->

            <div class="col-lg-8">

                <div class="chart-card">


                    <div class="chart-header">


                        <div>

                            <h6>
                                Pemasukan & Pengeluaran
                            </h6>

                            <span>
                                Kondisi keuangan Toko Sembako Maulida
                            </span>

                        </div>


                        <div class="chart-icon">

                            <i class="bi bi-bar-chart-fill"></i>

                        </div>

                    </div>


                    <div class="chart-container">

                        <canvas id="grafikKeuangan"></canvas>

                    </div>


                </div>

            </div>


            <!-- =================================================
                 RINGKASAN
            ================================================== -->

            <div class="col-lg-4">

                <div class="summary-card">


                    <div class="summary-title">

                        <h6>
                            Ringkasan Keuangan
                        </h6>

                        <i class="bi bi-wallet2"></i>

                    </div>


                    <!-- PEMASUKAN -->

                    <div class="summary-item">


                        <div class="summary-icon income">

                            <i class="bi bi-arrow-down-circle-fill"></i>

                        </div>


                        <div class="summary-text">

                            <span>
                                Total Pemasukan
                            </span>

                            <strong>

                                Rp
                                <?= number_format(
                                    isset($total_pemasukan)
                                        ? $total_pemasukan
                                        : 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </strong>

                        </div>

                    </div>


                    <!-- PENGELUARAN -->

                    <div class="summary-item">


                        <div class="summary-icon expense">

                            <i class="bi bi-arrow-up-circle-fill"></i>

                        </div>


                        <div class="summary-text">

                            <span>
                                Total Pengeluaran
                            </span>

                            <strong>

                                Rp
                                <?= number_format(
                                    isset($total_pengeluaran)
                                        ? $total_pengeluaran
                                        : 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </strong>

                        </div>

                    </div>


                    <!-- LABA RUGI -->

                    <div class="summary-item">


                        <div class="summary-icon profit">

                            <i class="bi bi-graph-up-arrow"></i>

                        </div>


                        <div class="summary-text">

                            <span>
                                Laba / Rugi
                            </span>

                            <strong>

                                Rp
                                <?= number_format(
                                    isset($laba_rugi)
                                        ? $laba_rugi
                                        : 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </strong>

                        </div>

                    </div>


                    <!-- STATUS KEUANGAN -->

                    <div class="financial-status">


                        <?php

                        $laba_status =
                            isset($laba_rugi)
                            ? (float)$laba_rugi
                            : 0;


                        if ($laba_status > 0) {

                            echo '

                                <i class="bi bi-check-circle-fill"></i>

                                <span>
                                    Kondisi keuangan menghasilkan laba
                                </span>

                            ';

                        } elseif ($laba_status < 0) {

                            echo '

                                <i
                                    class="bi bi-exclamation-circle-fill"
                                    style="color:#dc2626;"
                                ></i>

                                <span>
                                    Kondisi keuangan mengalami kerugian
                                </span>

                            ';

                        } else {

                            echo '

                                <i
                                    class="bi bi-dash-circle-fill"
                                    style="color:#94a3b8;"
                                ></i>

                                <span>
                                    Belum ada laba atau rugi
                                </span>

                            ';

                        }

                        ?>

                    </div>


                </div>

            </div>

        </div>


        <!-- =================================================
             FOOTER
        ================================================== -->

        <div class="footer">

            Sistem Keuangan Maulida
            &copy;
            <?= date('Y'); ?>

        </div>


    </div>

</div>


<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script>


    /* =====================================================
       TANGGAL
    ====================================================== */

    const tanggal = new Date();


    const options = {

        weekday: 'long',

        year: 'numeric',

        month: 'long',

        day: 'numeric'

    };


    document.getElementById(
        'tanggalSekarang'
    ).innerText =
        tanggal.toLocaleDateString(
            'id-ID',
            options
        );


    /* =====================================================
       DATA DARI PHP
    ====================================================== */

    const totalPemasukan =

        <?= isset($total_pemasukan)
            ? (float)$total_pemasukan
            : 0; ?>;


    const totalPengeluaran =

        <?= isset($total_pengeluaran)
            ? (float)$total_pengeluaran
            : 0; ?>;


    /* =====================================================
       GRAFIK KEUANGAN
    ====================================================== */

    const canvas = document.getElementById(
        'grafikKeuangan'
    );


    new Chart(canvas, {

        type: 'bar',


        data: {

            labels: [

                'Pemasukan',

                'Pengeluaran'

            ],


            datasets: [

                {

                    label:
                        'Jumlah Keuangan',


                    data: [

                        totalPemasukan,

                        totalPengeluaran

                    ],


                    borderWidth: 0,


                    borderRadius: 10,


                    barThickness: 80

                }

            ]

        },


        options: {

            responsive: true,

            maintainAspectRatio: false,


            plugins: {

                legend: {

                    display: false

                },


                tooltip: {

                    callbacks: {

                        label:
                            function(context) {

                                return ' Rp ' +

                                    new Intl
                                    .NumberFormat(
                                        'id-ID'
                                    )
                                    .format(
                                        context.raw
                                    );

                            }

                    }

                }

            },


            scales: {


                y: {

                    beginAtZero: true,


                    ticks: {

                        callback:
                            function(value) {

                                return 'Rp ' +

                                    new Intl
                                    .NumberFormat(
                                        'id-ID'
                                    )
                                    .format(
                                        value
                                    );

                            }

                    },


                    grid: {

                        color:
                            '#eef2f7'

                    }

                },


                x: {

                    grid: {

                        display: false

                    }

                }

            }

        }

    });

</script>


<!-- =====================================================
     BOOTSTRAP JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>