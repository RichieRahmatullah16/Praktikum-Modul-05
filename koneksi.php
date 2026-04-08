<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "suaradaya_db";

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    // Jika gagal, tampilkan pesan error
    die("Koneksi ke database gagal: " . mysqli_connect_error());
} else {
    // Jika berhasil, tampilkan pesan ini
    echo "Koneksi Berhasil Terhubung ke Database!";
}
?>