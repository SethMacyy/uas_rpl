<?php 
include 'config.php'; 
include 'layout_admin.php'; 

// Proteksi Ganda: Hanya Admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// LOGIKA TAMBAH UNIT + UPLOAD FOTO
if (isset($_POST['tambah'])) {
    $merk   = mysqli_real_escape_string($conn, $_POST['merk']);
    $nopol  = mysqli_real_escape_string($conn, $_POST['nopol']);
    $harga  = $_POST['harga'];
    $status = $_POST['status'];
    $stok   = 5; // Default stok 5 sesuai request sebelumnya

    // Pengaturan Upload Gambar
    $nama_file = $_FILES['gambar']['name'];
    $ukuran_file = $_FILES['gambar']['size'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensi_gambar = explode('.', $nama_file);
    $ekstensi_gambar = strtolower(end($ekstensi_gambar));

    // Cek apakah ada gambar yang diupload
    if (!in_array($ekstensi_gambar, $ekstensi_valid)) {
        echo "<script>alert('Format gambar harus JPG, PNG, atau WEBP!');</script>";
    } else {
        // Generate nama file baru agar unik
        $nama_file_baru = uniqid() . '.' . $ekstensi_gambar;
        $tujuan = 'img/' . $nama_file_baru;

        if (move_uploaded_file($tmp_name, $tujuan)) {
            $query = "INSERT INTO kendaraan (nama, jenis, harga, status, gambar, stok) 
                      VALUES ('$merk', '$nopol', '$harga', '$status', '$tujuan', '$stok')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Unit & Foto berhasil ditambahkan!'); window.location='tambah_unit.php';</script>";
            }
        } else {
            echo "<script>alert('Gagal mengunggah gambar!');</script>";
        }
    }
}

// LOGIKA HAPUS UNIT (Termasuk hapus file gambar di folder)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM kendaraan WHERE id = $id"));
    
    // Hapus file fisik di folder img
    if (file_exists($data['gambar'])) {
        unlink($data['gambar']);
    }
    
    mysqli_query($conn, "DELETE FROM kendaraan WHERE id = $id");
    echo "<script>alert('Unit berhasil dihapus!'); window.location='tambah_unit.php';</script>";
}

$armada = mysqli_query($conn, "SELECT * FROM kendaraan ORDER BY id DESC");
?>

<div class="header-section mb-5">
    <span class="badge bg-primary px-3 py-2 rounded-pill mb-2">FLEET MANAGEMENT</span>
    <h1 class="fw-800">Kelola Armada.</h1>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-800 mb-4 text-primary">Unit Baru</h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Merk & Model</label>
                    <input type="text" name="merk" class="form-control rounded-3" placeholder="Toyota Supra" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Detail / Nopol</label>
                    <input type="text" name="nopol" class="form-control rounded-3" placeholder="Mobil / Motor" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Harga / Hari</label>
                    <input type="number" name="harga" class="form-control rounded-3" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Upload Foto</label>
                    <input type="file" name="gambar" class="form-control rounded-3" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Disewa">Disewa</option>
                    </select>
                </div>
                <button type="submit" name="tambah" class="btn btn-dark w-100 rounded-pill py-2 fw-bold">Simpan Unit</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small fw-bold">
                        <tr>
                            <th class="p-4 border-0">FOTO</th>
                            <th class="p-4 border-0">MODEL</th>
                            <th class="p-4 border-0">HARGA</th>
                            <th class="p-4 border-0">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($armada)): ?>
                        <tr>
                            <td class="p-4">
                                <img src="<?= $row['gambar'] ?>" class="rounded-3" width="80" height="50" style="object-fit: cover;">
                            </td>
                            <td class="p-4 fw-bold"><?= $row['nama'] ?></td>
                            <td class="p-4">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td class="p-4">
                                <a href="tambah_unit.php?hapus=<?= $row['id'] ?>" class="text-danger" onclick="return confirm('Hapus unit ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>