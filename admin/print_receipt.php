<?php
// admin/print_receipt.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

if(!isset($_GET['order_id'])) {
    echo "Order ID tidak diberikan.";
    exit;
}
$order_id = $conn->real_escape_string($_GET['order_id']);

// Admin can view any order, so no user_id filter
$sql = "SELECT o.*, u.nama, u.email FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id='$order_id'";
$result = $conn->query($sql);
if($result->num_rows <= 0){
    echo "Pesanan tidak ditemukan.";
    exit;
}
$order = $result->fetch_assoc();

// Format tanggal ke format Indonesia
$tanggal_pesan = date('d F Y, H:i', strtotime($order['created_at']));
// Ganti nama bulan ke Bahasa Indonesia
$bulan_en = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
$bulan_id = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$tanggal_pesan = str_replace($bulan_en, $bulan_id, $tanggal_pesan);

// Format status pesanan
$status_class = '';
switch(strtolower($order['status'])) {
    case 'pending':
        $status_text = 'Menunggu';
        $status_class = 'text-warning';
        break;
    case 'processing':
        $status_text = 'Diproses';
        $status_class = 'text-primary';
        break;
    case 'completed':
        $status_text = 'Selesai';
        $status_class = 'text-success';
        break;
    case 'cancelled':
        $status_text = 'Dibatalkan';
        $status_class = 'text-danger';
        break;
    default:
        $status_text = ucfirst($order['status']);
        $status_class = 'text-secondary';
}

// Format metode pembayaran
$payment_method = $order['metode_bayar'];
if(strtolower($payment_method) == 'tunai') {
    $payment_icon = 'fas fa-money-bill-wave';
} else {
    $payment_icon = 'fas fa-credit-card';
    $payment_method = 'Transfer Bank';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk Transaksi - Shoe Laundry (Admin)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    @media print {
      .no-print { 
        display: none !important; 
      }
      .receipt {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
      }
      body {
        padding: 0 !important;
        margin: 0 !important;
      }
    }
    
    body { 
      background-color: #f8f9fa; 
      padding: 20px; 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .receipt-container {
      max-width: 800px;
      margin: 40px auto;
    }
    
    .receipt {
      background-color: white;
      border-radius: 10px;
      padding: 40px;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .receipt-header {
      text-align: center;
      margin-bottom: 30px;
    }
    
    .receipt-header h1 {
      font-size: 28px;
      font-weight: 700;
      color: #333;
      margin-bottom: 5px;
    }
    
    .receipt-header p {
      color: #6c757d;
      margin-bottom: 0;
    }
    
    .divider {
      height: 1px;
      background-image: linear-gradient(to right, transparent, rgba(0, 0, 0, 0.2), transparent);
      margin: 25px 0;
    }
    
    .receipt-body {
      margin-bottom: 30px;
    }
    
    .info-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
      padding-bottom: 15px;
      border-bottom: 1px dashed #e9ecef;
    }
    
    .info-row:last-child {
      border-bottom: none;
    }
    
    .info-label {
      font-weight: 600;
      color: #495057;
    }
    
    .info-value {
      text-align: right;
      color: #212529;
    }
    
    .total-row {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      font-weight: 700;
      margin-top: 20px;
    }
    
    .status-badge {
      padding: 5px 10px;
      border-radius: 15px;
      display: inline-block;
      font-size: 12px;
      font-weight: 600;
    }
    
    .receipt-footer {
      text-align: center;
      margin-top: 30px;
      color: #6c757d;
      font-size: 14px;
    }
    
    .logo-container {
      text-align: center;
      margin-bottom: 20px;
    }
    
    .logo {
      font-size: 40px;
      color: #007bff;
    }
    
    .btn-action {
      padding: 10px 25px;
      font-weight: 600;
      margin-top: 20px;
    }
    
    .receipt-id {
      font-family: monospace;
      background-color: #f8f9fa;
      padding: 5px 10px;
      border-radius: 4px;
    }
    
    .payment-method {
      display: flex;
      align-items: center;
      justify-content: flex-end;
    }
    
    .payment-icon {
      margin-right: 8px;
    }
    
    /* Admin badge */
    .admin-badge {
      position: absolute;
      top: 20px;
      right: 20px;
      background-color: #dc3545;
      color: white;
      padding: 5px 15px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 12px;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    
    @media print {
      .admin-badge {
        display: none !important;
      }
    }
    
    .admin-actions {
      background-color: #f8f9fa;
      border-radius: 8px;
      padding: 20px;
      margin-top: 20px;
    }
    
    .admin-actions .btn {
      margin-right: 10px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <!-- Navigation bar for mobile (hidden when printing) -->
  <div class="container mb-4 no-print">
    <a href="manage_orders.php" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Pesanan
    </a>
  </div>
  
  <div class="receipt-container">
    <div class="receipt position-relative">
      <!-- Admin Badge (only visible on screen) -->
      <div class="admin-badge no-print">
        <i class="fas fa-lock me-1"></i> Admin View
      </div>
      
      <!-- Receipt Header -->
      <div class="receipt-header">
        <div class="logo-container">
          <i class="fas fa-shoe-prints logo"></i>
        </div>
        <h1>SHOE LAUNDRY</h1>
        <p>Jl. Kebersihan No. 123, Kota Sepatu</p>
        <p>Telp: 021-123456789 | Email: info@shoelaundry.com</p>
      </div>
      
      <div class="divider"></div>
      
      <!-- Receipt Info -->
      <div class="receipt-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <h5 class="mb-3">Detail Pesanan</h5>
            <p class="mb-1"><strong>Invoice:</strong> <span class="receipt-id">#<?php echo sprintf('%06d', $order['id']); ?></span></p>
            <p class="mb-1"><strong>Tanggal:</strong> <?php echo $tanggal_pesan; ?></p>
            <p class="mb-1"><strong>Status:</strong> <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></p>
          </div>
          <div class="col-md-6 text-md-end">
            <h5 class="mb-3">Informasi Pelanggan</h5>
            <p class="mb-1"><strong>Nama:</strong> <?php echo $order['nama']; ?></p>
            <p class="mb-1"><strong>Email:</strong> <?php echo $order['email']; ?></p>
            <p class="mb-1"><strong>ID Pelanggan:</strong> #<?php echo $order['user_id']; ?></p>
          </div>
        </div>
        
        <div class="divider"></div>
        
        <h5 class="mb-4">Detail Layanan</h5>
        
        <div class="info-row">
          <div class="info-label">Jenis Sepatu</div>
          <div class="info-value"><?php echo $order['jenis_sepatu']; ?></div>
        </div>
        
        <div class="info-row">
          <div class="info-label">Layanan</div>
          <div class="info-value"><?php echo $order['layanan']; ?></div>
        </div>
        
        <div class="info-row">
          <div class="info-label">Metode Pembayaran</div>
          <div class="info-value payment-method">
            <i class="<?php echo $payment_icon; ?> payment-icon"></i>
            <?php echo $payment_method; ?>
          </div>
        </div>
        
        <div class="total-row info-row">
          <div class="info-label">Total Pembayaran</div>
          <div class="info-value">Rp<?php echo number_format($order['estimasi_biaya'],0,',','.'); ?></div>
        </div>
      </div>
      
      <div class="divider"></div>
      
      <!-- Receipt Footer -->
      <div class="receipt-footer">
        <p class="mb-2">Terima kasih telah menggunakan layanan Shoe Laundry</p>
        <p class="mb-3">Kami menjamin kepuasan Anda dengan layanan premium kami.</p>
        <p class="mb-0"><small>Struk ini merupakan bukti pembayaran yang sah.</small></p>
      </div>
      <!-- Print Button -->
      <div class="text-center mt-4 no-print">
        <button class="btn btn-primary btn-action" onclick="window.print();">
          <i class="fas fa-print me-2"></i>Cetak Struk
        </button>
      </div>
    </div>
  </div>
</body>
</html>