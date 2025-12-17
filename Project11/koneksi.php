<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "universitas"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

// cek lkoneksi
if (!$koneksi) {
    die("Koneksi gagal :" . mysqli_connect_error());
}
