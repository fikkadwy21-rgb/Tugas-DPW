<?php
$angka = array(12, 13, 15, 16, 67, 189, 346, 876, 54232, 3256);

foreach ($angka as $nilai) {
    // Jika nilai dibagi 2 sisa 0, maka GENAP
    if ($nilai % 2 == 0) {
        $status = "Genap";
    } else {
        $status = "Ganjil";
    }
    
    echo "Nomor : $nilai $status <br>";
}
?>