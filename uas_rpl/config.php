<?php
$host = "localhost";
$user = "root"; // Sesuaikan jika sudah di hosting (biasanya username hosting)
$pass = "";     // Sesuaikan jika sudah di hosting (biasanya password hosting)
$db   = "db_rental";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>