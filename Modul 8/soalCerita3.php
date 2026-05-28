<?php
// Data siswa dalam array asosiatif multidimensi
$siswa = [
    1 => ["nama" => "Adi",  "poin" => 75],
    2 => ["nama" => "Joni", "poin" => 80],
    3 => ["nama" => "Jihan", "poin" => 65],
    4 => ["nama" => "Aya",  "poin" => 70],
    5 => ["nama" => "Ita",  "poin" => 85],
    6 => ["nama" => "Budi", "poin" => 90],
    7 => ["nama" => "Tini", "poin" => 95],
    8 => ["nama" => "Sari", "poin" => 65]
];

// a) Tampilkan poin siswa dengan nomor urut 5
echo "a) Poin siswa dengan nomor urut 5: " . $siswa[5]["poin"] . "\n\n";

// b) Tampilkan semua nama siswa yang memiliki poin 90
echo "b) Nama siswa dengan poin 90:\n";
$found90 = false;
foreach ($siswa as $no => $data) {
    if ($data["poin"] == 90) {
        echo "- " . $data["nama"] . "\n";
        $found90 = true;
    }
}
if (!$found90) {
    echo "Tidak ada siswa dengan poin 90.\n";
}

echo "\n";

// c) Tampilkan semua nama siswa yang memiliki poin 100 (hasil: tidak ada)
echo "c) Nama siswa dengan poin 100:\n";
$found100 = false;
foreach ($siswa as $no => $data) {
    if ($data["poin"] == 100) {
        echo "- " . $data["nama"] . "\n";
        $found100 = true;
    }
}
if (!$found100) {
    echo "Tidak ada siswa dengan poin 100.\n";
}
?>