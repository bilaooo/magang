<?php
// session_start();
// if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user'){
//     header("Location: ../index.php");
//     exit;
// }
include '../header.php';

include('../config.php');

// Get current user ID
$user_id = $_SESSION['user']['id'];

// Fetch active orders from database using the correct table structure
$activeOrders = [];
$sql = "SELECT id, jenis_sepatu, layanan, estimasi_biaya, metode_bayar, status, created_at 
        FROM orders 
        WHERE user_id = ? AND status != 'Selesai' 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $activeOrders[] = [
            'id' => $row['id'],
            'jenis_sepatu' => $row['jenis_sepatu'],
            'layanan' => $row['layanan'],
            'estimasi_biaya' => $row['estimasi_biaya'],
            'metode_bayar' => $row['metode_bayar'],
            'status' => $row['status'],
            'date' => date('d-m-Y', strtotime($row['created_at']))
        ];
    }
}

// Get total completed orders
$sqlTotal = "SELECT COUNT(*) as total FROM orders WHERE user_id = ?";
$stmtTotal = $conn->prepare($sqlTotal);
$stmtTotal->bind_param("i", $user_id);
$stmtTotal->execute();
$totalResult = $stmtTotal->get_result();
$totalOrders = $totalResult->fetch_assoc()['total'];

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

// Get shoe care tips
$shoeTips = [
    ['title' => 'Bersihkan Sepatu Secara Rutin', 'desc' => 'Bersihkan sepatu Anda secara rutin untuk mencegah penumpukan kotoran dan memperpanjang umur sepatu.'],
    ['title' => 'Keringkan dengan Benar', 'desc' => 'Jangan menjemur sepatu di bawah sinar matahari langsung, keringkan di tempat teduh dengan sirkulasi udara yang baik.'],
    ['title' => 'Simpan dengan Tepat', 'desc' => 'Simpan sepatu di tempat yang kering dan gunakan shoe tree untuk mempertahankan bentuknya.']
];

// Get upcoming features (for announcement)
$announcements = [
    'Layanan Antar-Jemput akan segera hadir bulan depan!',
    'Sistem poin reward akan diimplementasikan dalam waktu dekat.',
    'Aplikasi mobile Shoe Laundry sedang dalam pengembangan.'
];
?>

<!-- Make sure Bootstrap and Font Awesome are properly loaded -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review - Shoe Laundry</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
    
   
</head>
<!-- Main Dashboard Content -->
<div class="container py-4">
    <!-- Header Section with User Info -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card bg-primary text-white shadow-lg border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 me-4">
                            <i class="fas fa-user text-primary fa-2x"></i>
                        </div>
                        <div>
                            <h2 class="mb-1"><?php echo $greeting; ?>, <?php echo $_SESSION['user']['nama']; ?>!</h2>
                            <p class="mb-0 opacity-75"><?php echo $currentDate; ?> | <?php echo $currentTime; ?></p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary-dark py-3">
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <h5 class="mb-0"><?php echo count($activeOrders); ?></h5>
                            <small>Pesanan Aktif</small>
                        </div>
                        <div class="col-6">
                            <h5 class="mb-0"><?php echo $totalOrders; ?></h5>
                            <small>Total Pesanan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h5 class="card-title">Jam Operasional</h5>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Senin - Jumat</span>
                        <span class="fw-bold">08:00 - 20:00</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Sabtu</span>
                        <span class="fw-bold">09:00 - 18:00</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Minggu</span>
                        <span class="fw-bold">10:00 - 16:00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Cards -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">Akses Cepat</h4>
        </div>
        <!-- Kartu Buat Pesanan -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100 border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 mx-auto mb-3" style="width: fit-content;">
                        <i class="fas fa-plus-circle text-primary fa-2x"></i>
                    </div>
                    <h5 class="card-title">Buat Pesanan Baru</h5>
                    <p class="card-text text-muted">Buat pesanan baru untuk layanan cuci sepatu Anda dengan mudah dan cepat.</p>
                    <a href="order.php" class="btn btn-primary w-100">Buat Pesanan</a>
                </div>
            </div>
        </div>
        <!-- Kartu Riwayat Pesanan -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100 border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-secondary bg-opacity-10 p-3 mx-auto mb-3" style="width: fit-content;">
                        <i class="fas fa-history text-secondary fa-2x"></i>
                    </div>
                    <h5 class="card-title">Riwayat Pesanan</h5>
                    <p class="card-text text-muted">Lihat semua riwayat pesanan Anda dan status terkini pesanan.</p>
                    <a href="orders.php" class="btn btn-secondary w-100">Lihat Riwayat</a>
                </div>
            </div>
        </div>
    </div>
    


    <!-- Active Orders Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">Pesanan Aktif</h5>
                    <a href="orders.php" class="text-decoration-none">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body">
                    <?php if (count($activeOrders) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Jenis Sepatu</th>
                                        <th>Layanan</th>
                                        <th>Biaya</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php foreach ($activeOrders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo $order['jenis_sepatu']; ?></td>
                                    <td><?php echo $order['layanan']; ?></td>
                                    <td>Rp<?php echo number_format($order['estimasi_biaya'], 0, ',', '.'); ?></td>
                                    <td><span class="badge bg-info"><?php echo $order['status']; ?></span></td>
                                    <td><?php echo $order['date']; ?></td>
                                    <td>
                                        <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                        <a href="upload_payment.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-success">Upload Bukti</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> Anda tidak memiliki pesanan aktif saat ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">Ringkasan Pesanan</h4>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-clipboard-list text-primary fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $totalOrders; ?></h3>
                    <p class="text-muted mb-0">Total Pesanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(25, 135, 84, 0.1);">
                        <i class="fas fa-check-circle text-success fa-2x"></i>
                    </div>
                    <?php
                    // Count completed orders
                    $sqlCompleted = "SELECT COUNT(*) as completed FROM orders WHERE user_id = ? AND status = 'Selesai'";
                    $stmtCompleted = $conn->prepare($sqlCompleted);
                    $stmtCompleted->bind_param("i", $user_id);
                    $stmtCompleted->execute();
                    $completedResult = $stmtCompleted->get_result();
                    $completedOrders = $completedResult->fetch_assoc()['completed'];
                    ?>
                    <h3 class="mb-1"><?php echo $completedOrders; ?></h3>
                    <p class="text-muted mb-0">Pesanan Selesai</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(255, 193, 7, 0.1);">
                        <i class="fas fa-spinner text-warning fa-2x"></i>
                    </div>
                    <?php
                    // Count in-progress orders
                    $sqlInProgress = "SELECT COUNT(*) as in_progress FROM orders WHERE user_id = ? AND status IN ('Menunggu Konfirmasi', 'Dalam Proses')";
                    $stmtInProgress = $conn->prepare($sqlInProgress);
                    $stmtInProgress->bind_param("i", $user_id);
                    $stmtInProgress->execute();
                    $inProgressResult = $stmtInProgress->get_result();
                    $inProgressOrders = $inProgressResult->fetch_assoc()['in_progress'];
                    ?>
                    <h3 class="mb-1"><?php echo $inProgressOrders; ?></h3>
                    <p class="text-muted mb-0">Dalam Proses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 202, 240, 0.1);">
                        <i class="fas fa-hand-holding text-info fa-2x"></i>
                    </div>
                    <?php
                    // Count ready for pickup orders
                    $sqlReady = "SELECT COUNT(*) as ready FROM orders WHERE user_id = ? AND status = 'Siap Diambil'";
                    $stmtReady = $conn->prepare($sqlReady);
                    $stmtReady->bind_param("i", $user_id);
                    $stmtReady->execute();
                    $readyResult = $stmtReady->get_result();
                    $readyOrders = $readyResult->fetch_assoc()['ready'];
                    ?>
                    <h3 class="mb-1"><?php echo $readyOrders; ?></h3>
                    <p class="text-muted mb-0">Siap Diambil</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Announcements Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Pengumuman</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 me-3">
                            <i class="fas fa-bullhorn text-warning"></i>
                        </div>
                        <h5 class="mb-0">Fitur Mendatang</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($announcements as $announcement): ?>
                            <li class="list-group-item px-0 py-2 border-dashed">
                                <i class="fas fa-check-circle text-success me-2"></i> <?php echo $announcement; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Shoe Care Tips Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">Tips Perawatan Sepatu</h4>
        </div>
        <?php foreach ($shoeTips as $tip): ?>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-info bg-opacity-10 p-2 me-3">
                                <i class="fas fa-lightbulb text-info"></i>
                            </div>
                            <h5 class="mb-0"><?php echo $tip['title']; ?></h5>
                        </div>
                        <p class="card-text"><?php echo $tip['desc']; ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Progress Tracker -->
    <div class="row">
        <div class="col-12">
            <h4 class="mb-3">Proses Layanan Kami</h4>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="position-relative process-steps">
                        <div class="progress" style="height: 1px;">
                            <div class="progress-bar" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between position-relative">
                            <div class="process-step active">
                                <div class="process-point-sm"></div>
                                <div class="mt-3">
                                    <h6 class="mb-1">Pemesanan</h6>
                                    <p class="mb-0 text-muted small">Buat pesanan online</p>
                                </div>
                            </div>
                            <div class="process-step active">
                                <div class="process-point-sm"></div>
                                <div class="mt-3">
                                    <h6 class="mb-1">Pengambilan</h6>
                                    <p class="mb-0 text-muted small">Sepatu diambil/diantar</p>
                                </div>
                            </div>
                            <div class="process-step active">
                                <div class="process-point-sm"></div>
                                <div class="mt-3">
                                    <h6 class="mb-1">Pencucian</h6>
                                    <p class="mb-0 text-muted small">Proses pencucian</p>
                                </div>
                            </div>
                            <div class="process-step active">
                                <div class="process-point-sm"></div>
                                <div class="mt-3">
                                    <h6 class="mb-1">Pengeringan</h6>
                                    <p class="mb-0 text-muted small">Proses pengeringan</p>
                                </div>
                            </div>
                            <div class="process-step active">
                                <div class="process-point-sm"></div>
                                <div class="mt-3">
                                    <h6 class="mb-1">Pengantaran</h6>
                                    <p class="mb-0 text-muted small">Sepatu siap diambil</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add custom CSS -->
<style>
    body {
        background-color: #f8f9fa;
    }
    
    .bg-primary-dark {
        background-color: rgba(13, 110, 253, 0.85);
    }
    
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    
    .border-dashed {
        border-bottom-style: dashed !important;
    }
    
    .process-steps {
        padding: 30px 0;
    }
    
    .process-step {
        width: 20%;
        text-align: center;
        position: relative;
    }
    
    .process-point-sm {
        height: 20px;
        width: 20px;
        border-radius: 50%;
        background-color: #0d6efd;
        margin: 0 auto;
        position: relative;
        top: -10px;
        z-index: 10;
    }
    
    .process-step.active .process-point-sm {
        background-color: #0d6efd;
    }
    
    .process-step:not(.active) .process-point-sm {
        background-color: #dee2e6;
    }
    
    .card {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    
    h4 {
        color: #333;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        font-weight: 600;
        color: #555;
    }
    
    .badge {
        padding: 0.5em 0.75em;
        font-weight: 500;
    }
</style>

<!-- Add Bootstrap and Font Awesome JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include '../footer.php'; ?>

