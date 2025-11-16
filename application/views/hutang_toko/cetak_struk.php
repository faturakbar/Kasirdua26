<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STRUK PEMBAYARAN</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 10px;
            font-size: 14px;
            line-height: 1.3;
        }
        .container {
            max-width: 300px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 16px;
            margin: 5px 0;
            font-weight: bold;
        }
        .header p {
            margin: 2px 0;
            font-size: 12px;
        }
        .info {
            margin: 10px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        th, td {
            padding: 3px 2px;
            text-align: left;
            border-bottom: 1px dashed #ddd;
            font-size: 12px;
        }
        th {
            font-weight: bold;
        }
        .right {
            text-align: right;
        }
        .total {
            border-top: 2px solid #000;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            font-style: italic;
            font-size: 11px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        .button-container {
            text-align: center;
            margin-top: 20px;
        }
        .button-container button {
            margin: 5px;
            padding: 8px 15px;
            border: 1px solid #333;
            background: #f0f0f0;
            cursor: pointer;
        }
        @media print {
            .button-container {
                display: none;
            }
            body {
                padding: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>TOKO PRINT & ATK KASIR CETAK</h1>
            <p>Depan Sekolah Taruna Bhakti Waena</p>
            <p>Wa: 0822-7720-8480 | Email: 26printing@gmail.com</p>
        </div>

        <!-- Info Transaksi -->
        <div class="info">
            <div class="info-row">
                <span>Invoice:</span>
                <span><strong>INV<?= date('YmdHis') ?></strong></span>
            </div>
            <div class="info-row">
                <span>Tanggal:</span>
                <span><?= date('d-m-Y H:i') ?></span>
            </div>
            <div class="info-row">
                <span>Kasir:</span>
                <span>Admin</span>
            </div>
        </div>

        <!-- Detail Items -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Uraian</th>
                    <th class="right">Qty</th>
                    <th class="right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Rokok</td>
                    <td>Surya / btg</td>
                    <td class="right">2</td>
                    <td class="right">Rp 5.000</td>
                </tr>
            </tbody>
        </table>

        <!-- Total -->
        <div class="info-row total">
            <span>TOTAL</span>
            <span>Rp 5.000</span>
        </div>

        <div class="info-row">
            <span>DIBAYAR</span>
            <span>Rp 10.000</span>
        </div>
        <div class="info-row">
            <span>KEMBALIAN</span>
            <span>Rp 5.000</span>
        </div>

        <!-- Footer -->
        <div class="footer">
            ** Thank's sudah jadi bagian dari cerita toko ini **
        </div>

        <!-- Tombol Aksi (Hanya untuk tampilan di browser) -->
        <div class="button-container">
            <button onclick="window.print()">🖨️ Cetak Struk</button>
            <button onclick="window.close()">❌ Tutup</button>
        </div>
    </div>

    <script>
        // Auto print ketika halaman loaded
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>