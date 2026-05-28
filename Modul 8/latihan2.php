<?php
// Variabel dalam PHP
$txt = "Selamat datang !";
$txt2 = "Politeknik Negeri Madiun";
$x = 5;
$y = 10.5;

echo "<p>isi Variable txt adalah: $txt</p>";
echo "<p>isi Variable x adalah: $x</p>";
echo "<p>isi Variable y adalah: $y</p>";

// Menggunakan titik untuk menyambung string
echo "Belajar PHP di " . $txt2 . "<br>";

// Menampilkan hasil penjumlahan dengan baris baru
echo "Hasil $x + $y = " . ($x + $y) . "<br>";

// PHP Konstanta (Gunakan huruf kapital untuk nama konstanta)
define("NAMA_SAYA", "Nama Anda Disini");
echo "<br>Pemilik halaman: " . NAMA_SAYA;
?>