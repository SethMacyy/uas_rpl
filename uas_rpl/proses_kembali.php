<?php
include 'config.php';
session_start();

// Proteksi: Harus login dulu
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    // Ambil ID dan bersihkan dari input jahat
    $id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Cari dulu nama unitnya buat balikin stok sebelum datanya DIBANTAI (Dihapus)
    $query_cari = mysqli_query($conn, "SELECT unit FROM transaksi WHERE id = '$id_transaksi'");
    $data_transaksi = mysqli_fetch_assoc($query_cari);

    if ($data_transaksi) {
        $nama_unit = $data_transaksi['unit'];

        // 2. KEMBALIKAN STOK (+1) ke tabel kendaraan agar bisa disewa lagi
        mysqli_query($conn, "UPDATE kendaraan SET stok = stok + 1 WHERE nama = '$nama_unit'");

        // 3. HAPUS PERMANEN dari tabel transaksi
        // Perintah DELETE ini yang bikin data hilang dari Riwayat & Pengembalian
        $hapus = mysqli_query($conn, "DELETE FROM transaksi WHERE id = '$id_transaksi'");

        if ($hapus) {
            echo "<script>
                    alert('Unit $nama_unit Berhasil Dikembalikan & Data Dihapus!');
                    window.location='pengembalian.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data transaksi.');
                    window.location='pengembalian.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Data Transaksi Tidak Ditemukan!');
                window.location='pengembalian.php';
              </script>";
    }
} else {
    header("Location: pengembalian.php");
    exit();
}
?>