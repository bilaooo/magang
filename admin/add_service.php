<?php
// admin/add_service.php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include('../config.php');
include('../header.php');

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$isEdit = ($id > 0);
$title = $isEdit ? "Edit Layanan" : "Tambah Layanan Baru";
$service = [];

// Get service data if editing
if($isEdit) {
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $service = $result->fetch_assoc();
    } else {
        header("Location: manage_services.php?error=1&message=" . urlencode("Layanan tidak ditemukan."));
        exit;
    }
    
    $stmt->close();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama']);
    $kategori = $conn->real_escape_string($_POST['kategori']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $harga = (int)$_POST['harga'];
    $status = $conn->real_escape_string($_POST['status']);
    
    // Validate inputs
    if(empty($nama) || empty($kategori) || $harga <= 0) {
        $error = "Nama layanan, kategori, dan harga harus diisi dengan benar.";
    } else {
        if($isEdit) {
            // Update existing service
            $stmt = $conn->prepare("UPDATE services SET nama = ?, kategori = ?, deskripsi = ?, harga = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sssisi", $nama, $kategori, $deskripsi, $harga, $status, $id);
            
            if($stmt->execute()) {
                header("Location: manage_services.php?success=edit");
                exit;
            } else {
                $error = "Gagal memperbarui layanan: " . $conn->error;
            }
            
            $stmt->close();
        } else {
            // Add new service
            $stmt = $conn->prepare("INSERT INTO services (nama, kategori, deskripsi, harga, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssis", $nama, $kategori, $deskripsi, $harga, $status);
            
            if($stmt->execute()) {
                header("Location: manage_services.php?success=add");
                exit;
            } else {
                $error = "Gagal menambahkan layanan: " . $conn->error;
            }
            
            $stmt->close();
        }
    }
}
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus-circle'; ?> me-2"></i><?php echo $title; ?></h2>
            <p class="text-muted">Silakan isi formulir di bawah ini dengan informasi layanan yang akurat.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="manage_services.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Layanan
            </a>
        </div>
    </div>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label for="nama" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" required 
                               value="<?php echo isset($service['nama']) ? htmlspecialchars($service['nama']) : ''; ?>">
                        <div class="form-text">Nama layanan yang deskriptif, misalnya "Cuci Sepatu Standard" atau "Deep Clean Premium".</div>
                    </div>
                    
                    <div class="col-md-5 mb-3">
                        <label for="kategori" class="form-label">Kategori Sepatu <span class="text-danger">*</span></label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Sneakers" <?php echo (isset($service['kategori']) && $service['kategori'] == 'Sneakers') ? 'selected' : ''; ?>>Sneakers (Sepatu Olahraga)</option>
                            <option value="Boots" <?php echo (isset($service['kategori']) && $service['kategori'] == 'Boots') ? 'selected' : ''; ?>>Boots (Sepatu Bot)</option>
                            <option value="Formal" <?php echo (isset($service['kategori']) && $service['kategori'] == 'Formal') ? 'selected' : ''; ?>>Formal (Pantofel)</option>
                            <option value="Suede" <?php echo (isset($service['kategori']) && $service['kategori'] == 'Suede') ? 'selected' : ''; ?>>Suede (Beludru)</option>
                            <option value="Canvas" <?php echo (isset($service['kategori']) && $service['kategori'] == 'Canvas') ? 'selected' : ''; ?>>Canvas (Kanvas)</option>
                            <option value="Lainnya" <?php echo (isset($service['kategori']) && $service['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                        <div class="form-text">Kategori jenis sepatu yang cocok dengan layanan ini.</div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo isset($service['deskripsi']) ? htmlspecialchars($service['deskripsi']) : ''; ?></textarea>
                    <div class="form-text">Jelaskan secara detail apa yang termasuk dalam layanan ini, seperti durasi pengerjaan, proses, dll.</div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="harga" name="harga" min="1000" step="1000" required
                                   value="<?php echo isset($service['harga']) ? $service['harga'] : ''; ?>">
                        </div>
                        <div class="form-text">Masukkan harga dalam Rupiah tanpa pemisah ribuan (contoh: 50000).</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Aktif" <?php echo (isset($service['status']) && $service['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Nonaktif" <?php echo (isset($service['status']) && $service['status'] == 'Nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                        <div class="form-text">Layanan yang nonaktif tidak akan ditampilkan kepada pengguna.</div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="manage_services.php" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-<?php echo $isEdit ? 'save' : 'plus-circle'; ?> me-2"></i>
                        <?php echo $isEdit ? 'Simpan Perubahan' : 'Tambahkan Layanan'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>