<?php 
include 'config.php'; 
include 'layout_admin.php'; 

// Proteksi Ganda
if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Ambil ID dari URL
$id = $_GET['id'];
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_user);

// Logika Update Password
if (isset($_POST['update'])) {
    $password_baru = mysqli_real_escape_string($conn, $_POST['password_baru']);
    
    $update = mysqli_query($conn, "UPDATE users SET password = '$password_baru' WHERE id = '$id'");
    
    if ($update) {
        echo "<script>alert('Password berhasil diperbarui!'); window.location='dashboard_admin.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui password!');</script>";
    }
}
?>

<div class="header-section mb-5">
    <h1 class="fw-800">Edit Akses User.</h1>
    <p class="text-muted">Perbarui kredensial login untuk username: <strong><?= $data['username'] ?></strong></p>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username (Read Only)</label>
                    <input type="text" class="form-control bg-light rounded-3" value="<?= $data['username'] ?>" readonly>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-key text-muted"></i></span>
                        <input type="text" name="password_baru" class="form-control border-0 bg-light rounded-end-3" 
                            value="<?= $data['password'] ?>" required>
                    </div>
                    <small class="text-muted mt-2 d-block">Admin dapat melihat dan mengganti password langsung di sini.</small>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                        Simpan Perubahan
                    </button>
                    <a href="dashboard_admin.php" class="btn btn-light w-100 rounded-pill py-2 fw-bold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>