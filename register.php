<?php
include 'config/koneksi.php';

/** @var mysqli $conn */

if(isset($_POST['daftar'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query(
        $conn,
        "INSERT INTO users(username,password,role)
        VALUES('$username','$password','user')"
    );

    echo "<script>
    alert('Akun berhasil dibuat');
    window.location='login.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card">
<div class="card-header">
    <h3>Register</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<button name="daftar" class="btn btn-success">
Daftar
</button>

</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>