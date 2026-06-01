<?php

session_start();
include 'config/koneksi.php';

/** @var mysqli $conn */

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
$conn,
"SELECT * FROM users
WHERE username='$username'
AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if($data){

    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    header("Location: dashboard.php");
}

else{

    echo "
    <script>
    alert('Login Gagal');
    window.location='login.php';
    </script>
    ";

}

?>