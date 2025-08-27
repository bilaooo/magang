<?php
// admin/report.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

// Set default date range (current month)
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Overall statistics
$sql = "SELECT 
            COUNT(*) as total_orders, 
            SUM(estimasi_biaya) as total_income,
            COUNT(CASE WHEN status = 'Selesai' OR status = 'completed' THEN 1 END) as completed_orders,
            COUNT(CASE WHEN status = 'Menunggu Konfirmasi' OR status = 'pending' THEN 1 END) as pending_orders,
            COUNT(CASE WHEN status = 'Dalam Proses' OR status = 'processing' THEN 1 END) as processing_orders,
            COUNT(CASE WHEN status = 'Siap Diambil' THEN 1 END) as ready_orders
        FROM orders 
        WHERE created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";
$result = $conn->query($sql);
$report = $result->fetch_assoc();

// Get orders by service type
$serviceTypeSql = "SELECT jenis_sepatu, COUNT(*) as count, SUM(estimasi_biaya) as income 
                  FROM orders 
                  WHERE created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'
                  GROUP BY jenis_sepatu 
                  ORDER BY count DESC";
$serviceTypeResult = $conn->query($serviceTypeSql);
$serviceTypes = [];
while($row = $serviceTypeResult->fetch_assoc()) {
    $serviceTypes[] = $row;
}

// Get orders by payment method
$paymentMethodSql = "SELECT metode_bayar, COUNT(*) as count, SUM(estimasi_biaya) as income 
                    FROM orders 
                    WHERE created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'
                    GROUP BY metode_bayar";
$paymentMethodResult = $conn->query($paymentMethodSql);
$paymentMethods = [];
while($row = $paymentMethodResult->fetch_assoc()) {
    $paymentMethods[] = $row;
}

// Get daily orders for chart
$dailyOrdersSql = "SELECT DATE(created_at) as date, COUNT(*) as count, SUM(estimasi_biaya) as income 
                  FROM orders 
                  WHERE created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'
                  GROUP BY DATE(created_at) 
                  ORDER BY date";
$dailyOrdersResult = $conn->query($dailyOrdersSql);
$dailyOrders = [];
$dailyLabels = [];
$dailyData = [];
$dailyIncome = [];

while($row = $dailyOrdersResult->fetch_assoc()) {
    $dailyOrders[] = $row;
    $dailyLabels[] = date('d M', strtotime($row['date']));
    $dailyData[] = $row['count'];
    $dailyIncome[] = $row['income'];
}

// Get recent orders
$recentOrdersSql = "SELECT o.*, u.nama as customer_name 
                   FROM orders o 
                   JOIN users u ON o.user_id = u.id 
                   WHERE o.created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'
                   ORDER BY o.created_at DESC 
                   LIMIT 10";
$recentOrdersResult = $conn->query($recentOrdersSql);
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-chart-bar me-2"></i>Laporan Transaksi</h2>
            <p class="text-muted">Analisis dan laporan transaksi untuk membantu pengambilan keputusan.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="dashboard.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
            <button type="button" class="btn btn-primary" onclick="printReport()">
                <i class="fas fa-print me-2"></i>Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $startDate; ?>">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $endDate; ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-clipboard-list text-primary fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $report['total_orders']; ?></h3>
                    <p class="text-muted mb-0">Total Pesanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(25, 135, 84, 0.1);">
                        <i class="fas fa-money-bill-wave text-success fa-2x"></i>
                    </div>
                    <h3 class="mb-1">Rp<?php echo number_format($report['total_income'], 0, ',', '.'); ?></h3>
                    <p class="text-muted mb-0">Total Pendapatan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 202, 240, 0.1);">
                        <i class="fas fa-check-circle text-info fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $report['completed_orders']; ?></h3>
                    <p class="text-muted mb-0">Pesanan Selesai</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(255, 193, 7, 0.1);">
                        <i class="fas fa-spinner text-warning fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $report['processing_orders'] + $report['pending_orders'] + $report['ready_orders']; ?></h3>
                    <p class="text-muted mb-0">Pesanan Aktif</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <!-- Daily Orders Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tren Pesanan Harian</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="chartOptions" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="chartOptions">
                            <li><a class="dropdown-item" href="#" onclick="exportChart('dailyChart')">Unduh Grafik</a></li>
                            <li><a class="dropdown-item" href="#" onclick="exportCSV('daily')">Unduh Data (CSV)</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="dailyChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Service Type Pie Chart -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pesanan per Jenis Sepatu</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="pieChartOptions" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="pieChartOptions">
                            <li><a class="dropdown-item" href="#" onclick="exportChart('serviceTypeChart')">Unduh Grafik</a></li>
                            <li><a class="dropdown-item" href="#" onclick="exportCSV('serviceType')">Unduh Data (CSV)</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="serviceTypeChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Method and Service Type Tables -->
    <div class="row mb-4">
        <!-- Payment Method Table -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Metode Pembayaran</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <th class="text-center">Jumlah Pesanan</th>
                                    <th class="text-end">Total Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($paymentMethods) > 0): ?>
                                    <?php foreach($paymentMethods as $method): ?>
                                        <tr>
                                            <td>
                                                <?php if($method['metode_bayar'] == 'tunai'): ?>
                                                    <i class="fas fa-money-bill-wave text-success me-2"></i>Tunai
                                                <?php else: ?>
                                                    <i class="fas fa-credit-card text-primary me-2"></i>Transfer Bank
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center"><?php echo $method['count']; ?></td>
                                            <td class="text-end">Rp<?php echo number_format($method['income'], 0, ',', '.'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-3">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Type Table -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Jenis Sepatu</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis Sepatu</th>
                                    <th class="text-center">Jumlah Pesanan</th>
                                    <th class="text-end">Total Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($serviceTypes) > 0): ?>
                                    <?php foreach($serviceTypes as $type): ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-shoe-prints text-primary me-2"></i><?php echo $type['jenis_sepatu']; ?>
                                            </td>
                                            <td class="text-center"><?php echo $type['count']; ?></td>
                                            <td class="text-end">Rp<?php echo number_format($type['income'], 0, ',', '.'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-3">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pesanan Terbaru</h5>
                    <a href="manage_orders.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <?php if($recentOrdersResult && $recentOrdersResult->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Pelanggan</th>
                                        <th>Jenis Sepatu</th>
                                        <th>Layanan</th>
                                        <th>Biaya</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($order = $recentOrdersResult->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo $order['customer_name']; ?></td>
                                            <td><?php echo $order['jenis_sepatu']; ?></td>
                                            <td><?php echo $order['layanan']; ?></td>
                                            <td>Rp<?php echo number_format($order['estimasi_biaya'], 0, ',', '.'); ?></td>
                                            <td>
                                                <?php if($order['status'] == 'Menunggu Konfirmasi' || $order['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                                <?php elseif($order['status'] == 'Dalam Proses' || $order['status'] == 'processing'): ?>
                                                    <span class="badge bg-info">Dalam Proses</span>
                                                <?php elseif($order['status'] == 'Siap Diambil'): ?>
                                                    <span class="badge bg-primary">Siap Diambil</span>
                                                <?php elseif($order['status'] == 'Selesai' || $order['status'] == 'completed'): ?>
                                                    <span class="badge bg-success">Selesai</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?php echo $order['status']; ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5>Tidak Ada Pesanan</h5>
                            <p class="text-muted">Tidak ada pesanan dalam periode yang dipilih.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Daily Orders Chart
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    const dailyChart = new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dailyLabels); ?>,
            datasets: [
                {
                    label: 'Jumlah Pesanan',
                    data: <?php echo json_encode($dailyData); ?>,
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: 'rgba(13, 110, 253, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    yAxisID: 'y'
                },
                {
                    label: 'Pendapatan (Rp)',
                    data: <?php echo json_encode($dailyIncome); ?>,
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                    pointBackgroundColor: 'rgba(25, 135, 84, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.7)',
                    padding: 10,
                    titleFont: {
                        size: 14
                    },
                    bodyFont: {
                        size: 14
                    },
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.label === 'Pendapatan (Rp)') {
                                return `Pendapatan: Rp${context.raw.toLocaleString('id-ID')}`;
                            } else {
                                return `Jumlah Pesanan: ${context.raw}`;
                            }
                        }
                    }
                },
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Jumlah Pesanan'
                    },
                    ticks: {
                        precision: 0
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Pendapatan (Rp)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });

    // Service Type Pie Chart
    const serviceTypeCtx = document.getElementById('serviceTypeChart').getContext('2d');
    
    // Prepare data for pie chart
    const serviceTypeLabels = [];
    const serviceTypeData = [];
    const serviceTypeColors = [
        'rgba(13, 110, 253, 0.7)',
        'rgba(25, 135, 84, 0.7)',
        'rgba(13, 202, 240, 0.7)',
        'rgba(255, 193, 7, 0.7)',
        'rgba(220, 53, 69, 0.7)'
    ];
    
    <?php foreach($serviceTypes as $index => $type): ?>
        serviceTypeLabels.push('<?php echo $type['jenis_sepatu']; ?>');
        serviceTypeData.push(<?php echo $type['count']; ?>);
    <?php endforeach; ?>
    
    const serviceTypeChart = new Chart(serviceTypeCtx, {
        type: 'pie',
        data: {
            labels: serviceTypeLabels,
            datasets: [{
                data: serviceTypeData,
                backgroundColor: serviceTypeColors,
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.7)',
                    padding: 10,
                    titleFont: {
                        size: 14
                    },
                    bodyFont: {
                        size: 14
                    },
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((context.raw / total) * 100);
                            return `${context.label}: ${context.raw} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Export chart as image
    function exportChart(chartId) {
        const canvas = document.getElementById(chartId);
        const image = canvas.toDataURL('image/png');
        
        const link = document.createElement('a');
        link.href = image;
        link.download = `${chartId}-${new Date().toISOString().slice(0, 10)}.png`;
        link.click();
    }

    // Export data as CSV
    function exportCSV(type) {
        let csvContent = 'data:text/csv;charset=utf-8,';
        let data = [];
        
        if (type === 'daily') {
            csvContent += 'Tanggal,Jumlah Pesanan,Pendapatan\n';
            
            const labels = <?php echo json_encode($dailyLabels); ?>;
            const counts = <?php echo json_encode($dailyData); ?>;
            const incomes = <?php echo json_encode($dailyIncome); ?>;
            
            for (let i = 0; i < labels.length; i++) {
                data.push(`${labels[i]},${counts[i]},${incomes[i]}`);
            }
        } else if (type === 'serviceType') {
            csvContent += 'Jenis Sepatu,Jumlah Pesanan,Pendapatan\n';
            
            <?php foreach($serviceTypes as $type): ?>
                data.push('<?php echo $type['jenis_sepatu']; ?>,<?php echo $type['count']; ?>,<?php echo $type['income']; ?>');
            <?php endforeach; ?>
        }
        
        csvContent += data.join('\n');
        
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement('a');
        link.setAttribute('href', encodedUri);
        link.setAttribute('download', `${type}-report-${new Date().toISOString().slice(0, 10)}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // Print report
    function printReport() {
        window.print();
    }
</script>

<!-- Print styles -->
<style>
    @media print {
        .navbar, .footer, .btn, .dropdown, .dropdown-menu {
            display: none !important;
        }
        
        .container-fluid {
            width: 100% !important;
            padding: 0 !important;
        }
        
        .card {
            break-inside: avoid;
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        
        .card-header {
            background-color: #f8f9fa !important;
            color: #000 !important;
        }
        
        h2 {
            margin-top: 20px !important;
        }
        
        canvas {
            max-width: 100% !important;
            height: auto !important;
        }
    }
</style>

<?php include '../footer.php'; ?>
