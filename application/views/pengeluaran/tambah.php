<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= isset($title) ? $title : 'Tambah Pengeluaran'; ?>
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

        body {
            background: #f5f7fb;
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
            padding: 20px 10px;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding: 10px 0 25px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            margin: auto;
            background: #2875f0;
            border-radius: 15px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 27px;
        }

        .brand h5 {
            margin-top: 12px;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .brand small {
            color: #9ca3af;
        }

        .menu-title {
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 22px 10px 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 14px;

            color: #cbd5e1;
            text-decoration: none;

            padding: 13px 14px;
            margin-bottom: 5px;

            border-radius: 10px;

            font-size: 14px;
        }

        .menu-item:hover {
            background: #1e293b;
            color: white;
        }

        .menu-item.active {
            background: #2875f0;
            color: white;
        }

        .menu-item i {
            font-size: 18px;
            width: 18px;
        }


        /* ================= MAIN ================= */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }


        /* ================= TOPBAR ================= */

        .topbar {
            height: 85px;

            background: white;

            border-bottom: 1px solid #e5e7eb;

            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 0 30px;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .topbar-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 3px;
        }


        /* ================= PROFILE ================= */

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 40px;
            height: 40px;

            border-radius: 12px;

            background: #eff6ff;
            color: #2875f0;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
        }

        .profile-role {
            font-size: 11px;
            color: #94a3b8;
        }


        /* ================= CONTENT ================= */

        .content {
            padding: 30px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
        }

        .page-description {
            color: #94a3b8;
            font-size: 13px;

            margin-top: 5px;
            margin-bottom: 25px;
        }


        /* ================= FORM CARD ================= */

        .card-form {
            background: white;

            border-radius: 15px;

            padding: 25px;

            box-shadow:
                0 5px 20px rgba(15, 23, 42, 0.05);
        }

        .card-header-custom {
            font-size: 17px;
            font-weight: 700;
            color: #111827;

            padding-bottom: 20px;

            border-bottom: 1px solid #edf0f4;

            margin-bottom: 25px;
        }


        /* ================= FORM ================= */

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .form-control,
        .form-select {

            min-height: 45px;

            border-radius: 9px;

            border: 1px solid #dbe1ea;

            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {

            border-color: #2875f0;

            box-shadow:
                0 0 0 3px rgba(40,117,240,.10);
        }

        textarea.form-control {
            min-height: 110px;
        }

        .required {
            color: #ef4444;
        }


        /* ================= BUTTON ================= */

        .btn-primary {

            background: #2875f0;

            border-color: #2875f0;

            border-radius: 9px;

            padding: 11px 20px;

            font-size: 13px;

            font-weight: 600;
        }

        .btn-primary:hover {

            background: #1765df;

            border-color: #1765df;
        }

        .btn-secondary {

            border-radius: 9px;

            padding: 11px 20px;

            font-size: 13px;

            font-weight: 600;
        }


        /* ================= FOOTER ================= */

        .footer {

            text-align: center;

            color: #94a3b8;

            font-size: 12px;

            margin-top: 25px;
        }


        /* ================= RESPONSIVE ================= */

        @media (max-width: 768px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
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


<!-- =====================================================
     SIDEBAR
===================================================== -->

<div class="sidebar">

    <div class="brand">

        <div class="brand-icon">

            <i class="bi bi-shop"></i>

        </div>

        <h5>
            Sistem Keuangan
        </h5>

        <small>
            Toko Sembako Maulida
        </small>

    </div>


    <div class="menu-title">
        MENU UTAMA
    </div>


    <a
        href="<?= base_url('dashboard'); ?>"
        class="menu-item"
    >

        <i class="bi bi-grid-fill"></i>

        Dashboard

    </a>


    <a
        href="<?= base_url('kategori_transaksi'); ?>"
        class="menu-item"
    >

        <i class="bi bi-tags"></i>

        Kategori Transaksi

    </a>


    <a
        href="<?= base_url('barang'); ?>"
        class="menu-item"
    >

        <i class="bi bi-box-seam"></i>

        Barang / Stok

    </a>


    <a
        href="<?= base_url('transaksi'); ?>"
        class="menu-item"
    >

        <i class="bi bi-cart3"></i>

        Transaksi

    </a>


    <a
        href="<?= base_url('pengeluaran'); ?>"
        class="menu-item active"
    >

        <i class="bi bi-wallet2"></i>

        Pengeluaran

    </a>


    <a
        href="<?= base_url('piutang'); ?>"
        class="menu-item"
    >

        <i class="bi bi-journal-text"></i>

        Piutang

    </a>


    <div class="menu-title">
        LAPORAN
    </div>


    <a
        href="<?= base_url('laporan/laba_rugi'); ?>"
        class="menu-item"
    >

        <i class="bi bi-graph-up-arrow"></i>

        Laporan Laba Rugi

    </a>


    <a
        href="<?= base_url('laporan/arus_kas'); ?>"
        class="menu-item"
    >

        <i class="bi bi-cash-stack"></i>

        Laporan Arus Kas

    </a>


    <a
        href="<?= base_url('neraca'); ?>"
        class="menu-item"
    >

        <i class="bi bi-bar-chart-fill"></i>

        Neraca

    </a>

</div>



<!-- =====================================================
     MAIN
===================================================== -->

<div class="main">


    <!-- ================= TOPBAR ================= -->

    <div class="topbar">

        <div>

            <div class="topbar-title">
                Tambah Pengeluaran
            </div>

            <div class="topbar-subtitle">
                Sistem Keuangan Maulida
            </div>

        </div>


        <div class="profile">

            <div class="profile-icon">

                <i class="bi bi-person-fill"></i>

            </div>


            <div>

                <div class="profile-name">

                    <?= isset($nama)
                        ? $nama
                        : 'Administrator'; ?>

                </div>


                <div class="profile-role">

                    <?= isset($username)
                        ? $username
                        : 'admin'; ?>

                </div>

            </div>

        </div>

    </div>



    <!-- =================================================
         CONTENT
    ================================================= -->

    <div class="content">


        <div class="page-title">

            Tambah Pengeluaran

        </div>


        <div class="page-description">

            Masukkan data pengeluaran Toko Sembako Maulida.

        </div>



        <!-- =================================================
             FORM CARD
        ================================================= -->

        <div class="card-form">


            <div class="card-header-custom">

                <i class="bi bi-wallet2 me-2"></i>

                Form Pengeluaran

            </div>



            <!-- ERROR FLASH -->

            <?php if ($this->session->flashdata('error')): ?>

                <div class="alert alert-danger">

                    <i class="bi bi-exclamation-triangle me-2"></i>

                    <?= $this->session->flashdata('error'); ?>

                </div>

            <?php endif; ?>



            <!-- SUCCESS FLASH -->

            <?php if ($this->session->flashdata('success')): ?>

                <div class="alert alert-success">

                    <i class="bi bi-check-circle me-2"></i>

                    <?= $this->session->flashdata('success'); ?>

                </div>

            <?php endif; ?>



            <!-- VALIDATION ERROR -->

            <?php if (validation_errors()): ?>

                <div class="alert alert-danger">

                    <?= validation_errors(); ?>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 FORM
            ================================================= -->

            <form
                action="<?= base_url('pengeluaran/tambah'); ?>"
                method="post"
            >


                <!-- ================= TANGGAL ================= -->

                <div class="mb-4">

                    <label class="form-label">

                        Tanggal

                        <span class="required">
                            *
                        </span>

                    </label>


                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= set_value(
                            'tanggal',
                            date('Y-m-d')
                        ); ?>"
                        required
                    >

                </div>



                <!-- ================= KATEGORI ================= -->

                <div class="mb-4">

                    <label class="form-label">

                        Kategori

                        <span class="required">
                            *
                        </span>

                    </label>


                    <select
                        name="id_kategori"
                        class="form-select"
                        required
                    >

                        <option value="">
                            -- Pilih Kategori --
                        </option>


                        <?php if (!empty($kategori)): ?>


                            <?php foreach ($kategori as $k): ?>


                                <option
                                    value="<?= $k->id_kategori; ?>"
                                    <?= set_select(
                                        'id_kategori',
                                        $k->id_kategori
                                    ); ?>
                                >

                                    <?= htmlspecialchars(
                                        $k->nama_kategori
                                    ); ?>

                                </option>


                            <?php endforeach; ?>


                        <?php else: ?>

                            <option value="" disabled>

                                Belum ada kategori.

                                Silakan tambahkan
                                kategori terlebih dahulu.

                            </option>

                        <?php endif; ?>


                    </select>


                    <small class="text-muted">

                        Pilih kategori pengeluaran
                        dari data kategori yang tersedia.

                    </small>

                </div>



                <!-- ================= KETERANGAN ================= -->

                <div class="mb-4">

                    <label class="form-label">

                        Keterangan

                        <span class="required">
                            *
                        </span>

                    </label>


                    <textarea
                        name="keterangan"
                        class="form-control"
                        placeholder="Contoh: Pembayaran listrik toko bulan September"
                        required
                    ><?= set_value('keterangan'); ?></textarea>

                </div>



                <!-- ================= NOMINAL ================= -->

                <div class="mb-4">

                    <label class="form-label">

                        Nominal Pengeluaran

                        <span class="required">
                            *
                        </span>

                    </label>


                    <div class="input-group">


                        <span class="input-group-text">
                            Rp
                        </span>


                        <input
                            type="number"
                            name="nominal"
                            class="form-control"
                            placeholder="500000"
                            min="1"
                            value="<?= set_value('nominal'); ?>"
                            required
                        >


                    </div>


                    <small class="text-muted">

                        Masukkan nominal tanpa titik
                        atau koma.

                        Contoh:
                        <strong>120000</strong>
                        untuk Rp120.000.

                    </small>

                </div>



                <!-- ================= BUTTON ================= -->

                <div class="d-flex gap-2 mt-4">


                    <a
                        href="<?= base_url('pengeluaran'); ?>"
                        class="btn btn-secondary"
                    >

                        <i class="bi bi-arrow-left me-1"></i>

                        Kembali

                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-save me-1"></i>

                        Simpan Pengeluaran

                    </button>


                </div>


            </form>


        </div>



        <!-- ================= FOOTER ================= -->

        <div class="footer">

            Sistem Keuangan Maulida ©
            <?= date('Y'); ?>

        </div>


    </div>

</div>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>