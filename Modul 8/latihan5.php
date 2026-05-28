<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Div dan Span</title>
    <link rel="icon" type="img/png" href="gambar/icon.png" sizes="16x16" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Belajar PHP">
    <meta name="keywords" content="tulis nim anda disini">
    <meta name="author" content="tulis nama anda disini">
</head>
<body>

<h1>Halaman PHP saya</h1>

<?php
    // ini komentar satu baris
    # ini juga komentar satu baris
    echo "Hallo ini halaman dengan menggunakan bahasa PHP!<br><br>";

    /*
       ini komentar dengan
       banyak baris
    */

    // --- Bagian Variabel ---
    $txt = "Selamat datang !";
    $txt2 = "Politeknik Negeri Madiun";
    $x = 5;
    $y = 10.5;

    echo "<p>isi Variable txt adalah: $txt</p>";
    echo "<p>isi Variable x adalah: $x</p>";
    echo "<p>isi Variable y adalah: $y</p>";
    echo "Belajar PHP di " . $txt2 . "<br>";
    echo "Hasil $x + $y = " . ($x + $y) . "<br>";

    // --- Bagian Konstanta ---
    define("nama_konstanta", "Fikka Dwy Ayu Nur Mutoharoh"); 
    echo "<br>Pemilik halaman: " . nama_konstanta . "<br><br>";

    // --- Bagian Switch Warna ---
    $warna = "merah";
    
    switch ($warna) {
        case "merah":
            echo "warna adalah merah";
            break;
        case "kuning":
            echo "warna adalah kuning";
            break;
        case "hijau":
            echo "Warna adalah hijau";
            break;
        default:
            echo "warna tidak dikenal!";
    }
    
    echo "<br>";
?>

</body>
</html>