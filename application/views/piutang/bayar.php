<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pembayaran Piutang - Sistem Keuangan Maulida</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {
            background: #f5f7fb;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .container-form {
            max-width: 650px;
            margin: 60px auto;
        }

        .card-form {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 30px;
        }

        .title {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .description {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .info-box {
            background: #f8fafc;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .info-label {
            color: #64748b;
            font-size: 13px;
        }

        .info-value {
            font-weight: 700;
        }

        .sisa-box {
            background: #fee2e2;
            color: #dc2626;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .btn-bayar {
            background: #16a34a;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
        }

        .btn-bayar:hover {
            background: #15803d;
            color: white;
        }

        .btn-kembali {
            background: #e5e7eb;
            color: #374151;
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

    </style>

</head>


<body>


<div class="container-form">


    <div class="card-form">


        <div class="title">

            <i class="bi bi-cash-coin text-success"></i>

            Pembayaran Piutang

        </div>


        <div class="description">

            Catat pembayaran dari pelanggan.

        </div>


        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger">

                <?= $this->session->flashdata('error'); ?>

            </div>

        <?php endif; ?>


        <!-- INFORMASI -->

        <div class="info-box">

            <div class="mb-3">

                <div class="info-label">
                    Nomor Piutang
                </div>

                <div class="info-value">
                    <?= html_escape($piutang->no_piutang); ?>
                </div>

            </div>


            <div class="mb-3">

                <div class="info-label">
                    Nama Pelanggan
                </div>

                <div class="info-value">
                    <?= html_escape($piutang->nama_pelanggan); ?>
                </div>

            </div>


            <div>

                <div class="info-label">
                    Total Piutang
                </div>

                <div class="info-value">

                    Rp
                    <?= number_format(
                        $piutang->total_piutang,
                        0,
                        ',',
                        '.'
                    ); ?>

                </div>

            </div>

        </div>


        <!-- SISA -->

        <div class="sisa-box">

            <div>
                Sisa Piutang
            </div>

            <strong style="font-size: 25px;">

                Rp
                <?= number_format(
                    $piutang->sisa_piutang,
                    0,
                    ',',
                    '.'
                ); ?>

            </strong>

        </div>


        <!-- FORM -->

        <form
            method="post"
            action="<?= base_url('piutang/proses_bayar/' . $piutang->id_piutang); ?>">


            <div class="mb-4">

                <label class="form-label fw-bold">

                    Jumlah Pembayaran

                </label>


                <div class="input-group">

                    <span class="input-group-text">
                        Rp
                    </span>


                    <input
                        type="number"
                        name="jumlah_bayar"
                        class="form-control"
                        min="1"
                        max="<?= $piutang->sisa_piutang; ?>"
                        placeholder="Masukkan jumlah pembayaran"
                        required>

                </div>


                <small class="text-muted">

                    Maksimal pembayaran:

                    Rp
                    <?= number_format(
                        $piutang->sisa_piutang,
                        0,
                        ',',
                        '.'
                    ); ?>

                </small>

            </div>


            <button
                type="submit"
                class="btn-bayar"
                onclick="return confirm('Simpan pembayaran piutang ini?');">

                <i class="bi bi-check-circle"></i>

                Simpan Pembayaran

            </button>


            <a
                href="<?= base_url('piutang'); ?>"
                class="btn-kembali">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>


        </form>


    </div>

</div>


</body>

</html>