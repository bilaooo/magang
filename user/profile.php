<?php
// user/profile.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

$userId = $_SESSION['user']['id'];

// Update profil
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])){
    $nama    = $conn->real_escape_string($_POST['nama']);
    $alamat  = $conn->real_escape_string($_POST['alamat']);
    $telp    = $conn->real_escape_string($_POST['telp']);
    
    $sql = "UPDATE users SET nama='$nama', alamat='$alamat', telp='$telp' WHERE id='$userId'";
    if($conn->query($sql)){
        // Update session data
        $_SESSION['user']['nama'] = $nama;
        echo "<script>alert('Profil berhasil diperbarui'); window.location.href='profile.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal update: " . $conn->error . "</div>";
    }
}

// Update password
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])){
    $current_password = md5($_POST['current_password']); // In production, use password_hash and password_verify
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Check if current password is correct
    $sql = "SELECT password FROM users WHERE id='$userId'";
    $result = $conn->query($sql);
    $user_data = $result->fetch_assoc();
    
    if($user_data['password'] != $current_password){
        echo "<div class='alert alert-danger'>Password saat ini tidak sesuai</div>";
    } elseif($new_password != $confirm_password){
        echo "<div class='alert alert-danger'>Password baru dan konfirmasi password tidak cocok</div>";
    } elseif(strlen($new_password) < 6){
        echo "<div class='alert alert-danger'>Password baru minimal 6 karakter</div>";
    } else {
        $hashed_password = md5($new_password); // In production, use password_hash
        $sql = "UPDATE users SET password='$hashed_password' WHERE id='$userId'";
        if($conn->query($sql)){
            echo "<div class='alert alert-success'>Password berhasil diperbarui</div>";
        } else {
            echo "<div class='alert alert-danger'>Gagal update password: " . $conn->error . "</div>";
        }
    }
}

// Hapus akun
if(isset($_POST['delete_account'])){
    $password = md5($_POST['confirm_delete_password']); // In production, use password_verify
    
    // Check if password is correct
    $sql = "SELECT password FROM users WHERE id='$userId'";
    $result = $conn->query($sql);
    $user_data = $result->fetch_assoc();
    
    if($user_data['password'] != $password){
        echo "<div class='alert alert-danger'>Password tidak sesuai. Akun tidak dapat dihapus.</div>";
    } else {
        $sql = "DELETE FROM users WHERE id='$userId'";
        if($conn->query($sql)){
            session_destroy();
            echo "<script>alert('Akun berhasil dihapus'); window.location.href='../index.php';</script>";
            exit;
        } else {
            echo "<div class='alert alert-danger'>Gagal menghapus akun: " . $conn->error . "</div>";
        }
    }
}

// Ambil data pengguna
$sql = "SELECT * FROM users WHERE id='$userId'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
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
            <h2 class="mb-3"><i class="fas fa-user-circle me-2"></i>Profil Saya</h2>
            <p class="text-muted">Kelola informasi profil dan pengaturan akun Anda.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" value="<?php echo $user['username']; ?>" readonly>
                                <small class="text-muted">Username tidak dapat diubah</small>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" value="<?php echo $user['email']; ?>" readonly>
                                <small class="text-muted">Email tidak dapat diubah</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $user['nama']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="3" required><?php echo $user['alamat'] ?? ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="telp" class="form-label">Nomor Telepon</label>
                            <input type="text" name="telp" id="telp" class="form-control" value="<?php echo $user['telp'] ?? ''; ?>" required>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-key me-2"></i>Ubah Password</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <div class="position-relative">
                                <input type="password" name="current_password" id="current_password" class="form-control" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="new_password" id="new_password" class="form-control" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('new_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-primary">
                            <i class="fas fa-key me-2"></i>Ubah Password
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Account Summary and Delete Account -->
        <div class="col-lg-4">
            <!-- Account Summary -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Ringkasan Akun</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-placeholder mb-3">
                            <i class="fas fa-user fa-3x text-primary"></i>
                        </div>
                        <h5><?php echo $user['nama']; ?></h5>
                        <p class="text-muted mb-0"><?php echo $user['email']; ?></p>
                    </div>
                    
                    <div class="account-info">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Status Akun</span>
                            <span class="badge bg-success">Aktif</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Tanggal Bergabung</span>
                            <span><?php echo date('d M Y', strtotime($user['created_at'] ?? date('Y-m-d'))); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Role</span>
                            <span>Pelanggan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Account -->
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h5 class="text-danger mb-3"><i class="fas fa-exclamation-triangle me-2"></i>Hapus Akun</h5>
                    <p class="text-muted small">Menghapus akun akan menghilangkan semua data Anda secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        <i class="fas fa-trash-alt me-2"></i>Hapus Akun Saya
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteAccountModalLabel"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus Akun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>Peringatan: Tindakan ini tidak dapat dibatalkan!
                </div>
                <p>Semua data Anda termasuk riwayat pesanan akan dihapus secara permanen. Apakah Anda yakin ingin melanjutkan?</p>
                <form action="" method="POST" id="deleteAccountForm">
                    <div class="mb-3">
                        <label for="confirm_delete_password" class="form-label">Masukkan password Anda untuk konfirmasi</label>
                        <input type="password" name="confirm_delete_password" id="confirm_delete_password" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="deleteAccountForm" name="delete_account" class="btn btn-danger">Hapus Akun Saya</button>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId) {
        const passwordInput = document.getElementById(inputId);
        const icon = event.currentTarget.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

<style>
    .avatar-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background-color: rgba(13, 110, 253, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    
    .password-toggle {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
    }
</style>

<?php include '../footer.php'; ?>
