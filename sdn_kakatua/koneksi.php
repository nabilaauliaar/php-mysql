<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "sdn_kakatua"; // ganti sesuai nama database kamu

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
