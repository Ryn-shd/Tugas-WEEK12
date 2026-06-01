<?php

session_start();

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit;
}

include '../config/koneksi.php';

/** @var mysqli $conn */

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM mahasiswa
WHERE id='$id'"
);

header("Location:index.php");

?>