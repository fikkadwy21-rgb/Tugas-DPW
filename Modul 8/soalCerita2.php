<?php
/**
 * Nama File: soal2.php
 * Deskripsi: Menghitung rincian pecahan uang Ani
 */

$jumlahUang = 1387500;
echo "<h3>Rincian Pecahan Uang Ani</h3>";
echo "Jumlah penarikan: Rp " . number_format($jumlahUang, 0, ',', '.') . "<br><br>";

// Daftar pecahan uang yang tersedia (diurutkan dari yang terbesar)
$pecahan = array(100000, 50000, 20000, 10000, 5000, 2000, 500);

$sisa = $jumlahUang;

foreach ($pecahan as $nilai) {
    // Menghitung berapa banyak lembar/koin untuk pecahan tersebut
    $jumlahLembar = floor($sisa / $nilai);
    
    // Menghitung sisa uang setelah diambil pecahan tersebut
    $sisa = $sisa % $nilai;
    
    // Hanya menampilkan pecahan yang memiliki jumlah (lebih dari 0)
    if ($jumlahLembar > 0) {
        echo "Pecahan Rp " . number_format($nilai, 0, ',', '.') . " : " . $jumlahLembar . " lembar/koin<br>";
    }
}

// Menampilkan jika ada sisa uang yang tidak bisa dipecahkan (jika ada)
if ($sisa > 0) {
    echo "<br>Sisa uang yang tidak terproses: Rp " . number_format($sisa, 0, ',', '.');
}
?>