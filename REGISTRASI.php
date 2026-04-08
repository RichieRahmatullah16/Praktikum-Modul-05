<?php
require 'koneksi.php';
if (isset($_POST['daftar'])) {
    $u = $_POST['username'];
    $p = $_POST['password']; 
    $n = $_POST['nama'];
    mysqli_query($conn, "INSERT INTO users (username, password, nama) VALUES ('$u', '$p', '$n')");
    echo "Daftar berhasil! <a href='LOGIN.php'>Login di sini</a>";
}
?>
<form method="POST">
    <h3>Registrasi User</h3>
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    Nama Lengkap: <input type="text" name="nama"><br>
    <button type="submit" name="daftar">Daftar</button>
</form>