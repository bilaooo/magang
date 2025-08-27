<?php
$servername = "localhost";
$username = "root";
$password = ""; // Password default XAMPP biasanya kosong
$dbname = "shoe_laundry"; // Pastikan nama database sesuai

// Buat koneksi
try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Cek koneksi
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset
    $conn->set_charset("utf8mb4");
    
    // Timezone
    date_default_timezone_set('Asia/Jakarta');
    
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}
?>