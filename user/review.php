<?php
// user/review.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include '../header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $userId  = $_SESSION['user']['id'];
    $rating  = $conn->real_escape_string($_POST['rating']);
    $review  = $conn->real_escape_string($_POST['review']);
    
    $sql = "INSERT INTO reviews (user_id, rating, review, created_at) VALUES ('$userId', '$rating', '$review', NOW())";
    if($conn->query($sql)){
        echo "<script>alert('Review terkirim!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Gagal mengirim review: " . $conn->error;
    }
}

// Get user's completed orders
$userId = $_SESSION['user']['id'];
$sql = "SELECT id, jenis_sepatu, layanan FROM orders WHERE user_id = ? AND status = 'Selesai' ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$completedOrders = [];
while($row = $result->fetch_assoc()) {
    $completedOrders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review - Shoe Laundry</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
    
   
</head>
<body>
    <div class="container review-container">
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-star me-2"></i>Beri Review Layanan</h4>
            </div>
            <div class="card-body p-4">
                <p class="lead mb-4">Bagikan pengalaman Anda dengan layanan kami untuk membantu kami meningkatkan kualitas.</p>
                
                <?php if (count($completedOrders) > 0): ?>
                <form action="" method="POST" id="reviewForm">
                    <!-- Order Selection -->
                    <div class="order-select">
                        <label class="form-label">Pilih Pesanan yang Ingin Direview</label>
                        <div class="row g-3">
                            <?php foreach($completedOrders as $order): ?>
                            <div class="col-md-6 mb-3">
                                <div class="review-card p-3" data-order-id="<?php echo $order['id']; ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Order #<?php echo $order['id']; ?></h6>
                                            <p class="mb-0 text-muted small"><?php echo $order['jenis_sepatu']; ?> - <?php echo $order['layanan']; ?></p>
                                        </div>
                                        <div class="selected-indicator d-none">
                                            <i class="fas fa-check-circle text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Emoji Rating -->
                    <div class="mb-4">
                        <label class="form-label">Bagaimana Pengalaman Anda?</label>
                        <div class="emoji-rating">
                            <div class="emoji-option" data-rating="1">
                                <div class="emoji-icon">😞</div>
                                <div class="emoji-label">Sangat Buruk</div>
                            </div>
                            <div class="emoji-option" data-rating="2">
                                <div class="emoji-icon">😕</div>
                                <div class="emoji-label">Buruk</div>
                            </div>
                            <div class="emoji-option" data-rating="3">
                                <div class="emoji-icon">😐</div>
                                <div class="emoji-label">Biasa</div>
                            </div>
                            <div class="emoji-option" data-rating="4">
                                <div class="emoji-icon">🙂</div>
                                <div class="emoji-label">Baik</div>
                            </div>
                            <div class="emoji-option" data-rating="5">
                                <div class="emoji-icon">😄</div>
                                <div class="emoji-label">Sangat Baik</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Star Rating -->
                    <div class="mb-4">
                        <label class="form-label">Rating</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" required />
                            <label for="star5" title="5 stars"></label>
                            <input type="radio" id="star4" name="rating" value="4" />
                            <label for="star4" title="4 stars"></label>
                            <input type="radio" id="star3" name="rating" value="3" />
                            <label for="star3" title="3 stars"></label>
                            <input type="radio" id="star2" name="rating" value="2" />
                            <label for="star2" title="2 stars"></label>
                            <input type="radio" id="star1" name="rating" value="1" />
                            <label for="star1" title="1 star"></label>
                        </div>
                    </div>
                    
                    <!-- Review Tips -->
                    <div class="review-tips mb-4">
                        <h6><i class="fas fa-lightbulb me-2"></i>Tips Menulis Review yang Baik:</h6>
                        <ul>
                            <li>Ceritakan pengalaman Anda secara detail</li>
                            <li>Sebutkan apa yang Anda sukai dan tidak sukai</li>
                            <li>Berikan saran untuk perbaikan layanan</li>
                        </ul>
                    </div>
                    
                    <!-- Review Text -->
                    <div class="mb-4">
                        <label for="review" class="form-label">Review Anda</label>
                        <textarea id="review" name="review" class="form-control" rows="5" placeholder="Bagikan pengalaman Anda dengan layanan kami..." required></textarea>
                        <div class="character-counter">
                            <span id="charCount">0</span>/500 karakter
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Review
                        </button>
                    </div>
                </form>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> Anda belum memiliki pesanan yang selesai untuk direview. Selesaikan pesanan terlebih dahulu untuk memberikan review.
                </div>
                <div class="d-grid gap-2">
                    <a href="dashboard.php" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Review Guidelines -->
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Mengapa Review Anda Penting?</h5>
                <p>Review Anda membantu kami untuk:</p>
                <div class="row g-4 mt-2">
                    <div class="col-md-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-success fa-2x me-3"></i>
                            </div>
                            <div>
                                <h6>Meningkatkan Layanan</h6>
                                <p class="text-muted small">Kami terus berusaha memberikan layanan terbaik</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-primary fa-2x me-3"></i>
                            </div>
                            <div>
                                <h6>Membantu Pelanggan Lain</h6>
                                <p class="text-muted small">Review jujur membantu pelanggan lain membuat keputusan</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-heart text-danger fa-2x me-3"></i>
                            </div>
                            <div>
                                <h6>Apresiasi Tim Kami</h6>
                                <p class="text-muted small">Review positif memberikan motivasi bagi tim kami</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Order selection
            $('.review-card').click(function() {
                $('.review-card').removeClass('selected');
                $('.selected-indicator').addClass('d-none');
                $(this).addClass('selected');
                $(this).find('.selected-indicator').removeClass('d-none');
            });
            
            // Emoji rating
            $('.emoji-option').click(function() {
                $('.emoji-option').removeClass('selected');
                $(this).addClass('selected');
                
                // Set the corresponding star rating
                const rating = $(this).data('rating');
                $(`#star${rating}`).prop('checked', true);
            });
            
            // Character counter
            $('#review').on('input', function() {
                const charCount = $(this).val().length;
                $('#charCount').text(charCount);
                
                if (charCount > 500) {
                    $('#charCount').addClass('text-danger');
                } else {
                    $('#charCount').removeClass('text-danger');
                }
            });
            
            // Form validation
            $('#reviewForm').submit(function(e) {
                if (!$('input[name="rating"]:checked').val()) {
                    alert('Silakan berikan rating terlebih dahulu!');
                    e.preventDefault();
                    return false;
                }
                
                if ($('#review').val().length < 10) {
                    alert('Review terlalu pendek. Silakan berikan review yang lebih detail.');
                    e.preventDefault();
                    return false;
                }
                
                return true;
            });
        });
    </script>
</body>
</html>

