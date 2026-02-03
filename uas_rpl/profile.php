<?php 
include 'config.php'; 
include 'layout.php'; 

$username = $_SESSION['nama'];
$pesan = "";

// LOGIKA UPLOAD (Sama seperti sebelumnya)
if (isset($_POST['update_foto'])) {
    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];
    $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    
    if (in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
        $nama_baru = "user_" . time() . "." . $ekstensi;
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
        if (move_uploaded_file($tmp_file, 'uploads/' . $nama_baru)) {
            mysqli_query($conn, "UPDATE users SET foto = '$nama_baru' WHERE username = '$username'");
            $pesan = "<div class='alert alert-success shadow-sm'>Foto profil berhasil diperbarui!</div>";
        }
    }
}

$res = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
$user = mysqli_fetch_assoc($res);
$foto_display = (!empty($user['foto']) && $user['foto'] != 'default.png') ? 'uploads/'.$user['foto'] : "https://ui-avatars.com/api/?name=$username&background=2563eb&color=fff&size=256";
?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-10 col-xl-8"> <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 40px;">
            
            <div class="card-header bg-primary p-5 text-center text-white position-relative" style="min-height: 250px; background: linear-gradient(45deg, #1e40af, #2563eb);">
                <div class="position-relative d-inline-block mt-4">
                    <img src="<?= $foto_display ?>" class="rounded-circle shadow-lg border border-5 border-white" 
                         style="width: 200px; height: 200px; object-fit: cover; background: white;">
                    
                    <button type="button" class="btn btn-light btn-lg position-absolute bottom-0 end-0 rounded-circle shadow p-3" 
                            data-bs-toggle="modal" data-bs-target="#uploadModal" style="width: 60px; height: 60px;">
                        <i class="fas fa-camera text-primary"></i>
                    </button>
                </div>
            </div>
            
            <div class="card-body p-5 pt-5 text-center bg-white">
                <div class="mt-4 mb-5">
                    <h1 class="display-5 fw-800 text-dark mb-1"><?= strtoupper($user['username']) ?></h1>
                    <p class="lead text-muted mb-3">Administrator System RentalPro</p>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill fs-6 fw-bold border border-primary border-opacity-25">
                        <i class="fas fa-user-shield me-2"></i><?= strtoupper($user['role']) ?>
                    </span>
                </div>

                <hr class="my-5 opacity-25">

                <div class="row text-start g-4 mb-5">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 border bg-light h-100">
                            <h6 class="text-muted small fw-bold text-uppercase mb-3"><i class="fas fa-id-card me-2"></i>Username Akun</h6>
                            <h4 class="fw-bold mb-0"><?= $user['username'] ?></h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 border bg-light h-100">
                            <h6 class="text-muted small fw-bold text-uppercase mb-3"><i class="fas fa-calendar-check me-2"></i>Tanggal Registrasi</h6>
                            <h4 class="fw-bold mb-0"><?= date('d F Y', strtotime($user['created_at'])) ?></h4>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <a href="index.php" class="btn btn-light btn-lg px-5 rounded-pill fw-bold text-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="logout.php" class="btn btn-danger btn-lg px-5 rounded-pill fw-bold shadow-sm" onclick="return confirm('Yakin ingin keluar?')">
                        <i class="fas fa-sign-out-alt me-2"></i>Keluar Akun
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <p class="text-muted">Aplikasi Rental Kendaraan v2.0 - Surya Putra Darma Jaya (312410405)</p>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
            <div class="modal-header p-4 border-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-image me-2 text-primary"></i>Pilih Foto Profil Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4 pt-0">
                    <div class="bg-light p-4 rounded-4 border-dashed border-2 text-center">
                        <input type="file" name="foto" class="form-control mb-2" required>
                        <small class="text-muted">Format: PNG, JPG, JPEG (Maks. 2MB)</small>
                    </div>
                </div>
                <div class="modal-footer p-4 border-0 pt-0">
                    <button type="submit" name="update_foto" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow">
                        Unggah & Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>