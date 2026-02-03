<?php 
include 'config.php'; 
include 'layout.php'; 

// 1. Ambil data transaksi terakhir milik user yang sedang login
$nama_user = $_SESSION['nama'];
$query_trx = mysqli_query($conn, "SELECT * FROM transaksi WHERE pelanggan = '$nama_user' ORDER BY id DESC LIMIT 1");
$trx = mysqli_fetch_assoc($query_trx);

if (!$trx) {
    echo "<script>window.location='index.php';</script>";
    exit();
}

// 2. Logika Konfirmasi Pembayaran
if (isset($_POST['konfirmasi_bayar'])) {
    $id_trx = $trx['id'];
    mysqli_query($conn, "UPDATE transaksi SET status_bayar = 'Lunas' WHERE id = '$id_trx'");
    echo "<script>alert('Pembayaran Berhasil! Status Anda kini LUNAS.'); window.location='laporan.php';</script>";
    exit();
}
?>

<style>
    .payment-option {
        cursor: pointer;
        transition: 0.3s;
        border: 2px solid #f1f5f9;
        border-radius: 25px;
        background: #fff;
    }
    .payment-option:hover {
        border-color: var(--primary);
        transform: translateY(-5px);
    }
    .payment-radio:checked + .payment-option {
        border-color: var(--primary);
        background: rgba(37, 99, 235, 0.05);
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.1);
    }
    .bank-logo { width: 70px; height: 45px; object-fit: contain; margin-right: 20px; }
    .qris-box {
        border: 2px dashed #cbd5e1;
        border-radius: 25px;
        padding: 30px;
        background: #fff;
    }
    .qris-img {
        width: 180px;
        border: 8px solid #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
</style>

<div class="row g-5 mt-3">
    <div class="col-lg-7">
        <div class="mb-5">
            <h1 class="fw-800 display-5 mb-2">Metode Pembayaran</h1>
            <p class="text-muted fs-5">Invoice #TRX-<?= str_pad($trx['id'], 5, '0', STR_PAD_LEFT) ?></p>
        </div>
        
        <form method="POST" id="formPembayaran">
            <div class="row g-4">
                <div class="col-12">
                    <input type="radio" name="metode" id="pay_bca" class="payment-radio d-none" checked>
                    <label for="pay_bca" class="payment-option p-4 d-flex align-items-center shadow-sm">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" class="bank-logo">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Bank Central Asia (BCA)</h5>
                            <small class="text-muted fw-bold">3124 - 10405</small>
                        </div>
                    </label>
                </div>

                <div class="col-12">
                    <input type="radio" name="metode" id="pay_mandiri" class="payment-radio d-none">
                    <label for="pay_mandiri" class="payment-option p-4 d-flex align-items-center shadow-sm">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg" class="bank-logo">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Bank Mandiri</h5>
                            <small class="text-muted fw-bold">123-00-3124-10405</small>
                        </div>
                    </label>
                </div>

                <div class="col-12">
                    <input type="radio" name="metode" id="pay_qris" class="payment-radio d-none">
                    <label for="pay_qris" class="payment-option p-4 d-flex align-items-center shadow-sm">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" class="bank-logo">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">QRIS GPN (Otomatis)</h5>
                            <small class="text-muted fw-bold">Scan via DANA, OVO, atau GoPay</small>
                        </div>
                    </label>
                </div>
            </div>
        </form>

        <div class="mt-5 qris-box text-center shadow-sm">
            <h6 class="fw-bold text-uppercase mb-3 opacity-50">Scan QR Code di Bawah Ini</h6>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=PAYMENT-SURYA-312410405" class="qris-img mb-3">
            <p class="mb-0 fw-bold fs-5 text-dark">SURYA PUTRA DARMA JAYA</p>
            <p class="text-muted small mb-0 text-uppercase">Merchant ID: 312410405</p>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-lg p-5 sticky-top" style="border-radius: 40px; top: 130px; z-index: 100;">
            <h3 class="fw-800 mb-4">Ringkasan Invoice</h3>
            
            <div class="mb-4">
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">Unit Armada</span>
                    <span class="fw-bold"><?= $trx['unit'] ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">Durasi Sewa</span>
                    <span class="fw-bold"><?= $trx['durasi'] ?> Hari</span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">Tanggal Mulai</span>
                    <span class="fw-bold"><?= date('d F Y', strtotime($trx['tgl_sewa'])) ?></span>
                </div>
            </div>

            <div class="p-4 rounded-4 bg-primary bg-opacity-10 text-center mb-4 border border-primary border-opacity-25">
                <p class="small text-primary fw-bold mb-1">TOTAL PEMBAYARAN</p>
                <h1 class="fw-800 text-primary mb-0">Rp <?= number_format($trx['total'], 0, ',', '.') ?></h1>
            </div>

            <button type="submit" form="formPembayaran" name="konfirmasi_bayar" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-800 shadow-lg">
                Konfirmasi Pelunasan <i class="fas fa-check-circle ms-2"></i>
            </button>
            
            <div class="text-center mt-4 border-top pt-4">
                <p class="small text-muted mb-0">Pembayaran aman dengan sistem verifikasi otomatis.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>