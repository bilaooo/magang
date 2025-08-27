<?php
// admin/delete_service.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');

if(isset($_GET['id']) && !empty($_GET['id'])) {
    $serviceId = $conn->real_escape_string($_GET['id']);
    
    // Check if service is used in any orders
    $checkSql = "SELECT COUNT(*) as count FROM orders WHERE layanan IN (SELECT nama FROM services WHERE id='$serviceId')";
    $checkResult = $conn->query($checkSql);
    $usageCount = $checkResult->fetch_assoc()['count'];
    
    if($usageCount > 0) {
        header("Location: manage_services.php?error=1&message=" . urlencode("Layanan ini tidak dapat dihapus karena sedang digunakan dalam $usageCount pesanan."));
        exit;
    }
    
    // Delete the service
    $sql = "DELETE FROM services WHERE id='$serviceId'";
    
    if($conn->query($sql)){
        header("Location: manage_services.php?success=delete");
    } else {
        header("Location: manage_services.php?error=1&message=" . urlencode($conn->error));
    }
} else {
    header("Location: manage_services.php");
}
exit;
?>
