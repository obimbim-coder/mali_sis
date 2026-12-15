<?php
include "koneksi.php";

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : "";
$sql  = "SELECT * FROM siswa_tb WHERE nama LIKE '%$cari%' ORDER BY id DESC";
$data = mysqli_query($koneksi, $sql); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Data Siswa Sekolah</h2>

    <div class="bar">
        <a href="tambah.php" class="btn btn-tambah">+ Tambah Siswa</a>
        <form method="get" class="cari">
            <input type="text" name="cari" placeholder="Cari nama..." value="<?= htmlspecialchars($cari) ?>">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        if (mysqli_num_rows($data) > 0) {
            while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nis']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['kelas']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-hapus"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
        <?php }
        } else {
            echo "<tr><td colspan='6' class='kosong'>Data tidak ditemukan.</td></tr>";
        } ?>
    </table>
</div>
</body>
</html>
