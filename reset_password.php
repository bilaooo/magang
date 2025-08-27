<?php
// reset_password.php
include('config.php');
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $conn->real_escape_string($_POST['email']);
    // TODO: Tambahkan mekanisme verifikasi email dan pengiriman link reset password
    // Untuk contoh sederhana, kita langsung update password default.
    $newPassword = md5('default123'); // Di produksi, gunakan proses reset yang aman.
    
    $sql = "UPDATE users SET password='$newPassword' WHERE email='$email'";
    if($conn->query($sql)){
        echo "<script>alert('Password telah direset. Silahkan cek email Anda untuk informasi lebih lanjut.'); window.location.href='index.php';</script>";
    } else {
        echo "Reset password gagal: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Password - Shoe Laundry</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body { background: #f8f9fa; }
    .card { margin: 50px auto; max-width: 500px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <div class="card-header">Reset Password</div>
      <div class="card-body">
        <form action="" method="POST">
          <div class="form-group">
            <label for="email">Masukkan Email Terdaftar</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Email Anda" required>
          </div>
          <button type="submit" class="btn btn-warning btn-block">Reset Password</button>
        </form>
      </div>
      <div class="card-footer text-center">
        Ingat password? <a href="index.php">Login</a>
      </div>
    </div>
  </div>
</body>
</html>
