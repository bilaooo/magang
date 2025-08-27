<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

// Handle user deletion
if(isset($_GET['delete']) && !empty($_GET['delete'])) {
    $userId = $conn->real_escape_string($_GET['delete']);
    $deleteSql = "DELETE FROM users WHERE id='$userId' AND role='user'";
    
    if($conn->query($deleteSql)){
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                Pengguna berhasil dihapus.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Gagal menghapus pengguna: " . $conn->error . "
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
}

// Simple query to get all users
$sql = "SELECT * FROM users WHERE role='user' ORDER BY created_at DESC";
$result = $conn->query($sql);

// Count total users
$totalUsersSql = "SELECT COUNT(*) as total FROM users WHERE role='user'";
$totalUsersResult = $conn->query($totalUsersSql);
$totalUsers = $totalUsersResult->fetch_assoc()['total'];
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-users me-2"></i>Manajemen Pengguna</h2>
            <p class="text-muted">Kelola semua pengguna aplikasi dari satu tempat.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-users text-primary fa-2x"></i>
                    </div>
                    <h3 class="mb-1"><?php echo $totalUsers; ?></h3>
                    <p class="text-muted mb-0">Total Pengguna</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if($result && $result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Tanggal Registrasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($user = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo $user['nama']; ?></td>
                                    <td><?php echo $user['username']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="view_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary w-100">
                                                <i class="fas fa-eye me-1"></i>Lihat Detail
                                            </a>
                                            
                                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-secondary w-100">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            
                                            <a href="user_orders.php?user_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-info w-100">
                                                <i class="fas fa-clipboard-list me-1"></i>Lihat Pesanan
                                            </a>
                                            
                                            <button class="btn btn-sm btn-outline-danger w-100" onclick="confirmDelete(<?php echo $user['id']; ?>)">
                                                <i class="fas fa-trash-alt me-1"></i>Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h4>Tidak Ada Pengguna</h4>
                    <p class="text-muted">Belum ada pengguna yang terdaftar.</p>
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
                <p>Apakah Anda yakin ingin menghapus pengguna ini?</p>
                <p class="text-danger"><strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="deleteUserLink" class="btn btn-danger">Hapus Pengguna</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize Bootstrap modals
    document.addEventListener('DOMContentLoaded', function() {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Function to handle delete confirmation
        window.confirmDelete = function(userId) {
            // Set the delete link
            document.getElementById('deleteUserLink').href = 'manage_users.php?delete=' + userId;
            
            // Show the modal
            deleteModal.show();
        }
    });
</script>

<?php include '../footer.php'; ?>