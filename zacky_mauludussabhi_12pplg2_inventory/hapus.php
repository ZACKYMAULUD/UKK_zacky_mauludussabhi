<?php
include "koneksi.php";

$id = $_GET['id'];

// Ambil foto
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto FROM barang WHERE id=$id"));

if ($data['foto'] != null && file_exists("uploads/".$data['foto'])) {
    unlink("uploads/".$data['foto']);
}

mysqli_query($koneksi, "DELETE FROM barang WHERE id=$id");

header("Location: index.php");
exit;
