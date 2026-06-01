<?php

session_start();

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

include '../config/koneksi.php';

/** @var mysqli $conn */

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM mahasiswa
WHERE id='$id'"
)
);

if(isset($_POST['update'])){

mysqli_query(
$conn,
"UPDATE mahasiswa SET

nama='$_POST[nama]',
nim='$_POST[nim]',
jurusan='$_POST[jurusan]'

WHERE id='$id'"
);

header("Location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Mahasiswa</h2>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text"
name="nama"
class="form-control"
value="<?= $data['nama']; ?>">
</div>

<div class="mb-3">
<label>NIM</label>
<input type="text"
name="nim"
class="form-control"
value="<?= $data['nim']; ?>">
</div>

<div class="mb-3">
<label>Jurusan</label>
<input type="text"
name="jurusan"
class="form-control"
value="<?= $data['jurusan']; ?>">
</div>

<button
name="update"
class="btn btn-warning">
Update
</button>

</form>

</div>

</body>
</html>