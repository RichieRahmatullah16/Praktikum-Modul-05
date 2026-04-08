<?php
require 'koneksi.php';
session_start();
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $_SESSION['logged_in'] = true;
        $_SESSION['nama_user'] = $d['nama'];
        header("Location: FORUM.php");
    } else { echo "Login Salah!"; }
}
?>
<form method="POST">
    <h3>Login Forum</h3>
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit" name="login">Login</button>
</form>