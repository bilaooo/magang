<?php
// admin/user_orders.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

// Check if user ID is provided
if(!isset($_GET['user_id']) || empty($_GET['user_id'])) {
    echo "<script>alert('ID pengguna tidak valid.'); window.location.href='manage_users.php';</script>";
    exit;
}

$userId = $conn->real_escape_string($_GET['user_id']);

// Get user details
$userSql = "SELECT * FROM users WHERE id='$userId' AND role='user'";
$userResult = $conn->query($userSql);

if(!$userResult || $userResult->num_rows == 0) {
    echo "<script>alert('Pengguna tidak ditemukan.'); window.location.href='manage_users.php';</script>";
    exit;
}

$user = $userResult->fetch_assoc();

// Get user orders
$ordersSql = "SELECT * FROM orders WHERE user_id='$userId' ORDER BY created_at DESC";
$ordersResult = $conn->query($ordersSql);
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-clipboard-list me-2"></i>Pesanan Pengguna</h2>
            <p class="text-muted">Melihat semua pesanan dari <strong><?php echo $user['nama']; ?></strong>.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="manage_users.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Pengguna
            </a>
            <a href="view_user.php?id=<?php echo $userId; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-user me-2"></i>Lihat Profil
            </a>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if($ordersResult && $ordersResult->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Jenis Sepatu</th>
                                <th>Layanan</th>
                                <th>Biaya</th>
                                <th>Metode Bayar</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($order = $ordersResult->fetch_assoc()): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td><?php echo $order['jenis_sepatu']; ?></td>
                                    <td><?php echo $order['layanan']; ?></td>
                                    <td>Rp<?php echo number_format($order['estimasi_biaya'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php if($order['metode_bayar'] == 'tunai'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success">
                                                <i class="fas fa-money-bill-wave me-1"></i>Tunai
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                                <i class="fas fa-credit-card me-1"></i>Transfer
                                            </span>
                                        <?php endif; ?>
                                    </td>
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
                                    <td>
                                        <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                    <h4>Tidak Ada Pesanan</h4>
                    <p class="text-muted">Pengguna ini belum memiliki pesanan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
