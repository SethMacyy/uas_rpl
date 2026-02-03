<?php 
include 'config.php'; 
include 'layout.php'; 

// Proteksi login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}

$nama_user = $_SESSION['nama'];

/** * Query ini mengambil semua transaksi yang ada di tabel.
 * Karena setelah dikembalikan datanya langsung DIHAPUS dari database,
 * maka otomatis daftar di bawah ini akan kosong setelah proses selesai.
 */
$query_pengembalian = mysqli_query($conn, "SELECT * FROM transaksi 
    WHERE pelanggan = '$nama_user' 
    ORDER BY id DESC");
?>

<style>
    .return-card { 
        background: #fff; 
        border-radius: 18px; 
        border: 1px solid #f1f3f5; 
        transition: 0.3s;
    }
    .return-card:hover { border-color: #ef4444; }
    
    .btn-delete { 
        background: #ef4444; 
        color: white; 
        border-radius: 12px; 
        font-weight: 700; 
        padding: 10px 20px; 
        text-decoration: none;
        font-size: 0.85rem;
        transition: 0.3s;
    }
    .btn-delete:hover { background: #dc2626; color: white; box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3); }
</style>

<div class="container py-5">
    <div class="header-box mb-5">
        <h1 class="fw-800" style="letter-spacing: -1.5px;">Panel <span class="text-danger">Pengembalian.</span></h1>
        <p class="text-muted small">Konfirmasi pengembalian unit. Data akan <b>dihapus permanen</b> dari sistem setelah diklik.</p>
    </div>

    <div class="row g-3">
        <?php if(mysqli_num_rows($query_pengembalian) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($query_pengembalian)): ?>
            <div class="col-12">
                <div class="return-card p-4 shadow-sm">
                    <div class="row align-items-center">
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-3 rounded-4 me-3 text-danger">
                                    <i class="fas fa-undo-alt fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="fw-800 mb-0"><?= $row['unit'] ?></h5>
                                    <small class="text-muted">ID: #TRX-<?= $row['id'] ?> | Penyewa: <?= $row['pelanggan'] ?></small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <a href="proses_kembali.php?id=<?= $row['id'] ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Unit <?= $row['unit'] ?> sudah kembali? Data transaksi ini akan dihapus permanen!')">
                               <i class="fas fa-trash-alt me-2"></i> Konfirmasi & Hapus Data
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="mb-3 opacity-25"><i class="fas fa-folder-open fa-4x"></i></div>
                <h5 class="fw-bold text-muted">Tidak ada unit yang sedang disewa.</h5>
                <p class="small text-muted">Semua data sudah bersih dari database.</p>
                <a href="index.php" class="btn btn-primary rounded-pill px-4 fw-bold mt-2">Sewa Unit Baru</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-5 text-center pb-5">
    <p class="text-muted small"><strong>Surya Putra Darma Jaya</strong> | NIM: 312410405</p>
</div>

<?php include 'footer.php'; ?>