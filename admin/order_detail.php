<?php
include('../config.php');
include('../header.php');

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID pesanan tidak ditemukan.</div>";
    exit;
}

$orderId = (int)$_GET['id'];
$orderSql = "SELECT o.*, u.nama FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = $orderId";
$orderResult = $conn->query($orderSql);

if ($orderResult->num_rows == 0) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    exit;
}

$order = $orderResult->fetch_assoc();

// Ambil juga data pembayaran untuk pesanan ini
$paymentSql = "SELECT * FROM payments WHERE order_id = $orderId LIMIT 1";
$paymentResult = $conn->query($paymentSql);
$payment = $paymentResult->fetch_assoc();
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-eye me-2"></i>Detail Pesanan #<?php echo $order['id']; ?></h2>
            <p class="text-muted">Informasi detail dari pesanan pelanggan.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="manage_orders.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Manajemen Pesanan
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5>Data Pelanggan</h5>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['nama']); ?></p>
                    <p><strong>Jenis Sepatu:</strong> <?php echo htmlspecialchars($order['jenis_sepatu']); ?></p>
                    <p><strong>Layanan:</strong> <?php echo htmlspecialchars($order['layanan']); ?></p>
                </div>
                <div class="col-md-6">
                    <h5>Informasi Pesanan</h5>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
                    <p><strong>Biaya Estimasi:</strong> Rp<?php echo number_format($order['estimasi_biaya'], 0, ',', '.'); ?></p>
                    <p><strong>Metode Bayar:</strong> <?php echo htmlspecialchars(ucfirst($order['metode_bayar'])); ?></p>
                    <p><strong>Tanggal:</strong> <?php echo date('d/m/Y', strtotime($order['created_at'])); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="mb-4">Bukti Pembayaran</h5>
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

                <!-- Status Pembayaran -->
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
                            <img src="../uploads/<?php echo htmlspecialchars($payment['bukti']); ?>" 
                                 alt="Bukti Pembayaran" class="img-fluid">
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

<?php include('../footer.php'); ?>
