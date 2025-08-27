<?php
// user/order.php

include('../config.php');
include('../header.php');

// Fetch active services from the database
$servicesQuery = "SELECT * FROM services WHERE status = 'Aktif' ORDER BY harga ASC";
$servicesResult = $conn->query($servicesQuery);

// Group services by type (assuming we add a 'kategori' field to the services table)
$servicesByType = [];
$servicesPrices = [];

if ($servicesResult && $servicesResult->num_rows > 0) {
    while($service = $servicesResult->fetch_assoc()) {
        // Extract category (shoe type) from service name or use a dedicated field
        // This assumes you've added a 'kategori' field to your services table
        $kategori = $service['kategori'] ?? 'Lainnya';
        
        // Store service in the appropriate category
        if (!isset($servicesByType[$kategori])) {
            $servicesByType[$kategori] = [];
        }
        
        $servicesByType[$kategori][] = $service;
        
        // Build price lookup for JavaScript
        if (!isset($servicesPrices[$kategori])) {
            $servicesPrices[$kategori] = [];
        }
        
        $servicesPrices[$kategori][$service['nama']] = $service['harga'];
    }
}

// If no services are available, set default categories
if (empty($servicesByType)) {
    $servicesByType = [
        'Sneakers' => [],
        'Boots' => [],
        'Formal' => [],
        'Suede' => [],
        'Canvas' => []
    ];
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $userId       = $_SESSION['user']['id'];
    $jenisSepatu  = $conn->real_escape_string($_POST['jenis_sepatu']);
    $layanan      = $conn->real_escape_string($_POST['layanan']);
    $estimasiBiaya= $conn->real_escape_string($_POST['estimasi_biaya']);
    $metodeBayar  = $conn->real_escape_string($_POST['metode_bayar']);
    $statusPesan  = 'pending';

    $sql = "INSERT INTO orders (user_id, jenis_sepatu, layanan, estimasi_biaya, metode_bayar, status) 
            VALUES ('$userId', '$jenisSepatu', '$layanan', '$estimasiBiaya', '$metodeBayar', '$statusPesan')";
    if($conn->query($sql)){
        // Ambil ID pesanan yang baru dibuat
        $newOrderId = $conn->insert_id;
    
        // Langsung arahkan ke upload bukti pembayaran
        echo "<script>
                alert('Pesanan berhasil dibuat! Silakan upload bukti pembayaran.');
                window.location.href='upload_payment.php?order_id=$newOrderId';
              </script>";
    } else {
        echo "Gagal membuat pesanan: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Pesanan - Shoe Laundry</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
   
</head>
<body>
    <div class="container order-container">
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Buat Pesanan Baru</h4>
            </div>
            <div class="card-body p-4">
                <!-- Step Indicator -->
                <div class="step-indicator mb-4">
                    <div class="step active">
                        <div class="step-number">1</div>
                        <div class="step-title">Jenis Sepatu</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-title">Layanan</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-title">Pembayaran</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step">
                        <div class="step-number">4</div>
                        <div class="step-title">Konfirmasi</div>
                    </div>
                </div>
                
                <form action="" method="POST" id="orderForm">
                    <!-- Step 1: Jenis Sepatu -->
                    <div class="step-content" id="step1">
                        <h5 class="mb-4">Pilih Jenis Sepatu</h5>
                        <div class="row g-3">
                            <?php foreach(array_keys($servicesByType) as $kategori): ?>
                            <div class="col-md-4 mb-3">
                                <div class="service-card p-3 text-center" data-shoe-type="<?php echo $kategori; ?>">
                                    <div class="service-icon">
                                        <?php 
                                        // Assign appropriate icons based on shoe type
                                        $icon = 'fas fa-shoe-prints';
                                        switch($kategori) {
                                            case 'Boots': $icon = 'fas fa-hiking'; break; // Changed from fa-boot to fa-hiking
                                            case 'Formal': $icon = 'fas fa-socks'; break;
                                            case 'Suede': $icon = 'fas fa-mitten'; break;
                                            case 'Canvas': $icon = 'fas fa-tshirt'; break;
                                        }
                                        ?>
                                        <i class="<?php echo $icon; ?>"></i>
                                    </div>
                                    <h5><?php echo $kategori; ?></h5>
                                    <p class="text-muted small mb-0">
                                        <?php 
                                        // Display description based on shoe type
                                        switch($kategori) {
                                            case 'Sneakers': echo 'Sepatu olahraga, kasual'; break;
                                            case 'Boots': echo 'Sepatu bot, hiking'; break;
                                            case 'Formal': echo 'Sepatu kerja, pantofel'; break;
                                            case 'Suede': echo 'Sepatu bahan suede/beludru'; break;
                                            case 'Canvas': echo 'Sepatu berbahan kanvas'; break;
                                            default: echo 'Jenis sepatu lainnya'; break;
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="jenis_sepatu" id="jenis_sepatu" required>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-primary" id="nextToStep2" disabled>Lanjutkan <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>
                    
                    <!-- Step 2: Layanan -->
                    <div class="step-content d-none" id="step2">
                        <h5 class="mb-4">Pilih Layanan Cuci</h5>
                        <div class="row g-3" id="service-options-container">
                            <!-- Service options will be dynamically loaded here -->
                        </div>
                        <input type="hidden" name="layanan" id="layanan" required>
                        <input type="hidden" name="estimasi_biaya" id="estimasi_biaya" required>
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" id="backToStep1"><i class="fas fa-arrow-left me-2"></i> Kembali</button>
                            <button type="button" class="btn btn-primary" id="nextToStep3" disabled>Lanjutkan <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>
                    
                    <!-- Step 3: Metode Pembayaran -->
                   <!-- Step 3: Metode Pembayaran -->
<div class="step-content d-none" id="step3">
    <h5 class="mb-4">Pilih Metode Pembayaran</h5>

    <div class="alert alert-light border mb-4">
        <strong>Nomor Rekening:</strong> 122345<br>
        <small class="text-muted">a.n. Shoe Laundry Indonesia</small>
    </div>

    <div class="payment-option d-flex align-items-center" data-payment="tunai">
        <div class="payment-icon">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div>
            <h6 class="mb-0">Tunai</h6>
            <p class="text-muted mb-0 small">Bayar saat pengambilan atau pengantaran</p>
        </div>
    </div>
    <div class="payment-option d-flex align-items-center" data-payment="transfer">
        <div class="payment-icon">
            <i class="fas fa-credit-card"></i>
        </div>
        <div>
            <h6 class="mb-0">Transfer Bank</h6>
            <p class="text-muted mb-0 small">Transfer ke rekening kami</p>
        </div>
    </div>
    <input type="hidden" name="metode_bayar" id="metode_bayar" required>
    <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-outline-secondary" id="backToStep2"><i class="fas fa-arrow-left me-2"></i> Kembali</button>
        <button type="button" class="btn btn-primary" id="nextToStep4" disabled>Lanjutkan <i class="fas fa-arrow-right ms-2"></i></button>
    </div>
</div>

                    
                    <!-- Step 4: Konfirmasi -->
                    <div class="step-content d-none" id="step4">
                        <h5 class="mb-4">Konfirmasi Pesanan</h5>
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title mb-3">Ringkasan Pesanan</h6>
                                <div class="summary-item">
                                    <span>Jenis Sepatu:</span>
                                    <span id="summary-shoe-type">-</span>
                                </div>
                                <div class="summary-item">
                                    <span>Layanan:</span>
                                    <span id="summary-service">-</span>
                                </div>
                                <div class="summary-item">
                                    <span>Metode Pembayaran:</span>
                                    <span id="summary-payment">-</span>
                                </div>
                                <div class="summary-item summary-total">
                                    <span>Total:</span>
                                    <span id="summary-total">Rp0</span>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i> Dengan menekan tombol "Pesan Sekarang", Anda menyetujui untuk membuat pesanan sesuai dengan detail di atas.
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" id="backToStep3"><i class="fas fa-arrow-left me-2"></i> Kembali</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-check-circle me-2"></i> Pesan Sekarang</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Service prices from PHP
            const servicesByType = <?php echo json_encode($servicesByType); ?>;
            const servicesPrices = <?php echo json_encode($servicesPrices); ?>;
            
            let selectedShoeType = '';
            let selectedService = '';
            let selectedPayment = '';
            let currentPrice = 0;
            
            // Step 1: Jenis Sepatu Selection
            $('.service-card[data-shoe-type]').click(function() {
                $('.service-card[data-shoe-type]').removeClass('selected');
                $(this).addClass('selected');
                selectedShoeType = $(this).data('shoe-type');
                $('#jenis_sepatu').val(selectedShoeType);
                $('#nextToStep2').prop('disabled', false);
                
                // Prepare for step 2 by loading relevant services
                loadServiceOptions(selectedShoeType);
            });
            
            // Function to load service options based on selected shoe type
            function loadServiceOptions(shoeType) {
                const servicesContainer = $('#service-options-container');
                servicesContainer.empty();
                
                // Check if we have services for this shoe type
                if (servicesByType[shoeType] && servicesByType[shoeType].length > 0) {
                    // Add each service as a card
                    servicesByType[shoeType].forEach(service => {
                        // Get appropriate icon based on service name
                        let serviceIcon = 'fas fa-hand-sparkles'; // default
                        if (service.nama.toLowerCase().includes('express')) {
                            serviceIcon = 'fas fa-bolt';
                        } else if (service.nama.toLowerCase().includes('deep') || service.nama.toLowerCase().includes('mendalam')) {
                            serviceIcon = 'fas fa-broom';
                        }
                        
                        const serviceCard = `
                            <div class="col-md-4 mb-3">
                                <div class="service-card p-3 text-center" data-service="${service.nama}" data-price="${service.harga}">
                                    <div class="service-icon">
                                        <i class="${serviceIcon}"></i>
                                    </div>
                                    <h5>${service.nama}</h5>
                                    <p class="text-muted small">${service.deskripsi || 'Layanan cuci sepatu'}</p>
                                    <div class="price-tag mt-2">Rp${numberWithCommas(service.harga)}</div>
                                </div>
                            </div>
                        `;
                        servicesContainer.append(serviceCard);
                    });
                } else {
                    // Display a message if no services available
                    servicesContainer.html(`
                        <div class="col-12 text-center py-4">
                            <i class="fas fa-exclamation-circle text-warning fa-3x mb-3"></i>
                            <h5>Tidak Ada Layanan Tersedia</h5>
                            <p class="text-muted">Maaf, saat ini belum ada layanan yang tersedia untuk jenis sepatu ${shoeType}.</p>
                        </div>
                    `);
                }
                
                // Re-attach click event for newly added service cards
                $('.service-card[data-service]').click(function() {
                    $('.service-card[data-service]').removeClass('selected');
                    $(this).addClass('selected');
                    selectedService = $(this).data('service');
                    currentPrice = $(this).data('price');
                    
                    $('#layanan').val(selectedService);
                    $('#estimasi_biaya').val(currentPrice);
                    $('#nextToStep3').prop('disabled', false);
                });
            }
            
            // Step 3: Payment Method Selection
            $('.payment-option').click(function() {
                $('.payment-option').removeClass('selected');
                $(this).addClass('selected');
                selectedPayment = $(this).data('payment');
                $('#metode_bayar').val(selectedPayment);
                $('#nextToStep4').prop('disabled', false);
            });
            
            // Navigation between steps
            $('#nextToStep2').click(function() {
                $('#step1').addClass('d-none');
                $('#step2').removeClass('d-none');
                $('.step').eq(0).removeClass('active');
                $('.step').eq(1).addClass('active');
            });
            
            $('#backToStep1').click(function() {
                $('#step2').addClass('d-none');
                $('#step1').removeClass('d-none');
                $('.step').eq(1).removeClass('active');
                $('.step').eq(0).addClass('active');
            });
            
            $('#nextToStep3').click(function() {
                $('#step2').addClass('d-none');
                $('#step3').removeClass('d-none');
                $('.step').eq(1).removeClass('active');
                $('.step').eq(2).addClass('active');
            });
            
            $('#backToStep2').click(function() {
                $('#step3').addClass('d-none');
                $('#step2').removeClass('d-none');
                $('.step').eq(2).removeClass('active');
                $('.step').eq(1).addClass('active');
            });
            
            $('#nextToStep4').click(function() {
                // Update summary
                $('#summary-shoe-type').text(selectedShoeType);
                $('#summary-service').text(selectedService);
                $('#summary-payment').text(selectedPayment === 'tunai' ? 'Tunai' : 'Transfer Bank');
                $('#summary-total').text('Rp' + numberWithCommas(currentPrice));
                
                $('#step3').addClass('d-none');
                $('#step4').removeClass('d-none');
                $('.step').eq(2).removeClass('active');
                $('.step').eq(3).addClass('active');
            });
            
            $('#backToStep3').click(function() {
                $('#step4').addClass('d-none');
                $('#step3').removeClass('d-none');
                $('.step').eq(3).removeClass('active');
                $('.step').eq(2).addClass('active');
            });
            
            // Helper function to format numbers with commas
            function numberWithCommas(x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        });
    </script>
</body>
</html>