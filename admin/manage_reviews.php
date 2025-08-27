<?php
// admin/manage_reviews.php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

include('../config.php');
include('../header.php');

// Handle review deletion
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $reviewId = (int)$_GET['delete']; // Pakai casting integer langsung lebih aman
    $deleteSql = "DELETE FROM reviews WHERE id = $reviewId";
    
    if ($conn->query($deleteSql)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                Review berhasil dihapus.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Gagal menghapus review: " . htmlspecialchars($conn->error) . "
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
}

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$ratingFilter = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;
$dateFilter = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';

// Build the query
$sql = "SELECT r.*, u.nama, u.email FROM reviews r JOIN users u ON r.user_id = u.id WHERE 1=1";

if (!empty($search)) {
    $sql .= " AND (u.nama LIKE '%$search%' OR r.review LIKE '%$search%')";
}
if ($ratingFilter > 0) {
    $sql .= " AND r.rating = $ratingFilter";
}
if (!empty($dateFilter)) {
    $sql .= " AND DATE(r.created_at) = '$dateFilter'";
}

$sql .= " ORDER BY r.created_at DESC";

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total records for pagination
$totalSql = str_replace("SELECT r.*, u.nama, u.email", "SELECT COUNT(*) as total", $sql);
$totalResult = $conn->query($totalSql);
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

// Add limit for main query
$sql .= " LIMIT $offset, $limit";

$result = $conn->query($sql);

// Get rating statistics
$ratingSql = "SELECT rating, COUNT(*) as count FROM reviews GROUP BY rating ORDER BY rating DESC";
$ratingResult = $conn->query($ratingSql);

$ratingStats = [];
$totalRatings = 0;
$ratingSum = 0;

while ($row = $ratingResult->fetch_assoc()) {
    $ratingStats[$row['rating']] = $row['count'];
    $totalRatings += $row['count'];
    $ratingSum += ($row['rating'] * $row['count']);
}

$averageRating = $totalRatings > 0 ? round($ratingSum / $totalRatings, 1) : 0;
?>

<!-- HTML Mulai -->
<div class="container-fluid py-4">

    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-star me-2"></i>Manajemen Review</h2>
            <p class="text-muted">Kelola semua review pelanggan di sini.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Statistik Rating -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-star text-warning fa-2x mb-2"></i>
                    <h3><?php echo $averageRating; ?></h3>
                    <p class="text-muted mb-0">Rating Rata-rata</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-comment-alt text-primary fa-2x mb-2"></i>
                    <h3><?php echo $totalRatings; ?></h3>
                    <p class="text-muted mb-0">Total Review</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>Distribusi Rating</h5>
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <?php
                        $count = $ratingStats[$i] ?? 0;
                        $percentage = $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0;
                        ?>
                        <div class="d-flex align-items-center mb-2">
                            <div class="me-2"><i class="fas fa-star text-warning"></i> <?php echo $i; ?></div>
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: <?php echo $percentage; ?>%;"></div>
                            </div>
                            <div class="ms-2"><?php echo $count; ?></div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari pelanggan atau review..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="rating" class="form-select">
                        <option value="0">Semua Rating</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($ratingFilter == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Bintang</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($dateFilter); ?>">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Review -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table mb-0 table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($review = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $review['id']; ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($review['nama']); ?><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($review['email']); ?></small>
                                    </td>
                                    <td>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <?php if ($i <= $review['rating']): ?>
                                                <i class="fas fa-star text-warning"></i>
                                            <?php else: ?>
                                                <i class="far fa-star text-warning"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </td>
                                    <td><?php echo (strlen($review['review']) > 100) ? substr(htmlspecialchars($review['review']), 0, 100) . '...' : htmlspecialchars($review['review']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($review['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $review['id']; ?>)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="card-footer bg-white">
                        <nav class="d-flex justify-content-center">
                            <ul class="pagination mb-0">
                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&rating=<?php echo $ratingFilter; ?>&date=<?php echo urlencode($dateFilter); ?>">&laquo;</a>
                                </li>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&rating=<?php echo $ratingFilter; ?>&date=<?php echo urlencode($dateFilter); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&rating=<?php echo $ratingFilter; ?>&date=<?php echo urlencode($dateFilter); ?>">&raquo;</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-comment-slash fa-4x text-muted mb-3"></i>
                    <h4>Tidak Ada Review</h4>
                    <p class="text-muted">Belum ada review yang diberikan pelanggan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus review ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="deleteReviewLink" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script>
// Modal Konfirmasi
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    window.confirmDelete = function(reviewId) {
        document.getElementById('deleteReviewLink').href = 'manage_reviews.php?delete=' + reviewId;
        deleteModal.show();
    }
});
</script>

<?php include('../footer.php'); ?>
