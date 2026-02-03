<?php 
include 'config.php'; 
include 'layout.php'; 

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama'];

// Ambil transaksi yang belum selesai (status aktif)
// Asumsi ada kolom 'status_transaksi' di tabel transaksi (misal: 'Proses', 'Selesai')
$query_aktif = mysqli_query($conn, "SELECT * FROM transaksi WHERE pelanggan = '$nama_user' ORDER BY id DESC");
?>

<style>
    :root { --accent-color: #2563eb; }
    .status-card {
        background: #fff;
        border-radius: 25px;
        border: 1px solid #f1f3f5;
        transition: 0.3s;
    }
    .countdown-box {
        background: #1a1a1a;
        color: #fff;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
    }
    .timer-unit {
        display: inline-block;
        margin: 0 10px;
    }
    .timer-val {
        display: block;
        font-size: 1.8rem;
        font-weight: 800;
        color: #fbbf24;
    }
    .timer-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        opacity: 0.6;
        letter-spacing: 1px;
    }
</style>

<div class="container py-5">
    <div class="mb-5">
        <h1 class="fw-800">Pesanan <span class="text-primary">Aktif.</span></h1>
        <p class="text-muted small">Pantau waktu pengembalian armada Surya Jaya // 312410405</p>
    </div>

    <div class="row g-4">
        <?php if(mysqli_num_rows($query_aktif) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($query_aktif)): 
                // Hitung Deadline (Tgl Sewa + Durasi Hari)
                $tgl_sewa = $row['tgl_sewa'];
                $durasi = $row['durasi'];
                $deadline = date('Y-m-d H:i:s', strtotime($tgl_sewa . " + $durasi days"));
            ?>
            <div class="col-lg-6">
                <div class="status-card p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 mb-2 small">#TRX-<?= $row['id'] ?></span>
                            <h4 class="fw-bold mb-0"><?= $row['unit'] ?></h4>
                        </div>
                        <div class="text-end">
                            <small class="text-muted d-block">Deadline:</small>
                            <span class="fw-bold"><?= date('d M, H:i', strtotime($deadline)) ?></span>
                        </div>
                    </div>

                    <div class="countdown-box mb-4 shadow-lg">
                        <div id="countdown-<?= $row['id'] ?>">
                            <div class="timer-unit">
                                <span class="timer-val" id="days-<?= $row['id'] ?>">00</span>
                                <span class="timer-label">Hari</span>
                            </div>
                            <div class="timer-unit">
                                <span class="timer-val" id="hours-<?= $row['id'] ?>">00</span>
                                <span class="timer-label">Jam</span>
                            </div>
                            <div class="timer-unit">
                                <span class="timer-val" id="mins-<?= $row['id'] ?>">00</span>
                                <span class="timer-label">Menit</span>
                            </div>
                            <div class="timer-unit">
                                <span class="timer-val" id="secs-<?= $row['id'] ?>">00</span>
                                <span class="timer-label">Detik</span>
                            </div>
                        </div>
                        <div id="expired-<?= $row['id'] ?>" class="text-danger fw-bold d-none">
                            <i class="fas fa-exclamation-circle me-1"></i> WAKTU HABIS! DENDA BERJALAN
                        </div>
                    </div>

                    <p class="small text-muted text-center mb-0">
                        <i class="fas fa-info-circle me-1"></i> Ingat, denda telat adalah <strong>Rp 50.000/jam</strong>.
                    </p>
                </div>

                <script>
                    (function() {
                        const targetDate = new Date("<?= $deadline ?>").getTime();
                        
                        const timer = setInterval(function() {
                            const now = new Date().getTime();
                            const distance = targetDate - now;

                            if (distance < 0) {
                                clearInterval(timer);
                                document.getElementById("countdown-<?= $row['id'] ?>").classList.add("d-none");
                                document.getElementById("expired-<?= $row['id'] ?>").classList.remove("d-none");
                                return;
                            }

                            const d = Math.floor(distance / (1000 * 60 * 60 * 24));
                            const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            const s = Math.floor((distance % (1000 * 60)) / 1000);

                            document.getElementById("days-<?= $row['id'] ?>").innerText = d.toString().padStart(2, '0');
                            document.getElementById("hours-<?= $row['id'] ?>").innerText = h.toString().padStart(2, '0');
                            document.getElementById("mins-<?= $row['id'] ?>").innerText = m.toString().padStart(2, '0');
                            document.getElementById("secs-<?= $row['id'] ?>").innerText = s.toString().padStart(2, '0');
                        }, 1000);
                    })();
                </script>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="opacity-25 mb-3"><i class="fas fa-receipt fa-4x"></i></div>
                <h5>Belum ada pesanan aktif.</h5>
                <a href="index.php" class="btn btn-primary rounded-pill px-4 mt-2">Sewa Sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="text-center mt-5 pb-5">
    <p class="text-muted small"><strong>Surya Putra Darma Jaya</strong> | 312410405</p>
</div>

<?php include 'footer.php'; ?>