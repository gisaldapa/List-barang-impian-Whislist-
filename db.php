<?php
$host = "localhost";
$user = "root"; // default laragon
$pass = "";     // default laragon biasanya kosong
$db   = "db_wishlist";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>