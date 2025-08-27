<?php
include('config.php');

$nama = 'Super Admin';
$username = 'superadmin';
$email = 'superadmin@example.com';
$password_plain = 'superadmin';
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);
$role = 'admin';
$alamat = 'Jl. Fix Login';
$telp = '08123456789';

// Buat query insert langsung pakai hash yang fresh
$sql = "INSERT INTO users (nama, username, email, password, role, alamat, telp)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("sssssss", $nama, $username, $email, $password_hash, $role, $alamat, $telp);
    if ($stmt->execute()) {
        echo "✅ Admin berhasil dibuat.";
    } else {
        echo "❌ Gagal insert: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "❌ Prepare gagal: " . $conn->error;
}

$conn->close();
