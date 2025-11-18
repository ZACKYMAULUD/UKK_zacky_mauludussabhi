<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM barang WHERE id=$id"));

if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $kategori_id = $_POST['kategori_id'];
    $stok = $_POST['jumlah_stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal_masuk'];

    $foto = $data['foto']; // default tetap foto lama

    if (!empty($_FILES['foto']['name'])) {

        // Hapus foto lama
        if ($foto != null && file_exists("uploads/" . $foto)) {
            unlink("uploads/" . $foto);
        }

        // Upload foto baru
        $filename = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $filename);

        $foto = $filename;
    }

    $update = "
        UPDATE barang SET 
            nama='$nama',
            kategori_id='$kategori_id',
            jumlah_stok='$stok',
            harga='$harga',
            tanggal_masuk='$tanggal',
            foto='$foto'
        WHERE id=$id
    ";

    mysqli_query($koneksi, $update);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">

    <h3>Edit Barang</h3>

    <form method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control">
                <?php 
                $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                while ($k = mysqli_fetch_assoc($kat)) { ?>
                    <option value="<?= $k['id'] ?>" <?= ($k['id']==$data['kategori_id'])?'selected':'' ?>>
                        <?= $k['nama'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah Stok</label>
            <input type="number" name="jumlah_stok" class="form-control" value="<?= $data['jumlah_stok'] ?>" required min="0">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required min="0">
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" value="<?= $data['tanggal_masuk'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Foto Lama</label><br>
            <?php if ($data['foto']) { ?>
                <img src="uploads/<?= $data['foto'] ?>" width="100">
            <?php } else { ?>
                <small class="text-secondary">Tidak ada foto</small>
            <?php } ?>
        </div>

        <div class="mb-3">
            <label>Ganti Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" name="submit" class="btn btn-warning">Update</button>

    </form>

</div>

</body>
</html>
