<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin: 0;
        }

        .header p {
            font-size: 16px;
            margin: 5px 0;
        }

        .details {
            margin-top: 30px;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
        }

        .details table th,
        .details table td {
            padding: 10px;
            text-align: left;
        }

        .details table th {
            background-color: #f8f8f8;
        }

        .details table td.right-align {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            font-size: 14px;
            color: #777;
        }

        .footer p {
            margin: 0;
        }

        .footer .signature {
            margin-top: 50px;
            font-size: 16px;
        }

        /* Menambahkan pengaturan untuk alignment */
        .footer .left {
            text-align: left;
        }

        .footer .right {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Bukti Pembayaran</h1>
            <p>Tanggal Pembayaran: <?= date('d-m-Y', strtotime($tanggal)) ?></p>
            <p>Invoice: <?= $invoice ?></p>
        </div>

        <!-- Detail Pembayaran -->
        <div class="details">
            <table>
                <tr>
                    <th>Kategori</th>
                    <th>Uraian</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                    <th>Banyaknya</th>
                    <th>Jumlah</th>
                </tr>

                <?php foreach ($transaksi as $trans): ?>
                    <tr>
                        <td><?= $trans['kategori'] ?></td>
                        <td><?= $trans['uraian'] ?></td>
                        <td><?= $trans['ukuran'] ?></td>
                        <td class="right-align">Rp <?= number_format($trans['harga'], 0, ',', '.') ?></td>
                        <td class="right-align"><?= $trans['banyaknya'] ?></td>
                        <td class="right-align">Rp <?= number_format($trans['total'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="5" font-weight: bold>Total</td>
                    <td class="right-align" font-weight: bold>Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="left"><strong>Tanda Terima</strong></p>
            <p class="left">Dengan ini kami menerima pembayaran sesuai dengan rincian di atas.</p>
            <div class="signature right">
                <p style="margin-right: 80px;">Hormat Kami,</p>
                <img src="<?= base_url('assets/img/ttd_toko.jpeg') ?>" width="250px" alt="">
            </div>
        </div>



    </div>
</body>

</html>