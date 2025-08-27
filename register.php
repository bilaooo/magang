<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('config.php');

// Kalau form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = $conn->real_escape_string($_POST['nama']);
    $username = $conn->real_escape_string($_POST['username']);
    $email    = $conn->real_escape_string($_POST['email']);
    $password_plain = $_POST['password'];
    $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

    $role = 'user';
    $alamat = '-';
    $telp = '-';

    // CEK username/email
    $cekQuery = "SELECT * FROM users WHERE username = ? OR email = ?";
    $cekStmt = $conn->prepare($cekQuery);
    $cekStmt->bind_param("ss", $username, $email);
    $cekStmt->execute();
    $cekResult = $cekStmt->get_result();

    if ($cekResult->num_rows > 0) {
        $_SESSION['register_error'] = "Username atau Email sudah digunakan, silakan pilih yang lain.";
        $_SESSION['show_register_modal'] = true;
        header("Location: register.php");
        exit();
    }
    $cekStmt->close();

    // Kalau aman, insert user
    $sql = "INSERT INTO users (nama, username, email, password, role, alamat, telp) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssssss", $nama, $username, $email, $password_hash, $role, $alamat, $telp);
        if ($stmt->execute()) {
            $_SESSION['register_success'] = "Registrasi berhasil! Silakan login.";
            $_SESSION['show_register_modal'] = true;
            header("Location: register.php");
            exit();
        } else {
            $_SESSION['register_error'] = "Registrasi gagal: " . $stmt->error;
            $_SESSION['show_register_modal'] = true;
            header("Location: register.php");
            exit();
        }
        $stmt->close();
    } else {
        $_SESSION['register_error'] = "Prepare statement gagal: " . $conn->error;
        $_SESSION['show_register_modal'] = true;
        header("Location: register.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Shoe Laundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

<div class="container-fluid register-container">
    <div class="register-wrapper">

        <!-- Kiri -->
        <div class="register-banner">
            <div class="banner-content">
                <h1>Shoe Laundry</h1>
                <p>Bergabunglah dengan kami dan nikmati layanan cuci sepatu profesional untuk menjaga sepatu kesayangan Anda.</p>
                <div class="features">
                    <div class="feature-item"><i class="fas fa-check"></i> Layanan cuci premium</div>
                    <div class="feature-item"><i class="fas fa-check"></i> Pengerjaan cepat</div>
                    <div class="feature-item"><i class="fas fa-check"></i> Antar jemput sepatu</div>
                </div>
            </div>
        </div>

        <!-- Kanan -->
        <div class="register-form">
            <div class="register-header">
                <div class="logo">
                    <span class="logo-icon"><i class="fas fa-shoe-prints"></i></span>
                    <span>Shoe Laundry</span>
                </div>
                <h2 class="register-title">Buat Akun Baru</h2>
                <p class="register-subtitle">Isi form di bawah ini untuk mendaftar</p>
            </div>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" required>
                </div>

                <div class="form-group position-relative">
                    <label for="password">Password</label>
                    <div class="position-relative">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-3">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>
            </form>

            <div class="register-footer mt-4">
                Sudah punya akun? <a href="index.php">Login</a>
            </div>

            <div class="copyright text-center mt-3">
                &copy; 2025 Shoe Laundry. All rights reserved.
            </div>
        </div>

    </div>
</div>

<!-- Modal Feedback -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <?php if (isset($_SESSION['register_success'])): ?>
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="feedbackModalLabel">Registrasi Berhasil</h5>
      <?php else: ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="feedbackModalLabel">Registrasi Gagal</h5>
      <?php endif; ?>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <?php
          if (isset($_SESSION['register_success'])) {
              echo $_SESSION['register_success'];
              unset($_SESSION['register_success']);
          } elseif (isset($_SESSION['register_error'])) {
              echo $_SESSION['register_error'];
              unset($_SESSION['register_error']);
          }
        ?>
      </div>
    </div>
  </div>
</div>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#togglePassword').click(function() {
        const passwordField = $('#password');
        const passwordFieldType = passwordField.attr('type');
        const toggleIcon = $(this).find('i');

        if (passwordFieldType === 'password') {
            passwordField.attr('type', 'text');
            toggleIcon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            toggleIcon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    $('form').submit(function(e) {
        const nama = $('#nama').val().trim();
        const username = $('#username').val().trim();
        const email = $('#email').val().trim();
        const password = $('#password').val().trim();

        if (nama === '' || username === '' || email === '' || password === '') {
            e.preventDefault();
            alert('Silakan isi semua field yang diperlukan.');
            return false;
        }

        if (password.length < 6) {
            e.preventDefault();
            alert('Password harus minimal 6 karakter.');
            return false;
        }
        return true;
    });

    <?php if (isset($_SESSION['show_register_modal'])): ?>
        var feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
        feedbackModal.show();
        <?php unset($_SESSION['show_register_modal']); ?>
    <?php endif; ?>
});
</script>

</body>
</html>
