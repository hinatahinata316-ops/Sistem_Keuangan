<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Piutang - Sistem Keuangan Maulida</title>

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

        .form-container {
            max-width: 850px;
            margin: 40px auto;
        }

        .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 30px;
        }

        .title {
            font-size: 25px;
            font-weight: 700;
        }

        .description {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
        }

        .form-control {
            padding: 11px;
        }

        .btn-simpan {
            background: #2563eb;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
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


<div class="form-container">

    <div class="form-card">


        <div class="title">

            <i class="bi bi-plus-circle text-primary"></i>

            Tambah Piutang

        </div>


        <div class="description">

            Masukkan data piutang pelanggan.

        </div>


        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger">

                <?= $this->session->flashdata('error'); ?>

            </div>

        <?php endif; ?>


        <form
            method="post"
            action="<?= base_url('piutang/simpan'); ?>">


            <div class="row">


                <!-- NOMOR -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nomor Piutang
                    </label>

                    <input
                        type="text"
                        name="no_piutang"
                        class="form-control"
                        placeholder="Contoh: P-0001"
                        required>

                </div>


                <!-- PELANGGAN -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nama Pelanggan
                    </label>

                    <input
                        type="text"
                        name="nama_pelanggan"
                        class="form-control"
                        placeholder="Nama pelanggan"
                        required>

                </div>


                <!-- TANGGAL -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= date('Y-m-d'); ?>"
                        required>

                </div>


                <!-- JATUH TEMPO -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Jatuh Tempo
                    </label>

                    <input
                        type="date"
                        name="jatuh_tempo"
                        class="form-control">

                </div>


                <!-- TOTAL -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Total Piutang
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="total_piutang"
                            id="total_piutang"
                            class="form-control"
                            min="0"
                            required>

                    </div>

                </div>


                <!-- BAYAR -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Sudah Dibayar
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="sudah_dibayar"
                            id="sudah_dibayar"
                            class="form-control"
                            min="0"
                            value="0"
                            required>

                    </div>

                </div>


                <!-- SISA -->

                <div class="col-12 mb-3">

                    <label class="form-label">
                        Sisa Piutang
                    </label>

                    <input
                        type="text"
                        id="sisa"
                        class="form-control bg-light"
                        value="Rp 0"
                        readonly>

                </div>


                <!-- KETERANGAN -->

                <div class="col-12 mb-4">

                    <label class="form-label">
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        class="form-control"
                        rows="4"
                        placeholder="Keterangan piutang"></textarea>

                </div>


            </div>


            <button
                type="submit"
                class="btn-simpan">

                <i class="bi bi-save"></i>

                Simpan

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


<script>

    function hitungSisa() {

        let total =
            parseFloat(
                document.getElementById('total_piutang').value
            ) || 0;

        let bayar =
            parseFloat(
                document.getElementById('sudah_dibayar').value
            ) || 0;

        let sisa = total - bayar;

        if (sisa < 0) {
            sisa = 0;
        }

        document.getElementById('sisa').value =
            'Rp ' +
            new Intl.NumberFormat('id-ID').format(sisa);
    }


    document.getElementById('total_piutang')
        .addEventListener('input', hitungSisa);

    document.getElementById('sudah_dibayar')
        .addEventListener('input', hitungSisa);

</script>


</body>

</html>