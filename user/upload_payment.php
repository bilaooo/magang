<?php
// user/upload_payment.php
session_start();
include('../config.php');
include('../header.php');

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    echo "<script>alert('Order ID tidak ditemukan!'); window.location.href='orders.php';</script>";
    exit;
}

$orderId = intval($_GET['order_id']);
$userId  = $_SESSION['user']['id'];

$orderCheck = $conn->query("SELECT * FROM orders WHERE id='$orderId' AND user_id='$userId'");
if ($orderCheck->num_rows == 0) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location.href='orders.php';</script>";
    exit;
}

// Proses upload bukti pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $metodeBayar = $conn->real_escape_string($_POST['metode_bayar']);

    if ($metodeBayar == 'transfer') {
        if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
            $targetDir = '../uploads/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true); // buat folder kalau belum ada
            }

            $fileName = time() . '_' . basename($_FILES['bukti']['name']);
            $targetFile = $targetDir . $fileName;
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($fileType, $allowedTypes)) {
                echo "<script>alert('Format file harus JPG, JPEG, PNG, atau GIF!');</script>";
            } else {
                if (move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFile)) {
                    $insertSql = "INSERT INTO payments (order_id, metode_bayar, bukti, status, created_at) 
                                  VALUES ('$orderId', '$metodeBayar', '$fileName', 'pending', NOW())";
                    if ($conn->query($insertSql)) {
                        echo "<script>alert('Bukti pembayaran berhasil diupload! Menunggu konfirmasi admin.'); window.location.href='orders.php';</script>";
                        exit;
                    } else {
                        echo "<script>alert('Gagal menyimpan data pembayaran: " . addslashes($conn->error) . "');</script>";
                    }
                } else {
                    echo "<script>alert('Gagal mengupload file. Error Code: " . $_FILES['bukti']['error'] . "');</script>";
                }
            }
        } else {
            echo "<script>alert('Silakan pilih file bukti pembayaran!');</script>";
        }
    } elseif ($metodeBayar == 'tunai') {
        $insertSql = "INSERT INTO payments (order_id, metode_bayar, status, created_at) 
                      VALUES ('$orderId', '$metodeBayar', 'pending', NOW())";
        if ($conn->query($insertSql)) {
            echo "<script>alert('Pembayaran tunai berhasil dicatat! Silakan tunggu proses selanjutnya.'); window.location.href='orders.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal menyimpan data pembayaran: " . addslashes($conn->error) . "');</script>";
        }
    } else {
        echo "<script>alert('Metode pembayaran tidak valid!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Bukti Pembayaran - Shoe Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container order-container">
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran</h4>
        </div>
        <div class="card-body p-4">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="metode_bayar" class="form-label">Metode Pembayaran</label>
                    <select class="form-select" name="metode_bayar" id="metode_bayar" required onchange="toggleBukti()">
                        <option value="">Pilih Metode</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="tunai">Bayar Tunai</option>
                    </select>
                </div>

                <div class="mb-3" id="bukti-section" style="display: none;">
                    <label for="bukti" class="form-label">Upload Bukti Pembayaran</label>
                    <input class="form-control" type="file" name="bukti" id="bukti">
                    <div class="form-text">Format yang diperbolehkan: JPG, JPEG, PNG, GIF.</div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="orders.php" class="btn btn-outline-secondary me-2"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-2"></i>Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleBukti() {
    const metode = document.getElementById('metode_bayar').value;
    const buktiSection = document.getElementById('bukti-section');
    const buktiInput = document.getElementById('bukti');

    if (metode === 'transfer') {
        buktiSection.style.display = 'block';
    } else {
        buktiSection.style.display = 'none';
        buktiInput.value = ''; // reset file input kalau pilih tunai
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include('../footer.php'); ?>
