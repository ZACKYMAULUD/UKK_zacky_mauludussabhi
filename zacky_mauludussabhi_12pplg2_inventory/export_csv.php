<?php
include 'koneksi.php';

// SET HEADER UNTUK DOWNLOAD CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data_barang.csv');

// OPEN OUTPUT STREAM
$output = fopen('php://output', 'w');

// HEADER CSV (NAMA KOLOM)
fputcsv($output, ['ID', 'Nama Barang', 'Kategori', 'Stok', 'Harga', 'Tanggal Masuk']);

// QUERY DATA
$sql = "
    SELECT barang.*, kategori.nama AS nama_kategori
    FROM barang
    LEFT JOIN kategori ON barang.kategori_id = kategori.id
    ORDER BY barang.id DESC
";
$query = mysqli_query($koneksi, $sql);

// TULIS DATA KE CSV
while ($row = mysqli_fetch_assoc($query)) {
    fputcsv($output, [
        $row['id'],
        $row['nama'],
        $row['nama_kategori'],
        $row['jumlah_stok'],
        $row['harga'],
        $row['tanggal_masuk']
    ]);
}

fclose($output);
exit;
?>
