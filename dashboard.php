<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
Selamat Datang,
<?= $_SESSION['username']; ?>
</h2>

<p>
Role:
<?= $_SESSION['role']; ?>
</p>

<hr>

<a href="mahasiswa/index.php"
class="btn btn-success">
Kelola Mahasiswa
</a>

<a href="logout.php"
class="btn btn-danger">
Logout
</a>

</div>

</body>
</html>