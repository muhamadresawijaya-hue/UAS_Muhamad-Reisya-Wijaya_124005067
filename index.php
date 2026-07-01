<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Pencarian
$cari = "";
if (isset($_GET['cari']) && $_GET['cari'] != "") {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);

    $data = mysqli_query($conn, "SELECT * FROM buku
        WHERE judul LIKE '%$cari%'
        OR penulis LIKE '%$cari%'
        OR penerbit LIKE '%$cari%'
        OR kategori LIKE '%$cari%'
        ORDER BY id DESC");
} else {
    $data = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
}

// Statistik
$totalBuku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM buku"));
$totalStok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) AS total FROM buku"));
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistem Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">

<i class="bi bi-book-half"></i>

Sistem Perpustakaan

</a>

<div class="d-flex align-items-center">

<span class="text-white me-3">

<i class="bi bi-person-circle"></i>

<?= $_SESSION['username']; ?>

</span>

<a href="logout.php"
class="btn btn-danger btn-sm"
onclick="return konfirmasiLogout()">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="row mb-4">

<div class="col-md-6">

<div class="card bg-primary text-white">

<div class="card-body">

<h5>Total Buku</h5>

<h2><?= $totalBuku['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card bg-success text-white">

<div class="card-body">

<h5>Total Stok</h5>

<h2><?= $totalStok['total']; ?></h2>

</div>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-header">

<div class="row align-items-center">

<div class="col-md-6">

<h4>

<i class="bi bi-book"></i>

Data Buku

</h4>

</div>

<div class="col-md-6 text-end">

<a href="tambah.php" class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Tambah Buku

</a>

</div>

</div>

</div>

<div class="card-body">

<form method="GET">

<div class="input-group mb-3">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari buku..."
value="<?= htmlspecialchars($cari); ?>">

<button
type="submit"
class="btn btn-primary">

<i class="bi bi-search"></i>

Cari

</button>

<a href="index.php"
class="btn btn-secondary">

Refresh

</a>

</div>

</form>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Stok</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['judul']); ?></td>

<td><?= htmlspecialchars($row['penulis']); ?></td>

<td><?= htmlspecialchars($row['penerbit']); ?></td>

<td><?= $row['tahun']; ?></td>

<td><?= htmlspecialchars($row['kategori']); ?></td>

<td><?= $row['stok']; ?></td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

Edit

</a>

<a href="hapus.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return konfirmasiHapus()">

<i class="bi bi-trash"></i>

Hapus

</a>

</td>

</tr>

<?php } ?>
<?php
if(mysqli_num_rows($data) == 0){
?>

<tr>

<td colspan="8" class="text-center">

Tidak ada data buku.

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<footer class="bg-light border-top mt-5">

<div class="container py-3 text-center">

<p class="mb-1">

© <span id="tahun"></span> Sistem Perpustakaan

</p>

<small class="text-muted">

Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>

</small>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/script.js"></script>

</body>

</html>