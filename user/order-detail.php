<?php
// user/order-detail.php
session_start();
include('../config.php');
include('../header.php');

// Cek login user
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

// Cek ada id pesanan
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID pesanan tidak ditemukan.</div>";
    exit;
}

$orderId = (int)$_GET['id'];
$userId  = $_SESSION['user']['id'];

// Cek apakah pesanan milik user
$orderSql = "SELECT * FROM orders WHERE id = $orderId AND user_id = $userId";
$orderResult = $conn->query($orderSql);

if ($orderResult->num_rows == 0) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    exit;
}

$order = $orderResult->fetch_assoc();

// Ambil data pembayaran
$paymentSql = "SELECT * FROM payments WHERE order_id = $orderId LIMIT 1";
$paymentResult = $conn->query($paymentSql);
$payment = $paymentResult->fetch_assoc();
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">Detail Pesanan #<?php echo $order['id']; ?></h5>
                    <a href="orders.php" class="text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Pesanan
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <h6>Informasi Pesanan</h6>
                            <p><strong>Jenis Sepatu:</strong> <?php echo htmlspecialchars($order['jenis_sepatu']); ?></p>
                            <p><strong>Layanan:</strong> <?php echo htmlspecialchars($order['layanan']); ?></p>
                            <p><strong>Biaya Estimasi:</strong> Rp<?php echo number_format($order['estimasi_biaya'], 0, ',', '.'); ?></p>
                            <p><strong>Metode Pembayaran:</strong> <?php echo ucfirst(htmlspecialchars($order['metode_bayar'])); ?></p>
                            <p><strong>Tanggal Pemesanan:</strong> <?php echo date('d/m/Y', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Status Pesanan</h6>
                            <?php if ($order['status'] == 'Menunggu Konfirmasi'): ?>
                                <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                            <?php elseif ($order['status'] == 'Dalam Proses'): ?>
                                <span class="badge bg-info">Dalam Proses</span>
                            <?php elseif ($order['status'] == 'Siap Diambil'): ?>
                                <span class="badge bg-success">Siap Diambil</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($order['status']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <h6>Bukti Pembayaran</h6>
                            <?php if ($payment && $payment['bukti']) : ?>
                                <div class="d-flex flex-column align-items-start">
                                    <!-- Thumbnail kecil -->
                                    <img src="../uploads/<?php echo htmlspecialchars($payment['bukti']); ?>" 
                                         alt="Bukti Pembayaran" 
                                         class="img-thumbnail mb-2" style="max-width: 150px; cursor: pointer;" 
                                         data-bs-toggle="modal" data-bs-target="#buktiModal">

                                    <!-- Tombol lihat lebih jelas -->
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#buktiModal">
                                        <i class="fas fa-search-plus me-2"></i>Lihat Lebih Jelas
                                    </button>

                                    <p class="mt-3"><strong>Status Pembayaran:</strong> 
                                        <?php if ($payment['status'] == 'pending') : ?>
                                            <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                        <?php elseif ($payment['status'] == 'confirmed') : ?>
                                            <span class="badge bg-success">Terkonfirmasi</span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($payment['status']); ?></span>
                                        <?php endif; ?>
                                    </p>
                                </div>

                                <!-- Modal Bootstrap -->
                                <div class="modal fade" id="buktiModal" tabindex="-1" aria-labelledby="buktiModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="buktiModalLabel">Bukti Pembayaran</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="../uploads/<?php echo htmlspecialchars($payment['bukti']); ?>" alt="Bukti Pembayaran" class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php else : ?>
                                <div class="alert alert-info">Belum ada bukti pembayaran yang diupload.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>
