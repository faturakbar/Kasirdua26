<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

    <!-- Row Cards -->
    <div class="row">
        <!-- Saldo Bulan Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Saldo Bulan Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 <?= $saldo_bulan_ini >= 0 ? 'text-success' : 'text-danger'; ?>">
                                Rp <?= number_format($saldo_bulan_ini, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pembayaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pendapatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($total_pembayaran_bulan_ini, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pengeluaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($total_pengeluaran_bulan_ini, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-share-square fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($total_transaksi_bulan_ini, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row Charts -->
    <div class="row">
        <!-- Grafik Saldo -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Grafik Saldo 12 Bulan Terakhir</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="saldoChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Rasio Pembayaran vs Pengeluaran</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="rasioPieChart" width="400" height="400"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Pembayaran
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-danger"></i> Pengeluaran
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row Second Charts -->
    <div class="row">
        <!-- Bar Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Perbandingan Pembayaran vs Pengeluaran</h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="comparisonChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Produk/Layanan Terpopuler Bulan Ini</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($top_products)) : ?>
                        <?php foreach ($top_products as $index => $product) : ?>
                            <div class="mb-3 p-3 border rounded <?= $index == 0 ? 'bg-warning bg-opacity-10' : ''; ?>">
                                <div class="row align-items-center">
                                    <div class="col-1">
                                        <span class="badge badge-<?= $index == 0 ? 'warning' : 'secondary'; ?>">
                                            #<?= $index + 1; ?>
                                        </span>
                                    </div>
                                    <div class="col-5">
                                        <div class="font-weight-bold text-truncate">
                                            <?= !empty($product['uraian']) ? $product['uraian'] : 'Item #' . ($index + 1); ?>
                                        </div>
                                        <small class="text-muted">
                                            <?= $product['nama_kategori']; ?>
                                        </small>
                                    </div>
                                    <div class="col-3 text-center">
                                        <div class="text-primary font-weight-bold"><?= $product['total_terjual']; ?>x</div>
                                        <small class="text-muted">Transaksi</small>
                                    </div>
                                    <div class="col-3 text-right">
                                        <div class="text-success font-weight-bold">
                                            Rp <?= number_format($product['total_pendapatan'], 0, ',', '.'); ?>
                                        </div>
                                        <small class="text-muted">Pendapatan</small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                            <p>Belum ada data transaksi bulan ini</p>
                            <small>Data akan muncul setelah ada transaksi</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Pass PHP data to JavaScript -->
<script>
    // Data untuk charts
    var dashboardChartData = <?= json_encode($chart_data ?? [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        'pembayaran' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        'pengeluaran' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        'saldo' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
    ]); ?>;
    
    var totalPembayaran = <?= $total_pembayaran_bulan_ini ?? 0 ?>;
    var totalPengeluaran = <?= $total_pengeluaran_bulan_ini ?? 0 ?>;
</script>

<!-- Dashboard Charts Script -->
<script>
// Dashboard Charts Script
$(document).ready(function() {
    console.log('Dashboard charts initializing...');
    
    // Data dari PHP
    const chartData = <?= json_encode($chart_data ?? [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        'pembayaran' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        'pengeluaran' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        'saldo' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
    ]); ?>;
    
    const totalPembayaran = <?= $total_pembayaran_bulan_ini ?? 0 ?>;
    const totalPengeluaran = <?= $total_pengeluaran_bulan_ini ?? 0 ?>;

    console.log('📊 Chart Data:', chartData);
    console.log('💰 Total Pembayaran:', totalPembayaran);
    console.log('💸 Total Pengeluaran:', totalPengeluaran);

    // Fungsi untuk memformat angka sebagai Rupiah
    function formatRupiah(angka) {
        if (!angka) angka = 0;
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // 1. Line Chart - Saldo 12 Bulan - TAMPILKAN SEMUA DATA
    const saldoCtx = document.getElementById('saldoChart');
    if (saldoCtx) {
        try {
            new Chart(saldoCtx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Saldo',
                            data: chartData.saldo,
                            borderColor: '#4e73df',
                            backgroundColor: 'rgba(78, 115, 223, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 2
                        },
                        {
                            label: 'Pembayaran (Transaksi)',
                            data: chartData.pembayaran,
                            borderColor: '#1cc88a',
                            backgroundColor: 'rgba(28, 200, 138, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 2,
                            hidden: false // UBAH MENJADI FALSE UNTUK DITAMPILKAN
                        },
                        {
                            label: 'Pengeluaran',
                            data: chartData.pengeluaran,
                            borderColor: '#e74a3b',
                            backgroundColor: 'rgba(231, 74, 59, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 2,
                            hidden: false // UBAH MENJADI FALSE UNTUK DITAMPILKAN
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + formatRupiah(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return formatRupiah(value);
                                }
                            }
                        }
                    }
                }
            });
            console.log('✅ Saldo chart initialized with ALL data');
        } catch (error) {
            console.error('❌ Error initializing saldo chart:', error);
        }
    }

    // 2. Pie Chart - Rasio Pembayaran vs Pengeluaran
    const pieCtx = document.getElementById('rasioPieChart');
    if (pieCtx) {
        try {
            // Jika kedua nilai 0, beri nilai default kecil untuk menghindari error
            const piePembayaran = totalPembayaran > 0 ? totalPembayaran : (totalPengeluaran > 0 ? 0 : 1);
            const piePengeluaran = totalPengeluaran > 0 ? totalPengeluaran : (totalPembayaran > 0 ? 0 : 1);
            
            console.log('🥧 Pie Chart Data - Pembayaran:', piePembayaran, 'Pengeluaran:', piePengeluaran);
            
            new Chart(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pembayaran (Transaksi)', 'Pengeluaran'],
                    datasets: [{
                        data: [piePembayaran, piePengeluaran],
                        backgroundColor: ['#1cc88a', '#e74a3b'],
                        hoverBackgroundColor: ['#17a673', '#d52a1a'],
                        hoverBorderColor: "rgba(234, 236, 244, 1)",
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                    return label + ': ' + formatRupiah(value) + ' (' + percentage + '%)';
                                }
                            }
                        }
                    },
                    cutout: '70%',
                },
            });
            console.log('✅ Pie chart initialized');
        } catch (error) {
            console.error('❌ Error initializing pie chart:', error);
        }
    }

    // 3. Bar Chart - Perbandingan
    const comparisonCtx = document.getElementById('comparisonChart');
    if (comparisonCtx) {
        try {
            new Chart(comparisonCtx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Pembayaran (Transaksi)',
                            data: chartData.pembayaran,
                            backgroundColor: '#1cc88a',
                            borderColor: '#1cc88a',
                            borderWidth: 1
                        },
                        {
                            label: 'Pengeluaran',
                            data: chartData.pengeluaran,
                            backgroundColor: '#e74a3b',
                            borderColor: '#e74a3b',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + formatRupiah(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return formatRupiah(value);
                                }
                            }
                        }
                    }
                }
            });
            console.log('✅ Comparison chart initialized');
        } catch (error) {
            console.error('❌ Error initializing comparison chart:', error);
        }
    }

    console.log('🎉 All charts initialization completed');
});
</script>