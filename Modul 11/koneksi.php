<?php
// Konfigurasi koneksi database
// Menggunakan 127.0.0.1 (localhost) untuk MySQL di XAMPP
$host   = "127.0.0.1";
$user   = "root";
$paswd  = ""; // Password default XAMPP kosong
$name   = "tugasdpw";
$port   = 3306; // Port default MySQL

// Proses pembuatan koneksi
$link = mysqli_connect($host, $user, $paswd, $name, $port);

// Periksa koneksi
if (!$link) {
    die("Koneksi dengan database gagal: " . mysqli_connect_error());
}

// PENTING: Mengatur karakter	set ke utf8mb4 
// Agar data teks (termasuk汉字 dan Aksara)	tidak corrupt
if (!mysqli_set_charset($link, "utf8mb4")) {
    printf("Error loading character set utf8mb4: %s\n", mysqli_error($link));
    exit();
}
?>