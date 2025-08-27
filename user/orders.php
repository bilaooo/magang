<?php
// user/orders.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

$userId = $_SESSION['user']['id'];
$sql = "SELECT * FROM orders WHERE user_id = '$userId' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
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
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-history me-2"></i>Riwayat Pesanan</h2>
            <p class="text-muted">Berikut adalah daftar semua pesanan yang pernah Anda buat.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if($result->num_rows > 0): ?>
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
                            <?php while($order = $result->fetch_assoc()): ?>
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
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
                                            </span>
                                        <?php elseif($order['status'] == 'Dalam Proses' || $order['status'] == 'processing'): ?>
                                            <span class="badge bg-info text-white">
                                                <i class="fas fa-spinner me-1"></i>Dalam Proses
                                            </span>
                                        <?php elseif($order['status'] == 'Siap Diambil'): ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-box me-1"></i>Siap Diambil
                                            </span>
                                        <?php elseif($order['status'] == 'Selesai' || $order['status'] == 'completed'): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d-m-Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i>Detail
                                            </a>
                                            <a href="print_receipt.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-info" target="_blank">
                                                <i class="fas fa-print me-1"></i>Cetak
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-shopping-bag fa-4x text-muted"></i>
                    </div>
                    <h4>Belum Ada Pesanan</h4>
                    <p class="text-muted">Anda belum memiliki riwayat pesanan. Mulai buat pesanan sekarang!</p>
                    <a href="order.php" class="btn btn-primary mt-2">
                        <i class="fas fa-plus-circle me-2"></i>Buat Pesanan Baru
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Order Statistics -->
    <?php if($result->num_rows > 0): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Statistik Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <?php
                        // Reset result pointer
                        mysqli_data_seek($result, 0);
                        
                        // Count total orders
                        $totalOrders = $result->num_rows;
                        
                        // Count orders by status
                        $pendingOrders = 0;
                        $processingOrders = 0;
                        $readyOrders = 0;
                        $completedOrders = 0;
                        
                        while($order = $result->fetch_assoc()) {
                            if($order['status'] == 'Menunggu Konfirmasi' || $order['status'] == 'pending') {
                                $pendingOrders++;
                            } elseif($order['status'] == 'Dalam Proses' || $order['status'] == 'processing') {
                                $processingOrders++;
                            } elseif($order['status'] == 'Siap Diambil') {
                                $readyOrders++;
                            } elseif($order['status'] == 'Selesai' || $order['status'] == 'completed') {
                                $completedOrders++;
                            }
                        }
                        ?>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3">
                                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                                    <i class="fas fa-clipboard-list text-primary fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $totalOrders; ?></h3>
                                <p class="text-muted mb-0">Total Pesanan</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3">
                                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(255, 193, 7, 0.1);">
                                    <i class="fas fa-clock text-warning fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $pendingOrders; ?></h3>
                                <p class="text-muted mb-0">Menunggu Konfirmasi</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3">
                                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 202, 240, 0.1);">
                                    <i class="fas fa-spinner text-info fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $processingOrders; ?></h3>
                                <p class="text-muted mb-0">Dalam Proses</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3">
                                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(25, 135, 84, 0.1);">
                                    <i class="fas fa-check-circle text-success fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $completedOrders; ?></h3>
                                <p class="text-muted mb-0">Selesai</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
