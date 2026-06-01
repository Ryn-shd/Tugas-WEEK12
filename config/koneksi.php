<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "week12_login_crud"
);

if(!$conn){
    die("Koneksi gagal".mysqli_connect_error());
}

?>