<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nis    = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas  = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "INSERT INTO siswa (nis, nama, kelas, alamat) VALUES ('$nis', '$nama', '$kelas', '$alamat')";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Data Siswa</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <label>NIS</label>
        <input type="text" name="nis" maxlength="10" required>

        <label>Nama</label>
        <input type="text" name="nama" maxlength="50" required>

        <label>Kelas</label>
        <input type="text" name="kelas" maxlength="10" placeholder="Contoh: XI RPL 1" required>

        <label>Alamat</label>
        <textarea name="alamat" rows="3" required></textarea>

        <button type="submit" name="simpan" class="btn btn-tambah">Simpan</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
</body>
</html>
