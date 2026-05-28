<?php
$x = 5;
$y = 10;

// Arithmetic operators
// Gunakan kurung () pada operasi matematika agar tidak bentrok dengan titik (.)
echo "Penambahan " . ($x + $y) . "<br>";
echo "Pengurangan " . ($x - $y) . "<br>";
echo "Perkalian " . ($x * $y) . "<br>";
echo "Pembagian " . ($x / $y) . "<br>";
echo "Modulus " . ($x % $y) . "<br>";
echo "Exponensial " . ($x ** $y) . "<br>";
echo "<br>";

// Assignment operators
$x += 2; // $x jadi 7
$y *= 2; // $y jadi 20
echo "Penambahan x = " . $x . "<br>";
echo "Perkalian y = " . $y . "<br>";
echo "<br>";

// Increment/Decrement operators
echo "Isi ++x = " . ++$x . "<br>"; // Ditambah dulu baru tampil (7+1 = 8)
echo "Isi x++ = " . $x++ . "<br>"; // Tampil dulu (8) baru ditambah (jadi 9)
echo "Isi x = " . $x . "<br>";     // Sekarang x adalah 9
echo "<br>";

echo "Isi --y = " . --$y . "<br>"; // Dikurang dulu baru tampil (20-1 = 19)
echo "Isi y-- = " . $y-- . "<br>"; // Tampil dulu (19) baru dikurang (jadi 18)
echo "Isi y = " . $y . "<br>";     // Sekarang y adalah 18
echo "<br>";

// Conditional assignment operators
$user = "Andi darmawan";
// Ternary operator: (kondisi) ? true : false
$status = (empty($user)) ? "Kosong" : "Ada isi";
echo "Status: " . $status . "<br>";

// Null coalescing operator (??)
// Jika $color tidak ada, gunakan "red"
$color = $color ?? "red";
echo "Warna: " . $color . "<br>";
?>
// Pre-increment (++$x)
Kamu mengambil satu permen dari kantong, memasukkannya ke tanganmu, lalu memberikannya ke temanmu. Temanmu melihat kamu sudah punya satu permen tambahan.

Logika: $x = $x + 1; kemudian tampilkan $x;

2. Post-increment ($x++)
Kamu memberikan permen yang sudah ada di tanganmu ke temanmu. Setelah temanmu pergi, baru kamu mengambil satu permen lagi dari kantong untuk dirimu sendiri. Temanmu hanya melihat jumlah permen yang lama.

Logika: tampilkan $x; kemudian $x = $x + 1;