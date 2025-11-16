<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .summary {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 11px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-success {
            color: #28a745;
            font-weight: bold;
        }
        .text-danger {
            color: #dc3545;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .col {
            width: 48%;
        }
        .no-data {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 10px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0;"><?= $title ?></h2>
        <h3 style="margin: 5px 0;">Periode: <?= date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun)) ?></h3>
    </div>

    <div class="summary">
        <table width="100%">
            <tr>
                <td width="33%"><strong>Total Pembayaran:</strong></td>
                <td width="33%"><strong>Total Pengeluaran:</strong></td>
                <td width="34%"><strong>Saldo Bulanan:</strong></td>
            </tr>
            <tr>
                <td>Rp <?= number_format($detail['total_pembayaran'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($detail['total_pengeluaran'], 0, ',', '.') ?></td>
                <td class="<?= $detail['saldo'] >= 0 ? 'text-success' : 'text-danger' ?>">
                    Rp <?= number_format($detail['saldo'], 0, ',', '.') ?>
                </td>
            </tr>
        </table>
    </div>

    <div class="row">
        <div class="col">
            <h4 style="margin: 0 0 10px 0;">Detail Pembayaran (Total: <?= count($detail['pembayaran']) ?> transaksi)</h4>
            <?php if(!empty($detail['pembayaran'])): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($detail['pembayaran'] as $index => $pembayaran): ?>
                    <tr>
                        <td class="text-center"><?= $index + 1 ?></td>
                        <td><?= date('d/m/Y', strtotime($pembayaran['tanggal'])) ?></td>
                        <td><?= $pembayaran['invoice'] ?></td>
                        <td class="text-right">Rp <?= number_format($pembayaran['total'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total:</strong></td>
                        <td class="text-right"><strong>Rp <?= number_format($detail['total_pembayaran'], 0, ',', '.') ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">Tidak ada data pembayaran</div>
            <?php endif; ?>
        </div>

        <div class="col">
            <h4 style="margin: 0 0 10px 0;">Detail Pengeluaran (Total: <?= count($detail['pengeluaran']) ?> transaksi)</h4>
            <?php if(!empty($detail['pengeluaran'])): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($detail['pengeluaran'] as $index => $pengeluaran): ?>
                    <tr>
                        <td class="text-center"><?= $index + 1 ?></td>
                        <td><?= date('d/m/Y', strtotime($pengeluaran['tanggal'])) ?></td>
                        <td><?= $pengeluaran['keterangan'] ?></td>
                        <td class="text-right">Rp <?= number_format($pengeluaran['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total:</strong></td>
                        <td class="text-right"><strong>Rp <?= number_format($detail['total_pengeluaran'], 0, ',', '.') ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">Tidak ada data pengeluaran</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer">
        <p>Dicetak pada: <?= date('d F Y H:i:s') ?></p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>