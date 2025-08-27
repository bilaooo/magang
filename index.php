<?php
session_start();
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shoe Laundry - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-page">

<div class="container-fluid register-container">
    <div class="register-wrapper">

        <!-- Kiri (banner) -->
        <div class="register-banner">
            <div class="banner-content">
                <h1>Shoe Laundry</h1>
                <p>Layanan cuci sepatu profesional untuk menjaga sepatu kesayangan Anda tetap bersih dan awet.</p>
                <div class="features">
                    <div class="feature-item"><i class="fas fa-check"></i> Layanan cuci premium</div>
                    <div class="feature-item"><i class="fas fa-check"></i> Pengerjaan cepat</div>
                    <div class="feature-item"><i class="fas fa-check"></i> Antar jemput sepatu</div>
                </div>
            </div>
        </div>

        <!-- Kanan (form login) -->
        <div class="register-form">
            <div class="register-header">
                <div class="logo">
                    <span class="logo-icon"><i class="fas fa-shoe-prints"></i></span>
                    <span>Shoe Laundry</span>
                </div>
                <h2 class="register-title">Selamat Datang Kembali</h2>
                <p class="register-subtitle">Silakan login ke akun Anda</p>
            </div>

            <form action="login_process.php" method="POST">
                <div class="form-group">
                    <label for="username">Email/Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Email atau Username" required>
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

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <a href="reset_password.php" class="text-decoration-none">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </form>

            <div class="register-footer mt-4">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>

            <div class="copyright text-center mt-3">
                &copy; 2025 Shoe Laundry. All rights reserved.
            </div>
        </div>

    </div>
</div>

<!-- Modal Error -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="errorModalLabel">Login Gagal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php
                if (isset($_SESSION['login_error'])) {
                    echo $_SESSION['login_error'];
                    unset($_SESSION['login_error']);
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

    <?php if (isset($_SESSION['show_error_modal'])): ?>
        var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
        errorModal.show();
        <?php unset($_SESSION['show_error_modal']); ?>
    <?php endif; ?>
});
</script>

</body>
</html>
