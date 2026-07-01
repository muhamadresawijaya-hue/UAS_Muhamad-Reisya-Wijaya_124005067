<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah ID dikirim
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Hapus data
$hapus = mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

if ($hapus) {
    echo "
    <script>
        alert('Data berhasil dihapus!');
        window.location='index.php';
    </script>";
} else {
    echo "
    <script>
        alert('Data gagal dihapus!');
        window.location='index.php';
    </script>";
}
?>