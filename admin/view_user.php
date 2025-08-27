<?php
// admin/view_user.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

// Check if user ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID pengguna tidak valid.'); window.location.href='manage_users.php';</script>";
    exit;
}

$userId = $conn->real_escape_string($_GET['id']);

// Get user details
$sql = "SELECT * FROM users WHERE id='$userId' AND role='user'";
$result = $conn->query($sql);

if(!$result || $result->num_rows == 0) {
    echo "<script>alert('Pengguna tidak ditemukan.'); window.location.href='manage_users.php';</script>";
    exit;
}

$user = $result->fetch_assoc();

// Get user order statistics
$ordersSql = "SELECT COUNT(*) as total_orders, SUM(estimasi_biaya) as total_spent FROM orders WHERE user_id='$userId'";
$ordersResult = $conn->query($ordersSql);
$ordersData = $ordersResult->fetch_assoc();

$totalOrders = $ordersData['total_orders'] ?? 0;
$totalSpent = $ordersData['total_spent'] ?? 0;

// Get recent orders
$recentOrdersSql = "SELECT * FROM orders WHERE user_id='$userId' ORDER BY created_at DESC LIMIT 5";
$recentOrdersResult = $conn->query($recentOrdersSql);
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-user me-2"></i>Detail Pengguna</h2>
            <p class="text-muted">Melihat informasi lengkap pengguna.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="manage_users.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="edit_user.php?id=<?php echo $userId; ?>" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
        </div>
    </div>

    <div class="row">
        <!-- User Information -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-placeholder mb-3">
                            <i class="fas fa-user fa-3x text-primary"></i>
                        </div>
                        <h4><?php echo $user['nama']; ?></h4>
                        <p class="text-muted mb-0"><?php echo $user['email']; ?></p>
                    </div>
                    
                    <hr>
                    
                    <h6 class="text-muted mb-3">Informasi Dasar</h6>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Username:</strong></p>
                        <p><?php echo $user['username']; ?></p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Email:</strong></p>
                        <p><?php echo $user['email']; ?></p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Tanggal Registrasi:</strong></p>
                        <p><?php echo date('d F Y H:i', strtotime($user['created_at'])); ?></p>
                    </div>
                    
                    <hr>
                    
                    <h6 class="text-muted mb-3">Informasi Kontak</h6>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Alamat:</strong></p>
                        <p><?php echo !empty($user['alamat']) ? $user['alamat'] : 'Tidak ada'; ?></p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1"><strong>Telepon:</strong></p>
                        <p><?php echo !empty($user['telp']) ? $user['telp'] : 'Tidak ada'; ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Statistics and Recent Orders -->
        <div class="col-lg-8">
            <!-- Order Statistics -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Statistik Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                                <i class="fas fa-clipboard-list text-primary fa-2x"></i>
                            </div>
                            <h3 class="mb-1"><?php echo $totalOrders; ?></h3>
                            <p class="text-muted mb-0">Total Pesanan</p>
                        </div>
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(25, 135, 84, 0.1);">
                                <i class="fas fa-money-bill-wave text-success fa-2x"></i>
                            </div>
                            <h3 class="mb-1">Rp<?php echo number_format($totalSpent, 0, ',', '.'); ?></h3>
                            <p class="text-muted mb-0">Total Pengeluaran</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 202, 240, 0.1);">
                                <i class="fas fa-shopping-bag text-info fa-2x"></i>
                            </div>
                            <h3 class="mb-1"><?php echo $totalOrders > 0 ? number_format($totalSpent / $totalOrders, 0, ',', '.') : 0; ?></h3>
                            <p class="text-muted mb-0">Rata-rata Pesanan</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="user_orders.php?user_id=<?php echo $userId; ?>" class="btn btn-outline-primary">
                        <i class="fas fa-clipboard-list me-2"></i>Lihat Semua Pesanan
                    </a>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Pesanan Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <?php if($recentOrdersResult && $recentOrdersResult->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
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
                            <p class="text-muted">Pengguna ini belum memiliki pesanan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background-color: rgba(13, 110, 253, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
</style>

<?php include '../footer.php'; ?>
