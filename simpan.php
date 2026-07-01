<?php
include "koneksi.php";

$judul     = mysqli_real_escape_string($conn,$_POST['judul']);
$penulis   = mysqli_real_escape_string($conn,$_POST['penulis']);
$penerbit  = mysqli_real_escape_string($conn,$_POST['penerbit']);
$tahun     = mysqli_real_escape_string($conn,$_POST['tahun']);
$kategori  = mysqli_real_escape_string($conn,$_POST['kategori']);
$stok      = mysqli_real_escape_string($conn,$_POST['stok']);

$query = mysqli_query($conn,"INSERT INTO buku
(judul,penulis,penerbit,tahun,kategori,stok)
VALUES
('$judul','$penulis','$penerbit','$tahun','$kategori','$stok')");

if($query){

    echo "<script>
    alert('Data berhasil ditambahkan');
    window.location='index.php';
    </script>";

}else{

    echo "<script>
    alert('Data gagal ditambahkan');
    window.history.back();
    </script>";

}
?>