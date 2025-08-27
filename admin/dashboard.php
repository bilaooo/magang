<?php
// admin/dashboard.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

// Get statistics for dashboard
// Total Users
$sqlUsers = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$resultUsers = $conn->query($sqlUsers);
$totalUsers = $resultUsers->fetch_assoc()['total'];

// Total Orders
$sqlOrders = "SELECT COUNT(*) as total FROM orders";
$resultOrders = $conn->query($sqlOrders);
$totalOrders = $resultOrders->fetch_assoc()['total'];

// Pending Orders
$sqlPending = "SELECT COUNT(*) as total FROM orders WHERE status IN ('Menunggu Konfirmasi', 'pending')";
$resultPending = $conn->query($sqlPending);
$pendingOrders = $resultPending->fetch_assoc()['total'];

// Processing Orders
$sqlProcessing = "SELECT COUNT(*) as total FROM orders WHERE status IN ('Dalam Proses', 'processing')";
$resultProcessing = $conn->query($sqlProcessing);
$processingOrders = $resultProcessing->fetch_assoc()['total'];

// Ready for Pickup Orders
$sqlReady = "SELECT COUNT(*) as total FROM orders WHERE status = 'Siap Diambil'";
$resultReady = $conn->query($sqlReady);
$readyOrders = $resultReady->fetch_assoc()['total'];

// Completed Orders
$sqlCompleted = "SELECT COUNT(*) as total FROM orders WHERE status IN ('Selesai', 'completed')";
$resultCompleted = $conn->query($sqlCompleted);
$completedOrders = $resultCompleted->fetch_assoc()['total'];

// Total Revenue
$sqlRevenue = "SELECT SUM(estimasi_biaya) as total FROM orders";
$resultRevenue = $conn->query($sqlRevenue);
$totalRevenue = $resultRevenue->fetch_assoc()['total'] ?? 0;

// Recent Orders (last 5)
$sqlRecentOrders = "SELECT o.*, u.nama as customer_name 
                   FROM orders o 
                   JOIN users u ON o.user_id = u.id 
                   ORDER BY o.created_at DESC LIMIT 5";
$resultRecentOrders = $conn->query($sqlRecentOrders);

// Recent Users (last 5)
$sqlRecentUsers = "SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5";
$resultRecentUsers = $conn->query($sqlRecentUsers);

// Monthly Orders (for chart)
$sqlMonthlyOrders = "SELECT 
                      MONTH(created_at) as month, 
                      COUNT(*) as total 
                    FROM orders 
                    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
                    GROUP BY MONTH(created_at) 
                    ORDER BY MONTH(created_at)";
$resultMonthlyOrders = $conn->query($sqlMonthlyOrders);
$monthlyOrders = [];
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

// Initialize all months with 0
for ($i = 0; $i < 6; $i++) {
    $monthIndex = (date('n') - 6 + $i) % 12;
    if ($monthIndex <= 0) $monthIndex += 12;
    $monthlyOrders[$monthIndex] = 0;
}

// Fill in actual data
while ($row = $resultMonthlyOrders->fetch_assoc()) {
    $monthlyOrders[$row['month']] = (int)$row['total'];
}

// Sort by month
ksort($monthlyOrders);

// Format for chart
$chartLabels = [];
$chartData = [];
foreach ($monthlyOrders as $month => $count) {
    $chartLabels[] = $months[$month - 1];
    $chartData[] = $count;
}

// Get current date and time
$currentDate = date('l, d F Y');
$currentTime = date('H:i');

// Get random greeting based on time of day
$hour = date('H');
if ($hour >= 5 && $hour < 12) {
    $greeting = "Selamat Pagi";
} elseif ($hour >= 12 && $hour < 15) {
    $greeting = "Selamat Siang";
} elseif ($hour >= 15 && $hour < 18) {
    $greeting = "Selamat Sore";
} else {
    $greeting = "Selamat Malam";
}
?>

<div class="container-fluid py-4">
    <!-- Header Section with Admin Info -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card bg-primary text-white shadow-lg border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 me-4">
                            <i class="fas fa-user-shield text-primary fa-2x"></i>
                        </div>
                        <div>
                            <h2 class="mb-1"><?php echo $greeting; ?>, <?php echo $_SESSION['user']['nama']; ?>!</h2>
                            <p class="mb-0 opacity-75"><?php echo $currentDate; ?> | <?php echo $currentTime; ?></p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary-dark py-3">
                    <div class="row text-center">
                        <div class="col-4 border-end">
                            <h5 class="mb-0"><?php echo $totalUsers; ?></h5>
                            <small>Total Pengguna</small>
                        </div>
                        <div class="col-4 border-end">
                            <h5 class="mb-0"><?php echo $totalOrders; ?></h5>
                            <small>Total Pesanan</small>
                        </div>
                        <div class="col-4">
                            <h5 class="mb-0">Rp<?php echo number_format($totalRevenue, 0, ',', '.'); ?></h5>
                            <small>Total Pendapatan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h5 class="card-title">Akses Cepat</h5>
                    <div class="list-group list-group-flush">
                        <a href="manage_orders.php" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="fas fa-clipboard-list text-primary me-3"></i>
                            <span>Kelola Pesanan</span>
                            <span class="badge bg-primary rounded-pill ms-auto"><?php echo $totalOrders; ?></span>
                        </a>
                        <a href="manage_users.php" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="fas fa-users text-success me-3"></i>
                            <span>Kelola Pengguna</span>
                            <span class="badge bg-success rounded-pill ms-auto"><?php echo $totalUsers; ?></span>
                        </a>
                        <a href="manage_services.php" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="fas fa-concierge-bell text-info me-3"></i>
                            <span>Kelola Layanan</span>
                        </a>
                        <a href="report.php" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="fas fa-chart-bar text-warning me-3"></i>
                            <span>Lihat Laporan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Statistics -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">Statistik Pesanan</h4>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(255, 193, 7, 0.1);">
                        <i class="fas fa-clock text-warning fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $pendingOrders; ?></h3>
                    <p class="text-muted mb-0">Menunggu Konfirmasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 202, 240, 0.1);">
                        <i class="fas fa-spinner text-info fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $processingOrders; ?></h3>
                    <p class="text-muted mb-0">Dalam Proses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-box text-primary fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $readyOrders; ?></h3>
                    <p class="text-muted mb-0">Siap Diambil</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(25, 135, 84, 0.1);">
                        <i class="fas fa-check-circle text-success fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $completedOrders; ?></h3>
                    <p class="text-muted mb-0">Selesai</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Data -->
    <div class="row">
        <!-- Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tren Pesanan 6 Bulan Terakhir</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="chartOptions" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="chartOptions">
                            <li><a class="dropdown-item" href="report.php">Lihat Laporan Lengkap</a></li>
                            <li><a class="dropdown-item" href="#" onclick="printChart()">Cetak Grafik</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="exportCSV()">Export Data (CSV)</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="ordersChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pengguna Terbaru</h5>
                    <a href="manage_users.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php if ($resultRecentUsers->num_rows > 0): ?>
                            <?php while ($user = $resultRecentUsers->fetch_assoc()): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-light p-2 me-3">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0"><?php echo $user['nama']; ?></h6>
                                            <small class="text-muted"><?php echo $user['email']; ?></small>
                                        </div>
                                    </div>
                                    <small class="text-muted"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></small>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center py-4">
                                <i class="fas fa-users text-muted mb-2"></i>
                                <p class="mb-0">Belum ada pengguna terdaftar</p>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pesanan Terbaru</h5>
                    <a href="manage_orders.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <?php if ($resultRecentOrders->num_rows > 0): ?>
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
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($order = $resultRecentOrders->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo $order['customer_name']; ?></td>
                                            <td><?php echo $order['jenis_sepatu']; ?></td>
                                            <td><?php echo $order['layanan']; ?></td>
                                            <td>Rp<?php echo number_format($order['estimasi_biaya'], 0, ',', '.'); ?></td>
                                            <td>
                                                <?php if ($order['status'] == 'Menunggu Konfirmasi' || $order['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                                <?php elseif ($order['status'] == 'Dalam Proses' || $order['status'] == 'processing'): ?>
                                                    <span class="badge bg-info">Dalam Proses</span>
                                                <?php elseif ($order['status'] == 'Siap Diambil'): ?>
                                                    <span class="badge bg-primary">Siap Diambil</span>
                                                <?php elseif ($order['status'] == 'Selesai' || $order['status'] == 'completed'): ?>
                                                    <span class="badge bg-success">Selesai</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?php echo $order['status']; ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                            <h5>Belum Ada Pesanan</h5>
                            <p class="text-muted">Belum ada pesanan yang dibuat oleh pelanggan.</p>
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
    // Orders Chart
    const ctx = document.getElementById('ordersChart').getContext('2d');
    const ordersChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chartLabels); ?>,
            datasets: [{
                label: 'Jumlah Pesanan',
                data: <?php echo json_encode($chartData); ?>,
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: 'rgba(13, 110, 253, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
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
                            return `Jumlah Pesanan: ${context.raw}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Print Chart
    function printChart() {
        const canvas = document.getElementById('ordersChart');
        const dataUrl = canvas.toDataURL('image/png');
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Tren Pesanan - Shoe Laundry</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { text-align: center; margin-bottom: 20px; }
                        .chart-container { text-align: center; }
                        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
                    </style>
                </head>
                <body>
                    <h1>Tren Pesanan 6 Bulan Terakhir</h1>
                    <div class="chart-container">
                        <img src="${dataUrl}" alt="Tren Pesanan">
                    </div>
                    <div class="footer">
                        <p>Dicetak pada: ${new Date().toLocaleString()}</p>
                        <p>Shoe Laundry Admin Dashboard</p>
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
        setTimeout(() => {
            printWindow.print();
        }, 500);
    }

    // Export CSV
    function exportCSV() {
        const labels = <?php echo json_encode($chartLabels); ?>;
        const data = <?php echo json_encode($chartData); ?>;
        
        let csvContent = "data:text/csv;charset=utf-8,Bulan,Jumlah Pesanan\n";
        
        labels.forEach((label, index) => {
            csvContent += `${label},${data[index]}\n`;
        });
        
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "tren_pesanan.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>

<?php include '../footer.php'; ?>
