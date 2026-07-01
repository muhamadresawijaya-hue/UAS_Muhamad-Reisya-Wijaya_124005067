<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Buku</title>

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

<div class="card-header bg-success text-white">

<h3 class="mb-0">

<i class="bi bi-plus-circle"></i>

Tambah Data Buku

</h3>

</div>

<div class="card-body">

<form action="simpan.php" method="POST">

<div class="mb-3">

<label class="form-label">

Judul Buku

</label>

<input
type="text"
name="judul"
class="form-control"
placeholder="Masukkan Judul Buku"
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
placeholder="Masukkan Nama Penulis"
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
placeholder="Masukkan Nama Penerbit"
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
placeholder="Contoh : 2025"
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
placeholder="Contoh : Novel"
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
placeholder="Jumlah Buku"
required>

</div>
<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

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

Simpan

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