<?php

// admin/analysis.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include '../header.php';


$sql = "SELECT * FROM users WHERE role='user' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Analisis Pelanggan - Shoe Laundry</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style> body { background: #f8f9fa; } </style>
</head>
<body>
  <div class="container mt-4">
    <h2>Daftar Pelanggan Aktif</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>  
          <th>Email</th>
          <th>Tanggal Registrasi</th>
        </tr>
      </thead>
      <tbody>
        <?php while($user = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $user['id']; ?></td>
          <td><?php echo $user['nama']; ?></td>
          <td><?php echo $user['email']; ?></td>
          <td><?php echo $user['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
