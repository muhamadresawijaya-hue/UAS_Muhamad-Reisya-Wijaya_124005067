<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");

if (mysqli_num_rows($data) == 0) {
    header("Location: index.php");
    exit;
}

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">

<i class="bi bi-book-half"></i>

Sistem Perpustakaan

</a>

<a href="index.php" class="btn btn-light">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

</nav>

<div class="container mt-4">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h3 class="mb-0">

<i class="bi bi-pencil-square"></i>

Edit Data Buku

</h3>

</div>

<div class="card-body">

<form action="update.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $row['id']; ?>">

<div class="mb-3">

<label class="form-label">

Judul Buku

</label>

<input
type="text"
name="judul"
class="form-control"
value="<?= $row['judul']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Penulis

</label>

<input
type="text"
name="penulis"
class="form-control"
value="<?= $row['penulis']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Penerbit

</label>

<input
type="text"
name="penerbit"
class="form-control"
value="<?= $row['penerbit']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Tahun Terbit

</label>

<input
type="number"
name="tahun"
class="form-control"
value="<?= $row['tahun']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Kategori

</label>

<input
type="text"
name="kategori"
class="form-control"
value="<?= $row['kategori']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Stok

</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $row['stok']; ?>"
required>

</div>
<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Batal

</a>

<div>

<button
type="reset"
class="btn btn-warning">

<i class="bi bi-arrow-clockwise"></i>

Reset

</button>

<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Update

</button>

</div>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<footer class="bg-white shadow-sm mt-5 py-3">

<div class="container text-center">

<p class="mb-1">

© <span id="tahun"></span> Sistem Perpustakaan

</p>

<p class="text-muted mb-0">

Universitas Halim Sanusi Bandung

</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/script.js"></script>

</body>

</html>