<?php 
include 'koneksi.php';

// =========================
// AMBIL LIST KATEGORI
// =========================
$kategori_query = mysqli_query($koneksi, "SELECT * FROM kategori");

// =========================
// FILTER / SEARCH
// =========================
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";
$search_nama     = isset($_GET['search']) ? $_GET['search'] : "";
$tgl             = isset($_GET['tanggal']) ? $_GET['tanggal'] : "";

// =========================
// PAGINATION
// =========================
$limit = 5; 
$page  = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// =========================
// BUILD WHERE
// =========================
$where = "WHERE 1=1";

if ($filter_kategori != "") {
    $where .= " AND barang.kategori_id = '$filter_kategori'";
}

if ($search_nama != "") {
    $where .= " AND barang.nama LIKE '%$search_nama%'";
}

if ($tgl != "") {
    $where .= " AND barang.tanggal_masuk = '$tgl'";
}

// =========================
// QUERY UTAMA
// =========================
$sql = "
    SELECT barang.*, kategori.nama AS nama_kategori
    FROM barang
    LEFT JOIN kategori ON barang.kategori_id = kategori.id
    $where
    ORDER BY barang.id DESC
    LIMIT $start, $limit
";

$query = mysqli_query($koneksi, $sql);
if (!$query) {
    die("QUERY ERROR: " . mysqli_error($koneksi) . "<br>SQL: " . $sql);
}

// =========================
// TOTAL DATA
// =========================
$total_result = mysqli_query($koneksi, "
    SELECT * FROM barang $where
");
$total_data  = mysqli_num_rows($total_result);
$total_page  = ceil($total_data / $limit);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f5f7fb;
        }
        .header-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .img-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header-box mb-4">
        <h2 class="fw-bold">📦 Manajemen Inventaris Barang</h2>
        <p class="text-secondary mb-0">Kelola data barang inventaris anda dengan mudah dan cepat.</p>
    </div>

    <!-- FORM FILTER -->
    <form method="GET" class="mb-4">
        <div class="row g-2">

            <!-- PENCARIAN -->
            <div class="col-md-4">
                <input type="text" name="search" value="<?= $search_nama ?>" 
                       class="form-control" placeholder="Cari nama barang...">
            </div>

            <!-- KATEGORI -->
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($kategori_query)) { ?>
                        <option value="<?= $k['id'] ?>" 
                            <?= ($filter_kategori == $k['id']) ? 'selected' : '' ?>>
                            <?= $k['nama'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- TANGGAL -->
            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control" value="<?= $tgl ?>">
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>

        </div>

        <div class="mt-2">
            <a href="index.php" class="btn btn-secondary btn-sm">Reset</a>
        </div>
    </form>

    <!-- ACTION -->
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Barang</a>
    <a href="export_csv.php" class="btn btn-success mb-3">📄 Export CSV</a>

    <!-- TABLE -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">ID</th>
                        <th width="10%">Foto</th>
                        <th width="20%">Nama Barang</th>
                        <th width="15%">Kategori</th>
                        <th width="10%">Stok</th>
                        <th width="15%">Harga</th>
                        <th width="15%">Tanggal Masuk</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($d = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?= $d['id'] ?></td>

                        <!-- FOTO BARANG -->
                        <td>
                            <?php if ($d['foto'] != "" && file_exists($d['foto'])) { ?>
                                <img src="<?= $d['foto'] ?>" class="img-thumb">
                            <?php } else { ?>
                                <span class="text-muted">Tidak ada foto</span>
                            <?php } ?>
                        </td>

                        <td class="fw-semibold"><?= $d['nama'] ?></td>
                        <td><span class="badge bg-info text-dark"><?= $d['nama_kategori'] ?></span></td>
                        <td><?= $d['jumlah_stok'] ?></td>
                        <td>Rp<?= number_format($d['harga'], 0, ',', '.') ?></td>
                        <td><?= $d['tanggal_masuk'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
                            <a href="hapus.php?id=<?= $d['id'] ?>" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')" 
                               class="btn btn-danger btn-sm">🗑 Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4 d-flex justify-content-center">
        <ul class="pagination">
            <?php for($i = 1; $i <= $total_page; $i++) { ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                <a class="page-link" 
                   href="?page=<?= $i ?>&kategori=<?= $filter_kategori ?>&search=<?= $search_nama ?>&tanggal=<?= $tgl ?>">
                   <?= $i ?>
                </a>
            </li>
            <?php } ?>
        </ul>
    </div>

</div>

</body>
</html>
