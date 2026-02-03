<?php 
include 'config.php'; 
include 'layout.php'; 

// Logika Search & Filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$jenis_filter = isset($_GET['jenis']) ? mysqli_real_escape_string($conn, $_GET['jenis']) : '';

$query_sql = "SELECT * FROM kendaraan WHERE 1=1";
if ($search) { $query_sql .= " AND nama LIKE '%$search%'"; }
if ($jenis_filter) { $query_sql .= " AND jenis = '$jenis_filter'"; }
$query_sql .= " ORDER BY id DESC";
$query = mysqli_query($conn, $query_sql);
?>

<script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>

<style>
    :root { --soft-bg: #fdfdfd; --border-color: #f1f3f5; --primary: #2563eb; }
    body { background-color: var(--soft-bg) !important; color: #2d3436; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
    
    /* Responsif Header */
    .header-section { padding: 40px 0; }
    .header-section h1 { font-weight: 800; font-size: 3.8rem; letter-spacing: -3px; line-height: 1.1; color: #1a1a1a; }
    
    /* Perbaikan untuk Mobile (Hape) */
    @media (max-width: 768px) {
        .header-section h1 { font-size: 2.5rem; letter-spacing: -1px; }
        .header-section { text-align: center; padding: 30px 0; }
        .search-box-min { margin-top: 20px; }
    }

    .search-box-min { border: 2px solid var(--border-color); border-radius: 20px; background: #fff; padding: 8px 10px; transition: 0.3s; }
    .search-box-min input { border: none; padding: 10px; font-size: 1rem; width: 100%; outline: none; background: transparent; }

    /* Penalty Alert Banner */
    .penalty-banner { background: #1a1a1a; color: #fff; border-radius: 24px; padding: 20px; margin-bottom: 30px; border-left: 6px solid #fbbf24; }

    /* Filter Nav - Geser di HP (Scrollable) */
    .filter-nav { 
        display: flex; 
        gap: 10px; 
        margin-bottom: 30px; 
        padding-bottom: 10px; 
        border-bottom: 1px solid var(--border-color); 
        overflow-x: auto; 
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
    }
    .filter-nav::-webkit-scrollbar { display: none; } 

    .btn-filter { border: none; background: transparent; color: #adb5bd; font-weight: 700; padding: 8px 20px; border-radius: 12px; transition: 0.3s; text-decoration: none; }
    .btn-filter.active { background: #f1f3f5; color: var(--primary); }

    /* Card Modern Style */
    .card-modern { background: #fff; border: 1px solid var(--border-color); border-radius: 25px; overflow: hidden; transition: 0.4s ease; height: 100%; display: flex; flex-direction: column; }
    .card-modern:hover { transform: translateY(-12px); box-shadow: 0 30px 60px rgba(0,0,0,0.08); }
    .card-img-wrapper { height: 220px; overflow: hidden; position: relative; }
    .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    
    .stok-badge { position: absolute; top: 15px; right: 15px; padding: 6px 12px; border-radius: 10px; font-size: 0.7rem; font-weight: 800; background: rgba(255,255,255,0.95); backdrop-filter: blur(5px); }
</style>

<div class="container">
    <div class="header-section">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="text-primary fw-bold text-uppercase tracking-widest small mb-2 d-block">Premium Rental Intelligence</span>
                <h1>Pilih <br><span id="typed" class="text-primary"></span></h1>
            </div>
            <div class="col-lg-4">
                <form action="index.php" method="GET" class="search-box-min d-flex align-items-center shadow-sm">
                    <input type="text" name="search" placeholder="Cari unit..." value="<?= $search ?>">
                    <button type="submit" class="btn btn-dark rounded-pill px-3 fw-bold">Cari</button>
                </form>
            </div>
        </div>
    </div>

    <div class="penalty-banner shadow-sm">
        <div class="d-flex align-items-center">
            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; flex-shrink: 0;">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0 small">Informasi Keterlambatan</h6>
                <p class="mb-0 opacity-75" style="font-size: 0.85rem;">Pastikan kembali tepat waktu. Denda telat: <strong class="text-white">Rp 50.000 / Jam</strong>.</p>
            </div>
        </div>
    </div>

    <div class="filter-nav">
        <a href="index.php" class="btn-filter <?= !$jenis_filter ? 'active' : '' ?>">Semua Unit</a>
        <a href="index.php?jenis=Motor" class="btn-filter <?= $jenis_filter == 'Motor' ? 'active' : '' ?>">Motor</a>
        <a href="index.php?jenis=Minibus" class="btn-filter <?= $jenis_filter == 'Minibus' ? 'active' : '' ?>">Mobil</a>
        <a href="index.php?jenis=Bus" class="btn-filter <?= $jenis_filter == 'Bus' ? 'active' : '' ?>">Bus</a>
    </div>

    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($query)): ?>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card-modern shadow-sm">
                <div class="card-img-wrapper">
                    <img src="<?= $row['gambar'] ?>" alt="<?= $row['nama'] ?>">
                    <div class="stok-badge shadow-sm">
                        <span class="<?= $row['stok'] > 0 ? 'text-success' : 'text-danger' ?>">
                            Stok: <?= $row['stok'] ?>
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="mb-2">
                        <small class="text-muted fw-bold text-uppercase opacity-50" style="font-size: 0.65rem;"><?= $row['jenis'] ?></small>
                        <h4 class="fw-bold mb-0"><?= $row['nama'] ?></h4>
                    </div>  
                    <div class="mb-4">
                        <h5 class="fw-800 text-primary">Rp <?= number_format($row['harga'], 0, ',', '.') ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">/hari</small></h5>
                    </div>
                    <div class="mt-auto">
                        <?php if($row['stok'] > 0): ?>
                            <a href="sewa.php?id=<?= $row['id'] ?>" class="btn btn-dark w-100 rounded-pill py-3 fw-bold shadow-sm">Sewa Sekarang</a>
                        <?php else: ?>
                            <button class="btn btn-light w-100 rounded-pill py-3 text-muted fw-bold" disabled>Unit Habis</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="mt-5 text-center pb-5">
    <p class="text-muted small"><strong>Surya Putra Darma Jaya</strong> | NIM: 312410405</p>
</div>

<script>
    var typed = new Typed('#typed', {
        strings: ['Kendaraanmu.', 'Petualanganmu.', 'Gaya Hidupmu.', 'Impianmu.'],
        typeSpeed: 60,
        backSpeed: 40,
        loop: true,
        backDelay: 2000
    });
</script>

<?php include 'footer.php'; ?>