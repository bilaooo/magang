<?php
// admin/edit_user.php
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

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama']);
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $telp = $conn->real_escape_string($_POST['telp']);
    
    // Update query
    $updateSql = "UPDATE users SET 
                  nama='$nama', 
                  username='$username', 
                  email='$email', 
                  alamat='$alamat', 
                  telp='$telp'";
    
    // Add password update if provided
    if(!empty($_POST['password'])) {
        $password = md5($_POST['password']); // In production, use password_hash
        $updateSql .= ", password='$password'";
    }
    
    $updateSql .= " WHERE id='$userId' AND role='user'";
    
    if($conn->query($updateSql)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                Data pengguna berhasil diperbarui.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Gagal memperbarui data pengguna: " . $conn->error . "
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
}

// Get user details
$sql = "SELECT * FROM users WHERE id='$userId' AND role='user'";
$result = $conn->query($sql);

if(!$result || $result->num_rows == 0) {
    echo "<script>alert('Pengguna tidak ditemukan.'); window.location.href='manage_users.php';</script>";
    exit;
}

$user = $result->fetch_assoc();
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-user-edit me-2"></i>Edit Pengguna</h2>
            <p class="text-muted">Edit informasi pengguna.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="manage_users.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="view_user.php?id=<?php echo $userId; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-eye me-2"></i>Lihat Detail
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $user['nama']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo $user['username']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo $user['alamat'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="telp" class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="telp" name="telp" value="<?php echo $user['telp'] ?? ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
