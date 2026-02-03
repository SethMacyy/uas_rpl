<?php 
include 'config.php'; 
include 'layout.php'; 

// Set zona waktu agar perhitungan PHP akurat
date_default_timezone_set('Asia/Jakarta');

// Pastikan user sudah login (Session sudah dimulai di layout.php)
if (!isset($_SESSION['nama'])) {
    echo "<script>window.location='login.php';</script>";
    exit();
}

$nama_user = $_SESSION['nama'];

// Ambil transaksi terakhir yang statusnya belum selesai atau sedang berjalan
// Sesuaikan nama kolom 'pelanggan' atau 'nama_pelanggan' dengan database kamu
$query_aktif = mysqli_query($conn, "SELECT * FROM transaksi WHERE pelanggan = '$nama_user' ORDER BY id DESC LIMIT 1");
?>

<style>
    :root { --accent-blue: #2563eb; }
    body { background-color: #f8fafc; }

    .status-container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
    
    .glass-card { 
        background: #ffffff; 
        border-radius: 30px; 
        border: 1px solid #e2e8f0; 
        padding: 35px; 
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }
    
    /* Countdown Styling */
    .timer-wrapper { 
        display: flex; 
        justify-content: center; 
        gap: 12px; 
        margin: 25px 0;
    }
    
    .timer-box {
        background: #1e293b;
        color: white;
        padding: 15px;
        border-radius: 18px;
        min-width: 80px;
        text-align: center;
    }
    
    .timer-num { 
        display: block; 
        font-size: 1.8rem; 
        font-weight: 800; 
        color: #fbbf24; 
        line-height: 1.2;
    }
    
    .timer-label { 
        font-size: 0.65rem; 
        text-transform: uppercase; 
        opacity: 0.7; 
        letter-spacing: 1px; 
    }

    .unit-info { border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 20px; }
    
    .penalty-note { 
        background: #fff1f2; 
        border: 1px solid #ffe4e6; 
        color: #e11d48; 
        border-radius: 15px; 
        padding: 15px; 
        font-weight: 700;
        font-size: 0.9rem;
    }

    @media (max-width: 576px) {
        .timer-box { min-width: 65px; padding: 10px; }
        .timer-num { font-size: 1.4rem; }
        .glass-card { padding: 25px; }
    }
</style>

<div class="container status-container">
    <div class="text-center mb-4">
        <h1 class="fw-800" style="letter-spacing: -1.5px;">Status <span class="text-primary">Sewa Aktif.</span></h1>
        <p class="text-muted small">Pantau sisa waktu penggunaan armada // Surya Putra Darma Jaya - 312410405</p>
    </div>

    <?php if($row = mysqli_fetch_assoc($query_aktif)): 
        // Ambil data dari DB
        $tgl_sewa = $row['tgl_sewa']; 
        $durasi = (int)$row['durasi']; 
        
        // Perhitungan Deadline: Tanggal Sewa + Durasi (Hari)
        $deadline_raw = date('Y-m-d H:i:s', strtotime($tgl_sewa . " + $durasi days"));
        // Format ISO untuk JavaScript agar akurat (YYYY-MM-DDTHH:MM:SS)
        $deadline_iso = date('Y-m-d\TH:i:s', strtotime($deadline_raw));
    ?>
    
    <div class="glass-card shadow-sm">
        <div class="unit-info d-flex justify-content-between align-items-start">
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 mb-2 small">#ID-<?= $row['id'] ?></span>
                <h3 class="fw-800 mb-0"><?= $row['unit'] ?></h3>
                <small class="text-muted"><i class="fas fa-user me-1"></i> Penyewa: <?= $row['pelanggan'] ?></small>
            </div>
            <div class="text-end">
                <small class="text-muted d-block">Total Biaya:</small>
                <h5 class="fw-bold mb-0 text-primary">Rp <?= number_format($row['total'], 0, ',', '.') ?></h5>
            </div>
        </div>

        <div class="text-center my-4">
            <h6 class="text-muted small text-uppercase fw-bold mb-3"><i class="fas fa-hourglass-half me-1"></i> Sisa Waktu Pemakaian</h6>
            
            <div id="timer-display" class="timer-wrapper">
                <div class="timer-box">
                    <span class="timer-num" id="days">00</span>
                    <span class="timer-label">Hari</span>
                </div>
                <div class="timer-box">
                    <span class="timer-num" id="hours">00</span>
                    <span class="timer-label">Jam</span>
                </div>
                <div class="timer-box">
                    <span class="timer-num" id="mins">00</span>
                    <span class="timer-label">Menit</span>
                </div>
                <div class="timer-box">
                    <span class="timer-num" id="secs">00</span>
                    <span class="timer-label">Detik</span>
                </div>
            </div>

            <div id="expired-msg" class="penalty-note d-none shadow-sm">
                <i class="fas fa-exclamation-triangle me-2"></i>
                WAKTU SEWA HABIS! <br>
                <span class="small fw-normal">Denda keterlambatan Rp 50.000 / Jam sudah mulai dihitung.</span>
            </div>
        </div>

        <div class="mt-4 pt-4 border-top">
            <div class="row g-3 text-center">
                <div class="col-6">
                    <small class="text-muted d-block text-uppercase small fw-bold">Waktu Ambil</small>
                    <span class="fw-bold small"><?= date('d M Y, H:i', strtotime($tgl_sewa)) ?></span>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block text-uppercase small fw-bold">Waktu Kembali</small>
                    <span class="fw-bold text-danger small"><?= date('d M Y, H:i', strtotime($deadline_raw)) ?></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateTimer() {
            // Ambil deadline dari PHP
            const deadline = new Date("<?= $deadline_iso ?>").getTime();
            const now = new Date().getTime();
            const diff = deadline - now;

            if (diff <= 0) {
                document.getElementById("timer-display").classList.add("d-none");
                document.getElementById("expired-msg").classList.remove("d-none");
                return;
            }

            // Hitung matematika waktu
            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);

            // Tampilkan dengan format 00 (dua digit)
            document.getElementById("days").innerText = d.toString().padStart(2, '0');
            document.getElementById("hours").innerText = h.toString().padStart(2, '0');
            document.getElementById("mins").innerText = m.toString().padStart(2, '0');
            document.getElementById("secs").innerText = s.toString().padStart(2, '0');
        }

        // Update setiap 1 detik
        setInterval(updateTimer, 1000);
        updateTimer(); // Jalankan sekali di awal agar tidak delay
    </script>

    <?php else: ?>
    <div class="text-center py-5 glass-card">
        <i class="fas fa-clipboard-list fa-3x text-muted mb-3 opacity-20"></i>
        <h5 class="fw-bold text-muted">Belum ada sewa yang berjalan.</h5>
        <p class="small text-muted mb-4">Silahkan pilih kendaraan di katalog terlebih dahulu.</p>
        <a href="index.php" class="btn btn-primary rounded-pill px-4 fw-bold">Lihat Katalog</a>
    </div>
    <?php endif; ?>
</div>

<div class="text-center mt-5 mb-5">
    <p class="text-muted small">
        <i class="fas fa-code me-1"></i> Developed by <strong>Surya Putra Darma Jaya</strong> <br>
        NIM: 312410405
    </p>
</div>

<?php include 'footer.php'; ?>