<?php

session_start();

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

include '../config/koneksi.php';

/** @var mysqli $conn */

if(isset($_POST['simpan'])){

mysqli_query(
$conn,
"INSERT INTO mahasiswa
(nama,nim,jurusan)
VALUES
(
'$_POST[nama]',
'$_POST[nim]',
'$_POST[jurusan]'
)"
);

header("Location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Tambah Mahasiswa</h2>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text"
name="nama"
class="form-control">
</div>

<div class="mb-3">
<label>NIM</label>
<input type="text"
name="nim"
class="form-control">
</div>

<div class="mb-3">
<label>Jurusan</label>
<input type="text"
name="jurusan"
class="form-control">
</div>

<button
name="simpan"
class="btn btn-primary">
Simpan
</button>

</form>

</div>

</body>
</html>