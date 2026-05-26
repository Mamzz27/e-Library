<?php
$host = "localhost";
$user = "root";
$pass = ""; // Sesuaikan dengan password mysql kamu
$db   = "e_library_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Memulai session untuk login
session_start();
?>
