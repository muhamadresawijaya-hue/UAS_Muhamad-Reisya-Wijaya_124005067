<?php
session_start();
include "koneksi.php";

// Jika sudah login
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");

    if (!$query) {
        die("Query Error : " . mysqli_error($conn));
    }

    if (mysqli_num_rows($query) > 0) {

        $user = mysqli_fetch_assoc($query);

        if ($password == $user['password']) {

            $_SESSION['login'] = true;
            $_SESSION['id_admin'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            exit;

        } else {

            $error = "Password salah!";

        }

    } else {

        $error = "Username tidak ditemukan!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:linear-gradient(135deg,#0d6efd,#4e73df);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial, Helvetica, sans-serif;
}

.card-login{
    width:420px;
    border:none;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.25);
}

.logo{
    font-size:70px;
    color:#0d6efd;
}

</style>

</head>

<body>

<div class="card card-login">

<div class="card-body p-4">

<div class="text-center mb-4">

<div class="logo">

<i class="bi bi-book-half"></i>

</div>

<h3>Sistem Perpustakaan</h3>

<p class="text-muted">

Silakan Login

</p>

</div>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="d-grid">

<button
type="submit"
name="login"
class="btn btn-primary">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</div>

</form>

<hr>

<div class="text-center text-muted">

© <?php echo date("Y"); ?> Sistem Perpustakaan

</div>

</div>

</div>

</body>

</html>