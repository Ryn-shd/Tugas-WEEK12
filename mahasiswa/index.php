<?php

session_start();

include '../config/koneksi.php';

/** @var mysqli $conn */

$data = mysqli_query(
$conn,
"SELECT * FROM mahasiswa"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Data Mahasiswa</h2>

<?php if($_SESSION['role'] == 'admin') : ?>

<a href="tambah.php" class="btn btn-primary">
Tambah Data
</a>

<?php endif; ?>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nama</th>
<th>NRP</th>
<th>Jurusan</th>
<th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id']; ?></td>
<td><?= $row['nama']; ?></td>
<td><?= $row['nim']; ?></td>
<td><?= $row['jurusan']; ?></td>

<td>

<?php if($_SESSION['role'] == 'admin') : ?>

<a href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm">
Hapus
</a>

<?php endif; ?>

</td>

</tr>

<?php } ?>

</table>

<a href="../dashboard.php"
class="btn btn-secondary">
Kembali
</a>

</div>

</body>
</html>