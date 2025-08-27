<?php
// admin/manage_services.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

// Handle service status toggle
if(isset($_GET['toggle_status']) && !empty($_GET['toggle_status'])) {
    $serviceId = $conn->real_escape_string($_GET['toggle_status']);
    $statusSql = "SELECT status FROM services WHERE id='$serviceId'";
    $statusResult = $conn->query($statusSql);
    
    if($statusResult->num_rows > 0) {
        $currentStatus = $statusResult->fetch_assoc()['status'];
        $newStatus = ($currentStatus == 'Aktif') ? 'Nonaktif' : 'Aktif';
        
        $updateSql = "UPDATE services SET status='$newStatus' WHERE id='$serviceId'";
        if($conn->query($updateSql)){
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Status layanan berhasil diubah menjadi '$newStatus'.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
        } else {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    Gagal mengubah status layanan: " . $conn->error . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
        }
    }
}

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$statusFilter = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';

// Build the query with filters
$sql = "SELECT * FROM services WHERE 1=1";

if(!empty($search)) {
    $sql .= " AND (nama LIKE '%$search%' OR deskripsi LIKE '%$search%')";
}

if(!empty($statusFilter)) {
    $sql .= " AND status = '$statusFilter'";
}

$sql .= " ORDER BY created_at DESC";

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Items per page
$offset = ($page - 1) * $limit;

// Get total records for pagination
$totalSql = str_replace("SELECT *", "SELECT COUNT(*) as total", $sql);
$totalResult = $conn->query($totalSql);
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

// Add limit and offset to the main query
$sql .= " LIMIT $offset, $limit";

$result = $conn->query($sql);

// Get service statistics
$statsSql = "SELECT 
                COUNT(*) as total_services,
                SUM(CASE WHEN status = 'Aktif' THEN 1 ELSE 0 END) as active_services,
                SUM(CASE WHEN status = 'Nonaktif' THEN 1 ELSE 0 END) as inactive_services,
                AVG(harga) as avg_price,
                MIN(harga) as min_price,
                MAX(harga) as max_price
             FROM services";
$statsResult = $conn->query($statsSql);
$stats = $statsResult ? $statsResult->fetch_assoc() : [
    'total_services' => 0,
    'active_services' => 0,
    'inactive_services' => 0,
    'avg_price' => 0,
    'min_price' => 0,
    'max_price' => 0
];

// If the services table doesn't exist, create it
if(!$statsResult) {
    $createTableSql = "CREATE TABLE IF NOT EXISTS services (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(255) NOT NULL,
        deskripsi TEXT,
        harga INT(11) NOT NULL,
        status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->query($createTableSql);
    
    // Initialize stats with default values
    $stats = [
        'total_services' => 0,
        'active_services' => 0,
        'inactive_services' => 0,
        'avg_price' => 0,
        'min_price' => 0,
        'max_price' => 0
    ];
}

// Check for success message from add/edit/delete operations
if(isset($_GET['success'])) {
    $message = '';
    switch($_GET['success']) {
        case 'add':
            $message = 'Layanan baru berhasil ditambahkan.';
            break;
        case 'edit':
            $message = 'Layanan berhasil diperbarui.';
            break;
        case 'delete':
            $message = 'Layanan berhasil dihapus.';
            break;
    }
    
    if(!empty($message)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
}

// Check for error message
if(isset($_GET['error'])) {
    $message = urldecode($_GET['message'] ?? 'Terjadi kesalahan dalam operasi.');
    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            $message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-concierge-bell me-2"></i>Manajemen Layanan</h2>
            <p class="text-muted">Kelola semua layanan cuci sepatu yang tersedia.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="dashboard.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
            <a href="add_service.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Layanan
            </a>
        </div>
    </div>

    <!-- Service Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-concierge-bell text-primary fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $stats['total_services']; ?></h3>
                    <p class="text-muted mb-0">Total Layanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(25, 135, 84, 0.1);">
                        <i class="fas fa-check-circle text-success fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $stats['active_services']; ?></h3>
                    <p class="text-muted mb-0">Layanan Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(220, 53, 69, 0.1);">
                        <i class="fas fa-times-circle text-danger fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $stats['inactive_services']; ?></h3>
                    <p class="text-muted mb-0">Layanan Nonaktif</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(255, 193, 7, 0.1);">
                        <i class="fas fa-money-bill-wave text-warning fa-2x"></i>
                    </div>
                    <h3 class="mb-1">Rp<?php echo number_format($stats['avg_price'], 0, ',', '.'); ?></h3>
                    <p class="text-muted mb-0">Harga Rata-rata</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama atau deskripsi layanan" value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Aktif" <?php echo ($statusFilter == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Nonaktif" <?php echo ($statusFilter == 'Nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Services Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if($result && $result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama Layanan</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($service = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $service['id']; ?></td>
                                    <td><?php echo $service['nama']; ?></td>
                                    <td>
                                        <?php 
                                        $description = $service['deskripsi'] ?? '';
                                        echo (strlen($description) > 50) ? substr($description, 0, 50) . '...' : $description;
                                        ?>
                                    </td>
                                    <td>Rp<?php echo number_format($service['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php if($service['status'] == 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($service['created_at'])); ?></td>
                                    <td>
                                    <div class="d-flex flex-column gap-1">
    <a href="edit_service.php?id=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-primary w-100">
        <i class="fas fa-edit me-1"></i>Edit
    </a>
    
    <?php if($service['status'] == 'Aktif'): ?>
        <a href="?toggle_status=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-warning w-100">
            <i class="fas fa-times-circle me-1"></i>Nonaktifkan
        </a>
    <?php else: ?>
        <a href="?toggle_status=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-success w-100">
            <i class="fas fa-check-circle me-1"></i>Aktifkan
        </a>
    <?php endif; ?>
    
    <button class="btn btn-sm btn-outline-danger w-100" onclick="confirmDelete(<?php echo $service['id']; ?>)">
        <i class="fas fa-trash-alt me-1"></i>Hapus
    </button>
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
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                
                                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-concierge-bell fa-4x text-muted mb-3"></i>
                    <h4>Tidak Ada Layanan</h4>
                    <p class="text-muted">Belum ada layanan yang tersedia. Silakan tambahkan layanan baru.</p>
                    <a href="add_service.php" class="btn btn-primary mt-2">
                        <i class="fas fa-plus me-2"></i>Tambah Layanan
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus layanan ini?</p>
                <p class="text-danger"><strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan dan mungkin mempengaruhi pesanan yang menggunakan layanan ini.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="deleteServiceLink" class="btn btn-danger">Hapus Layanan</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize Bootstrap modals
    document.addEventListener('DOMContentLoaded', function() {
        // Create a reusable delete confirmation modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to handle delete confirmation
        window.confirmDelete = function(serviceId) {
            // Set the delete link
            document.getElementById('deleteServiceLink').href = 'delete_service.php?id=' + serviceId;
            
            // Show the modal
            deleteModal.show();
        }
    });
</script>

<?php include '../footer.php'; ?>
