<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (isset($_POST['update'])) {
    $id     = (int) $_POST['id'];
    $nis    = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas  = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "UPDATE siswa SET nis='$nis', nama='$nama', kelas='$kelas', alamat='$alamat' WHERE id=$id";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah: " . mysqli_error($koneksi);
    }
}

$hasil = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id");
$row   = mysqli_fetch_assoc($hasil);

if (!$row) {
    die("Data siswa tidak ditemukan. <a href='index.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Data Siswa</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>NIS</label>
        <input type="text" name="nis" maxlength="10" value="<?= htmlspecialchars($row['nis']) ?>" required>

        <label>Nama</label>
        <input type="text" name="nama" maxlength="50" value="<?= htmlspecialchars($row['nama']) ?>" required>

        <label>Kelas</label>
        <input type="text" name="kelas" maxlength="10" value="<?= htmlspecialchars($row['kelas']) ?>" required>

        <label>Alamat</label>
        <textarea name="alamat" rows="3" required><?= htmlspecialchars($row['alamat']) ?></textarea>

        <button type="submit" name="update" class="btn btn-edit">Update</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
</body>
</html>
