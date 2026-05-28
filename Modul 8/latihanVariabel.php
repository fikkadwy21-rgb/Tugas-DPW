<?php
// 1. Mendefinisikan variabel array yang berisi 7 nama hari
$daftarHari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];

echo "<h2>Daftar Nama Hari:</h2>";

// 2. Menampilkan isi variabel menggunakan perulangan (looping) agar rapi
echo "<ul>";
foreach ($daftarHari as $hari) {
    echo "<li>Nama Hari: <b>$hari</b></li>";
}
echo "</ul>";

// 3. Contoh jika ingin memanggil satu hari spesifik saja melalui indeks variabel
// Ingat: Array dimulai dari angka 0 (0=Senin, 1=Selasa, dst)
echo "<p>Hari pertama dalam seminggu adalah: " . $daftarHari[0] . "</p>";
?>