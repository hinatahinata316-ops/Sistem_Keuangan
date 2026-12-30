<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Struk <?= $transaksi->no_transaksi; ?>
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
            width: 300px;
            margin: 20px auto;
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            font-size: 14px;
        }

        @media print {

            body {
                margin: 0;
                width: 100%;
            }

            .no-print {
                display: none;
            }

        }

    </style>

</head>

<body onload="window.print()">

    <div class="center">

        <h3 style="margin-bottom:5px;">
            TOKO SEMBAKO MAULIDA
        </h3>

        <div>
            Sistem Keuangan Maulida
        </div>

    </div>


    <div class="line"></div>


    <table>

        <tr>

            <td>
                No. Transaksi
            </td>

            <td class="right">
                <?= $transaksi->no_transaksi; ?>
            </td>

        </tr>

        <tr>

            <td>
                Tanggal
            </td>

            <td class="right">
                <?= date(
                    'd/m/Y H:i',
                    strtotime($transaksi->tanggal)
                ); ?>
            </td>

        </tr>

        <?php if (!empty($transaksi->nama_pelanggan)): ?>

            <tr>

                <td>
                    Pelanggan
                </td>

                <td class="right">
                    <?= htmlspecialchars(
                        $transaksi->nama_pelanggan
                    ); ?>
                </td>

            </tr>

        <?php endif; ?>

    </table>


    <div class="line"></div>


    <?php foreach ($detail as $item): ?>

        <div>

            <strong>
                <?= htmlspecialchars(
                    $item->nama_barang
                ); ?>
            </strong>

        </div>


        <table>

            <tr>

                <td>

                    <?= $item->jumlah; ?>
                    x
                    <?= number_format(
                        $item->harga,
                        0,
                        ',',
                        '.'
                    ); ?>

                </td>

                <td class="right">

                    <?= number_format(
                        $item->subtotal,
                        0,
                        ',',
                        '.'
                    ); ?>

                </td>

            </tr>

        </table>

    <?php endforeach; ?>


    <div class="line"></div>


    <table>

        <tr>

            <td class="total">
                TOTAL
            </td>

            <td class="right total">

                Rp <?= number_format(
                    $transaksi->total,
                    0,
                    ',',
                    '.'
                ); ?>

            </td>

        </tr>

        <tr>

            <td>
                Bayar
            </td>

            <td class="right">

                Rp <?= number_format(
                    $transaksi->bayar,
                    0,
                    ',',
                    '.'
                ); ?>

            </td>

        </tr>

        <tr>

            <td>
                Kembalian
            </td>

            <td class="right">

                Rp <?= number_format(
                    $transaksi->kembalian,
                    0,
                    ',',
                    '.'
                ); ?>

            </td>

        </tr>

    </table>


    <div class="line"></div>


    <div class="center">

        Terima kasih

    </div>


    <button
        class="no-print"
        onclick="window.print()"
        style="margin-top:20px;">

        Cetak

    </button>

</body>

</html>