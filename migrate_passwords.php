<?php
// Konfigurasi koneksi langsung
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'shoe_laundry');

// Buat koneksi
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, null, '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    echo "Connected successfully\n";

    // Migrasi password
    $sql = "SELECT id, password FROM users";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Skip jika sudah di-hash
            if (password_needs_rehash($row['password'], PASSWORD_DEFAULT) === false) {
                echo "User ID {$row['id']} already has hashed password\n";
                continue;
            }
            
            // Hash password plaintext
            $new_hash = password_hash($row['password'], PASSWORD_DEFAULT);
            
            $update_sql = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("si", $new_hash, $row['id']);
            
            if ($stmt->execute()) {
                echo "Updated password for user ID: {$row['id']}\n";
            } else {
                echo "Error updating user ID {$row['id']}: " . $conn->error . "\n";
            }
        }
    } else {
        echo "No users found in database\n";
    }

    echo "Migration complete!\n";
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

$conn->close();
?>