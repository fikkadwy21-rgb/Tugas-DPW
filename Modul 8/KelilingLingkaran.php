<?php
// 1. Menentukan variabel jari-jari
$jariJari = 15;

// 2. Menghitung keliling menggunakan fungsi M_PI (lebih akurat)
// Rumus: 2 * pi * r
$keliling = 2 * M_PI * $jariJari;

// 3. Menampilkan hasil
echo "<h2>Menghitung Keliling Lingkaran</h2>";
echo "Jari-jari lingkaran: " . $jariJari . " cm<br>";
echo "Rumus: 2 x &pi; x r <br>";
echo "Hasil Keliling: <b>" . number_format($keliling, 2) . " cm</b>";
?>