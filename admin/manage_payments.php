<?php
// admin/manage_payments.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include '../header.php';

// Handle konfirmasi pembayaran langsung di sini
// Handle konfirmasi pembayaran langsung di sini
if (isset($_GET['confirm_id'])) {
  $confirmId = intval($_GET['confirm_id']);
  
  // Cari order_id dari payment
  $paymentCheck = $conn->query("SELECT order_id FROM payments WHERE id='$confirmId' LIMIT 1");
  if ($paymentCheck->num_rows > 0) {
      $paymentData = $paymentCheck->fetch_assoc();
      $orderId = $paymentData['order_id'];

      // Update status pembayaran
      $updatePayment = "UPDATE payments SET status='confirmed' WHERE id='$confirmId'";
      $conn->query($updatePayment);

      // Update status pesanan juga
      $updateOrder = "UPDATE orders SET status='Dalam Proses' WHERE id='$orderId'";
      $conn->query($updateOrder);

      echo "<script>alert('Pembayaran berhasil dikonfirmasi dan status pesanan diperbarui.'); window.location.href='manage_payments.php';</script>";
      exit;
  } else {
      echo "<script>alert('Data pembayaran tidak ditemukan!');</script>";
  }
}


// Query untuk menampilkan data pembayaran
$sql = "SELECT p.*, o.id AS order_id, u.nama FROM payments p 
        JOIN orders o ON p.order_id = o.id 
        JOIN users u ON o.user_id = u.id
        ORDER BY p.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">Data Pembayaran</h2>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Pembayaran</th>
                            <th>ID Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Metode Bayar</th>
                            <th>Bukti Transfer</th>
                            <th>Status Konfirmasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($payment = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?php echo $payment['id']; ?></strong></td>
                            <td>#<?php echo $payment['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($payment['nama']); ?></td>
                            <td><?php echo htmlspecialchars($payment['metode_bayar']); ?></td>
                            <td>
                                <?php if($payment['bukti']) { 
                                    echo "<img src='../uploads/".htmlspecialchars($payment['bukti'])."' width='100' class='img-thumbnail'>"; 
                                } else {
                                    echo "-";
                                } ?>
                            </td>
                            <td>
                                <?php if ($payment['status'] == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                <?php elseif ($payment['status'] == 'confirmed'): ?>
                                    <span class="badge bg-success">Terkonfirmasi</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($payment['status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($payment['status'] == 'pending'): ?>
                                    <a href="manage_payments.php?confirm_id=<?php echo $payment['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Apakah yakin ingin konfirmasi pembayaran ini?')">Konfirmasi</a>
                                <?php else: ?>
                                    <span class="text-muted small">Sudah dikonfirmasi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
