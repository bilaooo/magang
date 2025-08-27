<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shoe Laundry</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?php echo '/shoe_laundry/assets/css/style.css'; ?>">
  <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
  <?php
  // Gunakan absolute URL berdasarkan root project, misal /shoe_laundry/
  $baseUrl = '/shoe_laundry/';

  // Tampilan Navbar berdasarkan role pengguna
  if (isset($_SESSION['user'])) {
      if ($_SESSION['user']['role'] == 'admin') {
          // Navbar untuk admin
          ?>
          <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
              <a class="navbar-brand" href="<?php echo $baseUrl; ?>admin/dashboard.php">
                <i class="fas fa-shoe-prints me-2"></i>Shoe Laundry Admin
              </a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto">
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/manage_users.php"><i class="fas fa-users me-1"></i> Pengguna</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/manage_orders.php"><i class="fas fa-clipboard-list me-1"></i> Pesanan</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/manage_payments.php"><i class="fas fa-credit-card me-1"></i> Pembayaran</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/manage_services.php"><i class="fas fa-concierge-bell me-1"></i> Layanan</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/manage_reviews.php"><i class="fas fa-star me-1"></i> Review</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/report.php"><i class="fas fa-chart-bar me-1"></i> Laporan</a></li>
                  <!-- <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>admin/analysis.php"><i class="fas fa-chart-line me-1"></i> Analisis</a></li> -->
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
                </ul>
              </div>
            </div>
          </nav>
          <?php
      } else {
          // Navbar untuk user
          ?>
          <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
              <a class="navbar-brand" href="<?php echo $baseUrl; ?>user/dashboard.php">
                <i class="fas fa-shoe-prints me-2"></i>Shoe Laundry
              </a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="userNavbar">
                <ul class="navbar-nav ms-auto">
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>user/order.php"><i class="fas fa-plus-circle me-1"></i> Buat Pesanan</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>user/orders.php"><i class="fas fa-history me-1"></i> Riwayat Pesanan</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>user/profile.php"><i class="fas fa-user me-1"></i> Profil</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>user/review.php"><i class="fas fa-star me-1"></i> Review</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
                </ul>
              </div>
            </div>
          </nav>
          <?php
      }
  } else {
      // Navbar untuk pengunjung (belum login)
      ?>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
          <a class="navbar-brand" href="<?php echo $baseUrl; ?>">
            <i class="fas fa-shoe-prints me-2"></i>Shoe Laundry
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>"><i class="fas fa-home me-1"></i> Home</a></li>
              <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>register.php"><i class="fas fa-user-plus me-1"></i> Register</a></li>
              <li class="nav-item"><a class="nav-link" href="<?php echo $baseUrl; ?>index.php"><i class="fas fa-sign-in-alt me-1"></i> Login</a></li>
            </ul>
          </div>
        </div>
      </nav>
      <?php
  }
  ?>
  <div class="content">
    <!-- Content will be inserted here -->
