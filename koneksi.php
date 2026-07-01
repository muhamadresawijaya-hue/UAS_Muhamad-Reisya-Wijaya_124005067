<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_perpustakaan";

// Membuat koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi Database Gagal : " . mysqli_connect_error());
}

// Zona waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

?>