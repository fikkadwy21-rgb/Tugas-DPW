<?php
// data kelas dengan array 2 dimensi
$array = array(
    "1C" => array("udin", "ismail", "adi"),
    "1D" => array("lukman", "fajri", "mahmud")
);

// menampilkan data array secara keseluruhan
print_r($array);
echo "<br>";

// menampilkan kelas 1C (Catatan: di gambar tertulis 1D tapi komennya 1C, sesuaikan kunci array-nya)
print_r($array['1C']);
echo "<br>";

// menampilkan kelas 1d dengan index 0 (lukman)
echo $array['1D'][0]; 
echo "<br>";

// tampilkan fajri
echo $array['1D'][1];
echo "<br>";

// tampilkan adi
echo $array['1C'][2];
?>