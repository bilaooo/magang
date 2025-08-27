<?php
// admin/edit_service.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

// Check if service ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_services.php?error=1&message=" . urlencode('ID layanan tidak valid.'));
    exit;
}

$serviceId = $conn->real_escape_string($_GET['id']);

// Get service details
$sql = "SELECT * FROM services WHERE id='$serviceId'";
$result = $conn->query($sql);

if(!$result || $result->num_rows == 0) {
    header("Location: manage_services.php?error=1&message=" . urlencode('Layanan tidak ditemukan.'));
    exit;
}

$service = $result->fetch_assoc();

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama = $conn->real_escape_string($_POST['nama']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $harga = (int)$_POST['harga'];
    $status = $conn->real_escape_string($_POST['status']);
    
    // Validate input
    $errors = [];
    
    if(empty($nama)){
        $errors[] = "Nama layanan tidak boleh kosong";
    }
    
    if($harga <= 0){
        $errors[] = "Harga harus lebih dari 0";
    }
    
    // If no errors, update database
    if(empty($errors)){
        $sql = "UPDATE services SET 
                nama='$nama', 
                deskripsi='$deskripsi', 
                harga=$harga, 
                status='$status' 
                WHERE id='$serviceId'";
        
        if($conn->query($sql)){
            header("Location: manage_services.php?success=edit");
            exit;
        } else {
            $errors[] = "Gagal memperbarui layanan: " . $conn->error;
        }
    }
}
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-3"><i class="fas fa-edit me-2"></i>Edit Layanan</h2>
            <p class="text-muted">Perbarui informasi layanan cuci sepatu.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="manage_services.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Layanan
            </a>
        </div>
    </div>

    <!-- Edit Service Form -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <?php if(!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $_POST['nama'] ?? $service['nama']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi Layanan</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?php echo $_POST['deskripsi'] ?? $service['deskripsi']; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $_POST['harga'] ?? $service['harga']; ?>" min="0" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <div class="d-flex">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="status" id="statusAktif" value="Aktif" 
                                        <?php echo (isset($_POST['status']) && $_POST['status'] == 'Aktif') || (!isset($_POST['status']) && $service['status'] == 'Aktif') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="statusAktif">
                                        Aktif
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="statusNonaktif" value="Nonaktif" 
                  type="radio" name="status" id="statusNonaktif" value="Nonaktif" 
                                        <?php echo (isset($_POST['status']) && $_POST['status'] == 'Nonaktif') || (!isset($_POST['status']) && $service['status'] == 'Nonaktif') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="statusNonaktif">
                                        Nonaktif
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="manage_services.php" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
