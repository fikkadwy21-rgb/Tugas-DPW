<?php
/**
 * Nama File: soal1.php
 * Deskripsi: Menghitung Gaji Bersih Obi
 */

// 1. Inisialisasi Data
$gajiPokok = 3250000;
$tunjanganJabatan = 1200000;
$pajakPersen = 0.10; // 10% diubah menjadi desimal

// 2. Hitung Gaji Kotor
$gajiKotor = $gajiPokok + $tunjanganJabatan;

// 3. Hitung Potongan Pajak
$potonganPajak = $gajiKotor * $pajakPersen;

// 4. Hitung Gaji Bersih
$gajiBersih = $gajiKotor - $potonganPajak;

// 5. Tampilkan Hasil
echo "<h3>Rincian Gaji Bulanan Obi</h3>";
echo "Gaji Pokok: Rp " . number_format($gajiPokok, 0, ',', '.') . "<br>";
echo "Tunjangan Jabatan: Rp " . number_format($tunjanganJabatan, 0, ',', '.') . "<br>";
echo "--------------------------------------- + <br>";
echo "Gaji Kotor: Rp " . number_format($gajiKotor, 0, ',', '.') . "<br>";
echo "Potongan Pajak (10%): Rp " . number_format($potonganPajak, 0, ',', '.') . "<br>";
echo "--------------------------------------- - <br>";
echo "<b>Gaji Bersih yang diterima: Rp " . number_format($gajiBersih, 0, ',', '.') . "</b>";
?>