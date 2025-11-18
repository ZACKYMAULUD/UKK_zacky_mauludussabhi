<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "zacky_mauludussabhi_12pplg2_inventory"
);

if(!$koneksi){
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
