<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah data dikirim
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit;
}

$id        = (int)$_POST['id'];
$judul     = mysqli_real_escape_string($conn, $_POST['judul']);
$penulis   = mysqli_real_escape_string($conn, $_POST['penulis']);
$penerbit  = mysqli_real_escape_string($conn, $_POST['penerbit']);
$tahun     = mysqli_real_escape_string($conn, $_POST['tahun']);
$kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
$stok      = mysqli_real_escape_string($conn, $_POST['stok']);

$query = mysqli_query($conn, "UPDATE buku SET
    judul='$judul',
    penulis='$penulis',
    penerbit='$penerbit',
    tahun='$tahun',
    kategori='$kategori',
    stok='$stok'
    WHERE id='$id'");

if ($query) {

    echo "<script>
        alert('Data buku berhasil diperbarui!');
        window.location='index.php';
    </script>";

} else {

    echo "<script>
        alert('Gagal memperbarui data!');
        window.location='edit.php?id=$id';
    </script>";

}
?>