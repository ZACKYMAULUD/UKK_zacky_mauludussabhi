<?php 
include 'koneksi.php';

if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $kategori_id = $_POST['kategori_id'];
    $stok = $_POST['jumlah_stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal_masuk'];

    // ============ Upload Foto ============
    $foto = null;

    if (!empty($_FILES['foto']['name'])) {

        $filename = time() . "_" . $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "uploads/" . $filename);

        $foto = $filename;
    }

    $query = "INSERT INTO barang (nama, kategori_id, jumlah_stok, harga, tanggal_masuk, foto)
              VALUES ('$nama', '$kategori_id', '$stok', '$harga', '$tanggal', '$foto')";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">

    <h3>Tambah Barang</h3>

    <form method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <?php 
                $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                while ($k = mysqli_fetch_assoc($kat)) { ?>
                    <option value="<?= $k['id'] ?>"><?= $k['nama'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah Stok</label>
            <input type="number" name="jumlah_stok" class="form-control" required min="0">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required min="0">
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Upload Foto (Opsional)</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>

    </form>

</div>

</body>
</html>
