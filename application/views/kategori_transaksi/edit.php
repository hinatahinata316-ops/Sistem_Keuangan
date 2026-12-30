<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $title; ?> - Sistem Keuangan Maulida</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        body {
            background: #f5f7fb;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1e293b;
        }

        .container-form {
            max-width: 850px;
            margin: 50px auto;
        }

        .card-form {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.04);
        }

        .title {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border-radius: 8px;
        }

        .btn-simpan {
            background: #2563eb;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
        }

        .btn-simpan:hover {
            background: #1d4ed8;
            color: white;
        }

        .btn-kembali {
            background: #e2e8f0;
            color: #334155;
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-kembali:hover {
            background: #cbd5e1;
            color: #334155;
        }

    </style>

</head>

<body>

<div class="container-form">

    <div class="card-form">

        <div class="title">

            <i class="bi bi-pencil-square text-primary"></i>

            Edit Kategori Transaksi

        </div>

        <div class="description">
            Perbarui data kategori transaksi.
        </div>


        <!-- ERROR -->

        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger">

                <i class="bi bi-exclamation-circle"></i>

                <?= $this->session->flashdata('error'); ?>

            </div>

        <?php endif; ?>


        <form method="post"
              action="<?= base_url('kategori_transaksi/update/' . $kategori->id_kategori); ?>">


            <!-- NAMA -->

            <div class="mb-3">

                <label class="form-label">
                    Nama Kategori
                </label>

                <input type="text"
                       name="nama_kategori"
                       class="form-control"
                       value="<?= html_escape($kategori->nama_kategori); ?>"
                       required>

            </div>


            <!-- JENIS -->

            <div class="mb-3">

                <label class="form-label">
                    Jenis Transaksi
                </label>

                <select name="jenis"
                        class="form-select"
                        required>

                    <option value="pemasukan"
                        <?= $kategori->jenis == 'pemasukan' ? 'selected' : ''; ?>>

                        Pemasukan

                    </option>

                    <option value="pengeluaran"
                        <?= $kategori->jenis == 'pengeluaran' ? 'selected' : ''; ?>>

                        Pengeluaran

                    </option>

                </select>

            </div>


            <!-- KETERANGAN -->

            <div class="mb-4">

                <label class="form-label">
                    Keterangan
                </label>

                <textarea name="keterangan"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan keterangan..."><?= html_escape($kategori->keterangan); ?></textarea>

            </div>


            <!-- BUTTON -->

            <div class="d-flex gap-2">

                <button type="submit"
                        class="btn-simpan">

                    <i class="bi bi-save"></i>

                    Simpan Perubahan

                </button>


                <a href="<?= base_url('kategori_transaksi'); ?>"
                   class="btn-kembali">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>