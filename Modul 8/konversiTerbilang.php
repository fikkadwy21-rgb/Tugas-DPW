<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konversi Terbilang</title>
</head>
<body>

    <h2>Form Konversi Angka ke Terbilang</h2>
    
    <form method="POST" action="">
        <label>Masukkan Angka (1-9):</label><br>
        <input type="number" name="angka_input" min="1" max="9" required>
        <button type="submit" name="submit">Konversi Sekarang</button>
    </form>

    <br><hr>

    <?php
    // Cek apakah tombol sudah diklik
    if (isset($_POST['submit'])) {
        $angka = $_POST['angka_input'];
        $hasil = "";

        // Logika Switch untuk menentukan teks terbilang
        switch ($angka) {
            case 1: $hasil = "satu"; break;
            case 2: $hasil = "dua"; break;
            case 3: $hasil = "tiga"; break;
            case 4: $hasil = "empat"; break;
            case 5: $hasil = "lima"; break;
            case 6: $hasil = "enam"; break;
            case 7: $hasil = "tujuh"; break;
            case 8: $hasil = "delapan"; break;
            case 9: $hasil = "sembilan"; break;
            default: $hasil = "Angka tidak valid!"; break;
        }

        // Menampilkan Output
        echo "<h3>Hasil Output:</h3>";
        echo "Angka yang diinput: <b>$angka</b> <br>";
        echo "Terbilang: <span style='color:blue; font-weight:bold;'>$hasil</span>";
    }
    ?>

</body>
</html>