<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konversi Nilai</title>
</head>
<body>

    <h2>Form Konversi Nilai</h2>
    
    <form method="POST" action="">
        <label>Masukkan Nilai Angka (0-100):</label><br>
        <input type="number" name="nilai_input" required>
        <button type="submit" name="submit">Konversi</button>
    </form>

    <br><hr>

    <?php
    // Mengecek apakah tombol 'Konversi' sudah diklik
    if (isset($_POST['submit'])) {
        $nilaiAngka = $_POST['nilai_input'];

        // Logika Konversi sesuai gambar sebelumnya
        if ($nilaiAngka >= 90 && $nilaiAngka <= 100) {
            $huruf = "A";
        } elseif ($nilaiAngka >= 80 && $nilaiAngka <= 89) {
            $huruf = "AB";
        } elseif ($nilaiAngka >= 70 && $nilaiAngka <= 79) {
            $huruf = "B";
        } elseif ($nilaiAngka >= 60 && $nilaiAngka <= 69) {
            $huruf = "BC";
        } elseif ($nilaiAngka >= 0 && $nilaiAngka <= 59) {
            $huruf = "C";
        } else {
            $huruf = "Nilai di luar jangkauan!";
        }

        // Menampilkan Hasil
        echo "<h3>Hasil Konversi:</h3>";
        echo "Nilai Angka: <b>$nilaiAngka</b> <br>";
        echo "Nilai Huruf: <b>$huruf</b>";
    }
    ?>

</body>
</html>