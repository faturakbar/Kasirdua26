<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - <?= $transaksi['invoice'] ?></title>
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
            position: relative;
        }

        /* --- Header Styling --- */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between; 
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .logo {
            flex: 0 0 auto;
            margin-right: 20px;
        }

        .logo img {
            max-width: 120px;
            height: auto;
        }

        .header-info {
            flex: 1;
            text-align: center; 
        }

        .header-info h1 {
            font-size: 24px;
            margin: 0 100px 5px 0;
            color: #333;
            text-align: center;
        }

        .header-info p { 
            font-size: 14px;
            margin: 0 100px 5px 0;
            color: #666;
            line-height: 1.4;
        }

        /* --- Invoice Info Styling --- */
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #eee;
        }
        
        .invoice-info p {
            margin: 5px 0;
            font-size: 15px;
        }
        
        .invoice-info p strong {
            display: inline-block;
            width: 80px;
        }

        /* --- Details Styling --- */
        .details {
            margin-top: 20px;
            margin-bottom: 50px; 
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .details table th,
        .details table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        .details table th {
            background-color: #f8f8f8;
            font-weight: bold;
            color: #333;
        }

        .details table td.right-align {
            text-align: right;
        }

        .total-row td {
            border-top: 2px solid #333 !important;
            border-bottom: none !important;
            font-size: 16px !important;
        }
        
        .details table tr:nth-last-child(2) td, 
        .details table tr:last-child td {
            border-bottom: none !important;
            padding-top: 5px;
            padding-bottom: 5px;
        }

        /* --- Footer Styling --- */
        .footer {
            width: 100%;
            font-size: 14px;
            color: #777;
            margin-top: 40px;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .thank-you {
            text-align: center;
            flex: 1;
            padding-right: 20px;
        }

        .company-signature {
            text-align: right;
            width: 300px;
        }

        .company-signature p {
            margin: 2px 0;
        }

        .ttd-image {
            width: 150px;
            height: auto;
            max-width: 100%;
            margin-top: 5px;
            display: block; 
            margin-left: auto;
            margin-right: 0;
        }

        /* --- Button Styling --- */
        .btn-print {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-print button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            min-width: 200px;
        }

        .btn-print button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-print .btn-primary {
            background-color: #007bff;
        }

        .btn-print .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-print .btn-success {
            background-color: #28a745;
        }

        .btn-print .btn-success:hover {
            background-color: #1e7e34;
        }

        .btn-print .btn-secondary {
            background-color: #6c757d;
        }

        .btn-print .btn-secondary:hover {
            background-color: #545b62;
        }

        /* --- Print Styles --- */
        @media print {
            body {
                background-color: white;
                margin: 0;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                border: none;
                padding: 15px;
                min-height: auto;
            }
            
            .btn-print {
                display: none;
            }

            .details {
                margin-bottom: 50px;
            }

            .footer {
                position: relative;
                bottom: auto;
                margin-top: 40px;
                padding: 0;
            }

            .ttd-image {
                width: 150px;
            }
        }

        /* --- Nota Kosong Styles --- */
        .nota-kosong {
            display: none;
        }

        .nota-kosong .details table tbody tr {
            height: 25px;
        }

        .nota-kosong .details table tbody td {
            border-bottom: 1px dashed #ddd;
        }

        .print-nota-kosong .nota-kosong {
            display: block;
        }

        .print-nota-kosong .transaksi-aktif {
            display: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Transaksi Aktif -->
        <div class="transaksi-aktif">
            <div class="header">
                <div class="logo">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Toko" class="logo-img" onerror="this.style.display='none'; this.closest('.logo').style.display='none'; document.querySelector('.header-info').style.textAlign='center';">
                </div>
                <div class="header-info">
                    <h1>INVOICE</h1>
                    <p><strong>TOKO PRINT & ATK KASIR CETAK</strong></p>
                    <p>Depan Sekolah Taruna Bhakti Waena</p>
                    <p>Wa: 0822-7720-8480 | Email: 26printingg@gmail.com</p>
                </div>
            </div>

            <div class="invoice-info">
                <div>
                    <p><strong>Invoice:</strong> <?= $transaksi['invoice'] ?></p>
                    <p><strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($transaksi['tanggal'])) ?></p>
                </div>
                <div>
                    <p><strong>Kasir:</strong> Admin</p>
                </div>
            </div>

            <div class="details">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kategori</th>
                            <th>Uraian</th>
                            <th>Ukuran</th>
                            <th class="right-align">Harga</th>
                            <th class="right-align">Qty</th>
                            <th class="right-align">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($detail_transaksi as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= isset($item['kategori']) ? $item['kategori'] : '-' ?></td>
                                <td><?= $item['uraian'] ?></td>
                                <td><?= $item['ukuran'] ?></td>
                                <td class="right-align">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td class="right-align"><?= $item['banyaknya'] ?></td>
                                <td class="right-align">Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="6" style="text-align: right; padding-right: 15px;">TOTAL</td>
                            <td class="right-align">Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></td>
                        </tr>
                        <?php if(isset($transaksi['dibayar']) && isset($transaksi['kembalian'])): ?>
                        <tr>
                            <td colspan="6" style="text-align: right; padding-right: 15px; font-weight: bold;">DIBAYAR</td>
                            <td class="right-align" style="font-weight: bold;">Rp <?= number_format($transaksi['dibayar'], 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <td colspan="6" style="text-align: right; padding-right: 15px; font-weight: bold;">KEMBALIAN</td>
                            <td class="right-align" style="font-weight: bold;">Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="footer">
                <div class="footer-content">
                    <div class="thank-you">
                        <p style="font-style: italic; color: #666; margin-bottom: 10px;">
                            ** Thank's sudah jadi bagian dari cerita toko ini **
                        </p>
                    </div>
                    
                    <div class="company-signature">
                        <p>Hormat Kami,</p>
                        <p style="margin-bottom: 5px;">Toko ATK Kasir Cetak</p>
                        <img src="<?= base_url('assets/img/ttd_toko.png') ?>" alt="Tanda Tangan" class="ttd-image" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
        </div>

        <!-- Nota Kosong -->
        <div class="nota-kosong">
            <div class="header">
                <div class="logo">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Toko" class="logo-img" onerror="this.style.display='none'; this.closest('.logo').style.display='none'; document.querySelector('.header-info').style.textAlign='center';">
                </div>
                <div class="header-info">
                    <h1>INVOICE</h1>
                    <p><strong>TOKO PRINT & ATK KASIR CETAK</strong></p>
                    <p>Depan Sekolah Taruna Bhakti Waena</p>
                    <p>Wa: 0822-7720-8480 | Email: 26printingg@gmail.com</p>
                </div>
            </div>

            <div class="invoice-info">
                <div>
                    <p><strong>Tanggal:</strong> <?= date('d-m-Y') ?></p>
                    <p><strong>Kasir:</strong> ________________</p>
                </div>
                <div>
                    <p><strong>Pelanggan:</strong> ________________</p>
                    <p><strong>No. HP:</strong> ________________</p>
                </div>
            </div>

            <div class="details">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kategori</th>
                            <th>Uraian</th>
                            <th>Ukuran</th>
                            <th class="right-align">Harga</th>
                            <th class="right-align">Qty</th>
                            <th class="right-align">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- 10 baris kosong untuk diisi manual -->
                        <?php for($i = 1; $i <= 10; $i++): ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td>________________</td>
                            <td>________________</td>
                            <td>________________</td>
                            <td class="right-align">________________</td>
                            <td class="right-align">________________</td>
                            <td class="right-align">________________</td>
                        </tr>
                        <?php endfor; ?>
                        <tr class="total-row">
                            <td colspan="6" style="text-align: right; padding-right: 15px;">TOTAL</td>
                            <td class="right-align">________________</td>
                        </tr>
                        <tr>
                            <td colspan="6" style="text-align: right; padding-right: 15px; font-weight: bold;">DIBAYAR</td>
                            <td class="right-align" style="font-weight: bold;">________________</td>
                        </tr>
                        <tr>
                            <td colspan="6" style="text-align: right; padding-right: 15px; font-weight: bold;">KEMBALIAN</td>
                            <td class="right-align" style="font-weight: bold;">________________</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="footer">
                <div class="footer-content">
                    <div class="thank-you">
                        <p style="font-style: italic; color: #666; margin-bottom: 10px;">
                            ** Terima kasih atas kunjungan Anda **
                        </p>
                    </div>
                    
                    <div class="company-signature">
                        <p>Hormat Kami,</p>
                        <p style="margin-bottom: 5px;">Toko ATK Kasir Cetak</p>
                        <img src="<?= base_url('assets/img/ttd_toko.png') ?>" alt="Tanda Tangan" class="ttd-image" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="btn-print">
            <button class="btn-primary" onclick="printTransaksiAktif()">
                🖨️ Cetak Bukti Pembayaran
            </button>
            <button class="btn-success" onclick="printNotaKosong()">
                📄 Cetak Nota Kosong
            </button>
            <button class="btn-secondary" onclick="window.close()">
                ❌ Tutup
            </button>
        </div>
    </div>

    <script>
        // Handle error gambar
        document.addEventListener('DOMContentLoaded', function() {
            var logoImg = document.querySelector('.logo-img');
            var header = document.querySelector('.header');
            var headerInfo = document.querySelector('.header-info');
            var logoContainer = document.querySelector('.logo');
            var ttd = document.querySelector('.ttd-image');
            
            if (logoImg) {
                logoImg.addEventListener('error', function() {
                    this.style.display = 'none';
                    logoContainer.style.display = 'none';
                    header.style.justifyContent = 'center';
                    headerInfo.style.textAlign = 'center';
                });
            }

            if (ttd) {
                ttd.addEventListener('error', function() {
                    this.style.display = 'none';
                });
            }
        });

        // Fungsi untuk cetak transaksi aktif
        function printTransaksiAktif() {
            document.body.classList.remove('print-nota-kosong');
            window.print();
        }

        // Fungsi untuk cetak nota kosong
        function printNotaKosong() {
            document.body.classList.add('print-nota-kosong');
            
            // Tunggu sebentar agar DOM update sebelum print
            setTimeout(function() {
                window.print();
                
                // Kembalikan ke tampilan normal setelah print
                setTimeout(function() {
                    document.body.classList.remove('print-nota-kosong');
                }, 500);
            }, 100);
        }

        // Auto print transaksi aktif saat halaman dibuka
        window.onload = function() {
            // Auto print struk transaksi aktif
            printTransaksiAktif();
            
            // Auto close window setelah 3 detik (opsional)
            setTimeout(function() {
                window.close();
            }, 3000);
        }
    </script>
</body>
</html>