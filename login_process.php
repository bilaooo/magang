<?php
session_start();
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = trim($_POST['password']);

    $sql = "SELECT id, nama, username, email, password, role, alamat, telp FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row;
            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Password salah. Silakan coba lagi.";
            $_SESSION['show_error_modal'] = true;
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Username tidak ditemukan.";
        $_SESSION['show_error_modal'] = true;
        header("Location: index.php");
        exit();
    }
}
?>
