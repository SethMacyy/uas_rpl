<?php 
include 'config.php'; 
include 'layout_admin.php'; 

// Set zona waktu agar sinkron
date_default_timezone_set('Asia/Jakarta');

if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 1. Ambil Statistik
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role = 'user'"));
$total_unit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kendaraan"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi"))['total'];

// 2. Ambil Transaksi Aktif untuk Monitoring (Live Countdown)
$query_monitor = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 5");
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="header-section mb-5">
    <h1 class="fw-800 text-white">Admin <span class="text-primary">Control.</span></h1>
    <p class="text-muted">Live monitoring & analytics RentalPro Surya Jaya // 312410405</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card bg-dark border-0 rounded-4 p-4 shadow-sm" style="background: rgba(255,255,255,0.03) !important; border: 1px solid rgba(255,255,255,0.08) !important;">
            <small class="text-muted fw-bold">TOTAL REVENUE</small>
            <h2 class="fw-800 mt-2 text-primary">Rp <?= number_format($total_pendapatan ?? 0, 0, ',', '.') ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark border-0 rounded-4 p-4 shadow-sm" style="background: rgba(255,255,255,0.03) !important; border: 1px solid rgba(255,255,255,0.08) !important;">
            <small class="text-muted fw-bold">ACTIVE USERS</small>
            <h2 class="fw-800 mt-2 text-white"><?= $total_user ?> User</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark border-0 rounded-4 p-4 shadow-sm" style="background: rgba(255,255,255,0.03) !important; border: 1px solid rgba(255,255,255,0.08) !important;">
            <small class="text-muted fw-bold">VEHICLE UNITS</small>
            <h2 class="fw-800 mt-2 text-white"><?= $total_unit ?> Unit</h2>
        </div>
    </div>
</div>

<div class="card bg-dark border-0 rounded-4 mb-5 shadow-sm" style="background: rgba(255,255,255,0.03) !important; border: 1px solid rgba(255,255,255,0.08) !important;">
    <div class="p-4 border-bottom border-secondary d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-white"><i class="fas fa-clock text-warning me-2"></i>Live Return Monitoring</h5>
        <span class="badge bg-danger">Denda: Rp 50.000 / Jam</span>
    </div>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead class="small text-muted">
                <tr>
                    <th class="p-4 border-0">Pelanggan</th>
                    <th class="p-4 border-0">Unit</th>
                    <th class="p-4 border-0 text-center">Sisa Waktu / Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($query_monitor)): 
                    $tgl_sewa = $row['tgl_sewa'];
                    $durasi = (int)$row['durasi'];
                    $deadline = date('Y-m-d\TH:i:s', strtotime($tgl_sewa . " + $durasi days"));
                ?>
                <tr>
                    <td class="p-4">
                        <div class="fw-bold text-white"><?= strtoupper($row['pelanggan']) ?></div>
                        <small class="text-muted">ID: #<?= $row['id'] ?></small>
                    </td>
                    <td class="p-4"><?= $row['unit'] ?></td>
                    <td class="p-4 text-center">
                        <div id="timer-<?= $row['id'] ?>" class="fw-800 text-warning small">-- : -- : --</div>
                        <div id="status-<?= $row['id'] ?>" class="small text-danger d-none fw-bold">OVERDUE (TELAT!)</div>
                        
                        <script>
                            (function() {
                                const target = new Date("<?= $deadline ?>").getTime();
                                const x = setInterval(function() {
                                    const now = new Date().getTime();
                                    const diff = target - now;

                                    if (diff < 0) {
                                        clearInterval(x);
                                        document.getElementById("timer-<?= $row['id'] ?>").innerHTML = "00:00:00";
                                        document.getElementById("timer-<?= $row['id'] ?>").className = "text-muted small";
                                        document.getElementById("status-<?= $row['id'] ?>").classList.remove("d-none");
                                        return;
                                    }

                                    const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                                    const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                    const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                                    const s = Math.floor((diff % (1000 * 60)) / 1000);

                                    document.getElementById("timer-<?= $row['id'] ?>").innerHTML = 
                                        (d > 0 ? d + "d " : "") + 
                                        h.toString().padStart(2, '0') + ":" + 
                                        m.toString().padStart(2, '0') + ":" + 
                                        s.toString().padStart(2, '0');
                                }, 1000);
                            })();
                        </script>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card bg-dark border-0 rounded-4 p-4 shadow-sm" style="background: rgba(255,255,255,0.03) !important; border: 1px solid rgba(255,255,255,0.08) !important;">
    <h5 class="fw-bold mb-4 text-white"><i class="fas fa-chart-line text-primary me-2"></i>Revenue Trend 2026</h5>
    <div style="height: 300px;">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

<div class="mt-5 text-center text-muted small pb-4">
    Automated Intelligence // Surya Putra Darma Jaya // 312410405
</div>

<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
        datasets: [{
            label: 'Revenue',
            data: [1200000, 2500000, 1800000, 3500000, 2800000, 4200000],
            borderColor: '#3b82f6',
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(59, 130, 246, 0.1)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' } },
            x: { grid: { display: false }, ticks: { color: '#64748b' } }
        }
    }
});
</script>

<?php include 'footer.php'; ?>