<?php 
include 'config.php'; 
include 'layout.php'; 

$id_unit = isset($_GET['id']) ? $_GET['id'] : '';
$query_unit = mysqli_query($conn, "SELECT * FROM kendaraan WHERE id = '$id_unit'");
$unit = mysqli_fetch_assoc($query_unit);

// Proteksi: Jika unit tidak ada atau stok kosong
if (!$unit || $unit['stok'] <= 0) {
    echo "<script>alert('Unit tidak tersedia!'); window.location='index.php';</script>";
    exit();
}

// LOGIKA PROSES SEWA
if (isset($_POST['proses_sewa'])) {
    $nama_user = $_SESSION['nama'];
    $tgl_sewa  = $_POST['tgl_sewa'];
    $durasi    = $_POST['durasi'];
    
    // Hitung Extra
    $extra = 0;
    if(isset($_POST['sopir'])) $extra += 200000;
    if(isset($_POST['asuransi'])) $extra += 50000;
    
    $total_harga = ($unit['harga'] + $extra) * $durasi;
    $nama_unit   = $unit['nama'];

    // 1. Simpan Transaksi
    $sql_trx = "INSERT INTO transaksi (pelanggan, unit, durasi, total, tgl_sewa, status_bayar) 
                VALUES ('$nama_user', '$nama_unit', '$durasi', '$total_harga', '$tgl_sewa', 'Belum Bayar')";
    
    // 2. KURANGI STOK KENDARAAN
    $sql_update_stok = "UPDATE kendaraan SET stok = stok - 1 WHERE id = '$id_unit'";

    if (mysqli_query($conn, $sql_trx) && mysqli_query($conn, $sql_update_stok)) {
        // Jika stok setelah dikurangi jadi 0, set status jadi 'Disewa' (Opsional secara visual)
        mysqli_query($conn, "UPDATE kendaraan SET status = 'Disewa' WHERE stok <= 0");
        
        echo "<script>window.location='pembayaran.php';</script>";
        exit();
    }
}
?>

<div class="row g-5 mt-3">
    <div class="col-lg-7">
        <h2 class="fw-800 mb-4">Detail Penyewaan</h2>
        <form method="POST" id="formSewa">
            <div class="mb-4">
                <label class="text-muted small fw-bold text-uppercase">Tanggal Mulai</label>
                <input type="date" name="tgl_sewa" class="form-control form-control-lg border-0 shadow-sm rounded-4" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="mb-4">
                <label class="text-muted small fw-bold text-uppercase">Durasi (Hari)</label>
                <input type="number" name="durasi" id="durasi_in" class="form-control form-control-lg border-0 shadow-sm rounded-4" placeholder="Contoh: 3" min="1" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-check p-3 border rounded-4 bg-white shadow-sm">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="sopir" id="sopir" value="200000">
                        <label class="form-check-label fw-bold" for="sopir">Sopir (+200rb)</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check p-3 border rounded-4 bg-white shadow-sm">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="asuransi" id="asuransi" value="50000">
                        <label class="form-check-label fw-bold" for="asuransi">Asuransi (+50rb)</label>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-lg p-4 rounded-5 sticky-top" style="top: 130px;">
            <img src="<?= $unit['gambar'] ?>" class="rounded-4 mb-4" width="100%" height="200" style="object-fit: cover;">
            <h3 class="fw-800"><?= $unit['nama'] ?></h3>
            <p class="text-muted">Sisa Stok: <span class="fw-bold text-primary"><?= $unit['stok'] ?> Unit</span></p>
            <hr>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Harga / Hari</span>
                <span class="fw-bold">Rp <?= number_format($unit['harga'], 0, ',', '.') ?></span>
            </div>
            <div class="bg-primary bg-opacity-10 p-4 rounded-4 text-center">
                <small class="text-primary fw-bold">ESTIMASI TOTAL</small>
                <h2 class="fw-800 text-primary mb-0" id="total_out">Rp 0</h2>
            </div>
            <button type="submit" form="formSewa" name="proses_sewa" class="btn btn-dark w-100 rounded-pill py-3 fw-bold mt-4">
                Lanjut ke Pembayaran <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </div>
</div>

<script>
    const dIn = document.getElementById('durasi_in');
    const sCh = document.getElementById('sopir');
    const aCh = document.getElementById('asuransi');
    const tOt = document.getElementById('total_out');
    const hrg = <?= $unit['harga'] ?>;

    function hitung() {
        let h = parseInt(dIn.value) || 0;
        let x = 0;
        if(sCh.checked) x += 200000;
        if(aCh.checked) x += 50000;
        let total = (hrg + x) * h;
        tOt.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }
    [dIn, sCh, aCh].forEach(e => e.addEventListener('input', hitung));
</script>

<?php include 'footer.php'; ?>