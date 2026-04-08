<?php
require 'koneksi.php';
session_start();

if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }

// LOGIKA CRUD (Hanya jalan jika tombol 'simpan' diklik)
if (isset($_POST['simpan'])) {
    $id = $_POST['id_edit'];
    $nama = $_SESSION['nama_user'];
    $isi = mysqli_real_escape_string($conn, $_POST['isi_post']);
    $foto = $_POST['foto_lama'];

    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
    }

    if (empty($id)) {
        mysqli_query($conn, "INSERT INTO posts (nama_user, isi_post, foto, waktu) VALUES ('$nama', '$isi', '$foto', NOW())");
    } else {
        mysqli_query($conn, "UPDATE posts SET isi_post='$isi', foto='$foto' WHERE id='$id'");
    }
    header("Location: forum.php");
    exit();
}

// LOGIKA HAPUS
if (isset($_GET['hapus'])) {
    $id_h = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM posts WHERE id='$id_h'");
    header("Location: forum.php");
    exit();
}

$ambil = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>

<h3>Forum Suaradaya</h3>
<p>User: <?= $_SESSION['nama_user']; ?> | <a href="logout.php">Logout</a></p>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_edit" id="id_edit">
    <input type="hidden" name="foto_lama" id="foto_lama">
    <textarea name="isi_post" id="isi_text" required></textarea><br>
    Upload: <input type="file" name="foto"><br>
    <button type="submit" name="simpan">Simpan Postingan</button>
</form>

<hr>

<?php while ($r = mysqli_fetch_assoc($ambil)): ?>
    <div style="border-bottom: 1px solid #000; padding: 5px;">
        <b><?= $r['nama_user']; ?></b> (<?= $r['waktu']; ?>)<br>
        <?= $r['isi_post']; ?><br>
        <?php if($r['foto']): ?>
            <img src="uploads/<?= $r['foto']; ?>" width="100"><br>
        <?php endif; ?>
        <button onclick="edit('<?= $r['id']; ?>', '<?= addslashes($r['isi_post']); ?>', '<?= $r['foto']; ?>')">Edit</button>
        <a href="?hapus=<?= $r['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </div>
<?php endwhile; ?>

<script>
function edit(id, isi, foto) {
    document.getElementById('id_edit').value = id;
    document.getElementById('isi_text').value = isi;
    document.getElementById('foto_lama').value = foto;
}
</script>