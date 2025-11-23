<?php
// File: config/database.php

$host = "localhost";
$user = "root";      // Default XAMPP biasanya root
$pass = "";          // Default XAMPP biasanya kosong
$db   = "db_inventaris_mts"; // Sesuai nama database yang kamu buat

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
$base_url = "http://inventaris.test";
// Set timezone agar pencatatan waktu akurat (WIB)
date_default_timezone_set('Asia/Jakarta');
?>
