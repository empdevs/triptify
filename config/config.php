<?php
session_start();

$host = "sql102.infinityfree.com";
$user = "if0_40364233";       
$pass = "GbAvt6DUgAwEdWh";          
$db   = "if0_40364233_triptify_db";   

// Buat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
