<?php
session_start();

$host = "localhost";
$user = "root";       
$pass = "";          
$db   = "triptify_db";   

// Buat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
