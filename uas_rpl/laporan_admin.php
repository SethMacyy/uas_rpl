<?php 
include 'config.php'; 
include 'layout_admin.php'; 

// Proteksi Ganda: Hanya Admin Surya yang bisa akses
if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// LOGIKA HAPUS LAPORAN
if (isset($_GET['hapus_id'])) {
    $id_trx = $_GET['hapus_id'];
    $delete = mysqli_query($conn, "DELETE FROM transaksi WHERE id = '$id_trx'");
    
    if ($delete) {
        echo "<script>alert('Laporan transaksi berhasil dihapus!'); window.location='laporan_admin.php';</script>";
    }
}

// Ambil Data Semua Transaksi
$query_laporan = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id DESC");
?>

<div class="header-section mb-5">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-primary px-3 py-2 rounded-pill mb-2">FINANCIAL & PENALTY REPORT</span>
            <h1 class="fw-800 text-white">Laporan & Denda.</h1>
            <p class="text-muted">Monitoring pengembalian unit RentalPro Surya Jaya // 312410405</p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-light rounded-pill px-4 fw-bold">
            <i class="fas fa-print me-2"></i> Export PDF / Print
        </button>
    </div>
</div>

<div class="card bg-dark border-0 shadow-sm rounded-4 overflow-hidden" style="background: rgba(255,255,255,0.03) !important; border: 1px solid rgba(255,255,255,0.08) !important;">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead class="small fw-bold text-muted text-uppercase">
                <tr>
                    <th class="p-4 border-0">ID TRX</th>
                    <th class="p-4 border-0">User & Unit</th>
                    <th class="p-4 border-0 text-center">Tenggat Kembali</th>
                    <th class="p-4 border-0">Total Sewa</th>
                    <th class="p-4 border-0">Status / Denda</th>
                    <th class="p-4 border-0 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($query_laporan)): 
                    // LOGIKA PERHITUNGAN DENDA OTOMATIS
                    $tgl_sewa = new DateTime($row['tgl_sewa']);
                    $durasi = $row['durasi'];
                    
                    // Hitung batas waktu kembali (Tgl Sewa + Durasi)
                    $tgl_deadline = clone $tgl_sewa;
                    $tgl_deadline->modify("+$durasi days");
                    
                    $tgl_hari_ini = new DateTime(); 
                    $denda = 0;
                    $selisih_hari = 0;

                    // Cek jika hari ini melewati deadline
                    if ($tgl_hari_ini > $tgl_deadline) {
                        $interval = $tgl_hari_ini->diff($tgl_deadline);
                        $selisih_hari = $interval->days;
                        $denda = $selisih_hari * 50000; // Tarif denda Rp 50.000/hari
                    }
                ?>
                <tr>
                    <td class="p-4 text-muted">#TRX-<?= $row['id'] ?></td>
                    <td class="p-4">
                        <div class="fw-bold text-white"><?= strtoupper($row['pelanggan']) ?></div>
                        <small class="text-primary fw-bold"><?= $row['unit'] ?></small>
                    </td>
                    <td class="p-4 text-center">
                        <div class="small fw-bold <?= $selisih_hari > 0 ? 'text-danger' : 'text-success' ?>">
                            <i class="fas fa-clock me-1"></i>
                            <?= $tgl_deadline->format('d M Y') ?>
                        </div>
                    </td>
                    <td class="p-4 fw-800">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td class="p-4">
                        <?php if($denda > 0): ?>
                            <div class="d-flex flex-column">
                                <span class="badge bg-danger rounded-pill px-3 py-2 mb-1">
                                    Denda: Rp <?= number_format($denda, 0, ',', '.') ?>
                                </span>
                                <small class="text-danger fw-bold text-center">Terlambat <?= $selisih_hari ?> Hari</small>
                            </div>
                        <?php else: ?>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                <i class="fas fa-check-circle me-1"></i> Aman / Tepat Waktu
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-center">
                        <a href="laporan_admin.php?hapus_id=<?= $row['id'] ?>" 
                        class="btn btn-sm btn-outline-danger border-0 rounded-circle" 
                        onclick="return confirm('Hapus data transaksi permanen?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($query_laporan) == 0): ?>
                <tr>
                    <td colspan="6" class="text-center p-5 text-muted small">Belum ada transaksi terekam.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5 text-center text-muted small pb-4">
    Surya Putra Darma Jaya // 312410405 // Rental Management System 2026
</div>

<?php include 'footer.php'; ?>