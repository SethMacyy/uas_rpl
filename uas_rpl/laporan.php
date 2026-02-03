<?php 
include 'config.php'; 
include 'layout.php'; 

// Proteksi login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}

$nama_user = $_SESSION['nama'];

/** * Query ini memanggil data dari tabel transaksi.
 * Jika kamu sudah klik "Konfirmasi & Hapus" di halaman pengembalian,
 * maka query ini akan menghasilkan 0 baris (Kosong).
 */
$query_riwayat = mysqli_query($conn, "SELECT * FROM transaksi 
    WHERE pelanggan = '$nama_user' 
    ORDER BY id DESC");
?>

<style>
    .history-box {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #f1f3f5;
        overflow: hidden;
    }
    .empty-state {
        padding: 80px 20px;
    }
    .unit-card {
        border-left: 5px solid #ef4444;
        transition: 0.3s;
    }
    .unit-card:hover {
        background: #fff5f5;
    }
</style>

<div class="container py-5">
    <div class="header-box mb-5 text-center text-md-start">
        <h1 class="fw-800" style="letter-spacing: -2px;">Riwayat <span class="text-danger">Transaksi.</span></h1>
        <p class="text-muted small">Daftar transaksi aktif. Data akan otomatis terhapus jika unit sudah dikembalikan.</p>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="history-box shadow-sm">
                <?php if(mysqli_num_rows($query_riwayat) > 0): ?>
                    <div class="table-responsive p-4">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Unit Kendaraan</th>
                                    <th>Tanggal Sewa</th>
                                    <th class="text-end">Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($query_riwayat)): ?>
                                <tr class="unit-card">
                                    <td class="fw-bold text-muted">#<?= $row['id'] ?></td>
                                    <td class="fw-800"><?= $row['unit'] ?></td>
                                    <td><?= date('d M Y', strtotime($row['tgl_sewa'])) ?></td>
                                    <td class="text-end fw-bold text-danger">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 bg-light text-center">
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Data di atas adalah transaksi yang belum dihapus (masih dalam masa sewa).</small>
                    </div>
                <?php else: ?>
                    <div class="empty-state text-center">
                        <div class="mb-4 opacity-25">
                            <i class="fas fa-history fa-5x"></i>
                        </div>
                        <h4 class="fw-800 text-dark">Tidak Ada Riwayat.</h4>
                        <p class="text-muted mb-4">Semua data transaksi telah dihapus permanen dari sistem <br>setelah pengembalian unit berhasil dilakukan.</p>
                        <a href="index.php" class="btn btn-dark rounded-pill px-5 fw-bold shadow-sm">
                            <i class="fas fa-plus me-2"></i>Buat Transaksi Baru
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-5 text-center pb-5">
    <p class="text-muted small"><strong>Surya Putra Darma Jaya</strong> | 312410405 | Teknik Informatika</p>
</div>

<?php include 'footer.php'; ?>