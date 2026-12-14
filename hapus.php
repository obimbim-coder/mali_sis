<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($koneksi, "DELETE FROM siswa WHERE id=$id");
}

header("Location: index.php");
exit;
