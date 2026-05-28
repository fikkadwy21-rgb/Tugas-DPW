<?php

$namaBuah = array("Anggur", "Kiwi", "Durian", "Apel", "Melon", "Kelengkeng");
echo "saya suka " . $namaBuah[0] . ", " . $namaBuah[1] . " dan " . $namaBuah[2] . ".";
echo "<br>";

// tampilkan Mangga (indeks 1)
echo "saya suka " . $namaBuah[1] . "<br>"; 

// tampilkan Jeruk (indeks 2)
echo "saya suka " . $namaBuah[2] . "<br>";

// tampilkan Apel (indeks 3)
echo "saya suka " . $namaBuah[3] . "<br>";

// tampilkan Melon (indeks 4)
echo "saya suka " . $namaBuah[4] . "<br>";

echo "<hr>"; // Garis pembatas

// array dengan spesifik index (Associative Array)
$umur = array("Andi"=>"35 Tahun", "Ben"=>"37 Tahun", "Joe"=>"40 Tahun");
$umur['ahmad']="50 Tahun";

echo "Umur andi adalah " . $umur['andi'] . "<br>";

// tampilkan semua umur menggunakan foreach
foreach ($umur as $nama => $usia) {
    echo "Umur " . $nama . " adalah " . $usia . "<br>";
}

?>