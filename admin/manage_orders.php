<?php

include('../config.php');
include('../header.php');

// Handle status updates
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])){
    $orderId = $conn->real_escape_string($_POST['order_id']);
    $status  = $conn->real_escape_string($_POST['status']);
    $updateSql = "UPDATE orders SET status='$status' WHERE id='$orderId'";
    
    if($conn->query($updateSql)){
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                Status pesanan #$orderId berhasil diperbarui menjadi '$status'.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Gagal memperbarui status: " . $conn->error . "
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
    
}

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$statusFilter = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$dateFilter = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';

// Build the query with filters
$sql = "SELECT o.*, u.nama FROM orders o JOIN users u ON o.user_id = u.id WHERE 1=1";

if(!empty($search)) {
    $sql .= " AND (o.id LIKE '%$search%' OR u.nama LIKE '%$search%' OR o.jenis_sepatu LIKE '%$search%')";
}

if(!empty($statusFilter)) {
    $sql .= " AND o.status = '$statusFilter'";
}

if(!empty($dateFilter)) {
    $sql .= " AND DATE(o.created_at) = '$dateFilter'";
}

$sql .= " ORDER BY o.created_at DESC";

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Items per page
$offset = ($page - 1) * $limit;

// Get total records for pagination
$totalSql = str_replace("SELECT o.*, u.nama", "SELECT COUNT(*) as total", $sql);
$totalResult = $conn->query($totalSql);
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

// Add limit and offset to the main query
$sql .= " LIMIT $offset, $limit";

$result = $conn->query($sql);

// Get order status counts
$statusCountSql = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
$statusCountResult = $conn->query($statusCountSql);
$statusCounts = [];

while($row = $statusCountResult->fetch_assoc()) {
    $statusCounts[$row['status']] = $row['count'];
}

// Get unique statuses for filter dropdown
$uniqueStatusSql = "SELECT DISTINCT status FROM orders ORDER BY status";
$uniqueStatusResult = $conn->query($uniqueStatusSql);
$uniqueStatuses = [];

while($row = $uniqueStatusResult->fetch_assoc()) {
    $uniqueStatuses[] = $row['status'];
}
?>

<style>
/* Table and card fix */
.table-responsive {
    overflow-x: auto;
    overflow-y: visible;
}

/* Dropdown fix */
.dropdown-menu {
    z-index: 2000 !important;
}

/* Untuk parent container */
body, html {
    height: 100%;
    position: relative;
    overflow-x: hidden;
}

/* Supaya modal dan dropdown bisa tampil */
.card-body {
    overflow: visible !important;
}
.card {
    overflow: visible !important;
}
</style>



<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-clipboard-list me-2"></i>Manajemen Pesanan</h2>
            <p class="text-muted">Kelola semua pesanan pelanggan dari satu tempat.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="dashboard.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
            <a href="report.php" class="btn btn-primary">
                <i class="fas fa-chart-bar me-2"></i>Laporan
            </a>
        </div>
    </div>

    <!-- Order Status Summary -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(255, 193, 7, 0.1);">
                        <i class="fas fa-clock text-warning fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $statusCounts['Menunggu Konfirmasi'] ?? $statusCounts['pending'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Menunggu Konfirmasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 202, 240, 0.1);">
                        <i class="fas fa-spinner text-info fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $statusCounts['Dalam Proses'] ?? $statusCounts['processing'] ?? $statusCounts['diproses'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Dalam Proses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-box text-primary fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $statusCounts['Siap Diambil'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Siap Diambil</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(25, 135, 84, 0.1);">
                        <i class="fas fa-check-circle text-success fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $statusCounts['Selesai'] ?? $statusCounts['completed'] ?? $statusCounts['selesai'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Selesai</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari ID, nama pelanggan, atau jenis sepatu" value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <?php foreach($uniqueStatuses as $status): ?>
                            <option value="<?php echo $status; ?>" <?php echo ($statusFilter == $status) ? 'selected' : ''; ?>>
                                <?php echo $status; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" value="<?php echo $dateFilter; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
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
                                    <td><?php echo $order['nama']; ?></td>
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
                                        <?php elseif($order['status'] == 'Dalam Proses' || $order['status'] == 'processing' || $order['status'] == 'diproses'): ?>
                                            <span class="badge bg-info text-white">
                                                <i class="fas fa-spinner me-1"></i>Dalam Proses
                                            </span>
                                        <?php elseif($order['status'] == 'Siap Diambil'): ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-box me-1"></i>Siap Diambil
                                            </span>
                                        <?php elseif($order['status'] == 'Selesai' || $order['status'] == 'completed' || $order['status'] == 'selesai'): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </span>
                                        <?php elseif($order['status'] == 'Batal' || $order['status'] == 'cancelled' || $order['status'] == 'batal'): ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i>Batal
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                    <div class="d-flex flex-column gap-1">
    <button class="btn btn-sm btn-outline-primary w-100" onclick="openStatusModal(<?php echo $order['id']; ?>)">
        <i class="fas fa-edit me-1"></i>Update Status
    </button>
    <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-info w-100">
        <i class="fas fa-eye me-1"></i>Lihat Detail
    </a>
    <a href="print_receipt.php?order_id=<?php echo $order['id']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
        <i class="fas fa-print me-1"></i>Cetak Struk
    </a>
    <button class="btn btn-sm btn-outline-danger w-100" onclick="openDeleteModal(<?php echo $order['id']; ?>)">
        <i class="fas fa-trash-alt me-1"></i>Hapus
    </button>
</div>

                                        
                                        <!-- Update Status Modal -->
                                        <div class="modal fade" id="updateStatusModal<?php echo $order['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Update Status Pesanan #<?php echo $order['id']; ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="" method="POST">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <div class="mb-3">
                                                                <label for="status<?php echo $order['id']; ?>" class="form-label">Status Pesanan</label>
                                                                <select name="status" id="status<?php echo $order['id']; ?>" class="form-select" required>
                                                                    <option value="">Pilih Status</option>
                                                                    <option value="Menunggu Konfirmasi" <?php echo ($order['status'] == 'Menunggu Konfirmasi' || $order['status'] == 'pending') ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                                                                    <option value="Dalam Proses" <?php echo ($order['status'] == 'Dalam Proses' || $order['status'] == 'processing' || $order['status'] == 'diproses') ? 'selected' : ''; ?>>Dalam Proses</option>
                                                                    <option value="Siap Diambil" <?php echo ($order['status'] == 'Siap Diambil') ? 'selected' : ''; ?>>Siap Diambil</option>
                                                                    <option value="Selesai" <?php echo ($order['status'] == 'Selesai' || $order['status'] == 'completed' || $order['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                                                                    <option value="Batal" <?php echo ($order['status'] == 'Batal' || $order['status'] == 'cancelled' || $order['status'] == 'batal') ? 'selected' : ''; ?>>Batal</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Delete Order Modal -->
                                        <div class="modal fade" id="deleteOrderModal<?php echo $order['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus pesanan #<?php echo $order['id']; ?>?</p>
                                                        <p class="text-danger"><strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="delete_order.php?id=<?php echo $order['id']; ?>" class="btn btn-danger">Hapus Pesanan</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if($totalPages > 1): ?>
                    <div class="card-footer bg-white">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center mb-0">
                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>&date=<?php echo urlencode($dateFilter); ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                
                                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>&date=<?php echo urlencode($dateFilter); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>&date=<?php echo urlencode($dateFilter); ?>" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                    <h4>Tidak Ada Pesanan</h4>
                    <p class="text-muted">Belum ada pesanan yang dibuat oleh pelanggan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>

<!-- Bootstrap 5 JS Bundle dengan Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Pastikan tombol dropdown bisa berfungsi -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dropdown fix: Bootstrap sudah otomatis handle asalkan struktur class benar
    // Modal fungsi
    window.openStatusModal = function(orderId) {
        var modalElement = document.getElementById('updateStatusModal' + orderId);
        if (modalElement) {
            var modal = new bootstrap.Modal(modalElement);
            modal.show();
        } else {
            console.error('Modal status tidak ditemukan untuk ID:', orderId);
        }
    };

    window.openDeleteModal = function(orderId) {
        var modalElement = document.getElementById('deleteOrderModal' + orderId);
        if (modalElement) {
            var modal = new bootstrap.Modal(modalElement);
            modal.show();
        } else {
            console.error('Modal hapus tidak ditemukan untuk ID:', orderId);
        }
    };
});
</script>

<!-- Fix tambahan dropdown Bootstrap -->

