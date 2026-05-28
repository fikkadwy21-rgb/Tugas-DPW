<?php
// Modul 9 - Soal 9: Array dengan index nama leopard gecko, jenis kelamin, dan umur

$data = array(
    array("nama" => "Normal", "jenis_kelamin" => "jantan", "umur" => 1),
    array("nama" => "High Yellow", "jenis_kelamin" => "betina", "umur" => 2),
    array("nama" => "Tangerine", "jenis_kelamin" => "jantan", "umur" => 1),
    array("nama" => "Albino", "jenis_kelamin" => "betina", "umur" => 2),
    array("nama" => "Mack Snow", "jenis_kelamin" => "jantan", "umur" => 1),
    array("nama" => "Rainer", "jenis_kelamin" => "betina", "umur" => 2),
    array("nama" => "Murphy Patternless", "jenis_kelamin" => "jantan", "umur" => 1),
    array("nama" => "Blizzard", "jenis_kelamin" => "betina", "umur" => 2),
    array("nama" => "Stripe", "jenis_kelamin" => "jantan", "umur" => 1),
    array("nama" => "Giant", "jenis_kelamin" => "betina", "umur" => 2),
    array("nama" => "Dwarf", "jenis_kelamin" => "jantan", "umur" => 1),
    array("nama" => "Super Hypo", "jenis_kelamin" => "betina", "umur" => 2),
    array("nama" => "Bell Albino", "jenis_kelamin" => "jantan", "umur" => 1),
    array("nama" => "Enigma", "jenis_kelamin" => "betina", "umur" => 2),
    array("nama" => "Raptor", "jenis_kelamin" => "jantan", "umur" => 1)
);

// Konversi ke JSON
$json = json_encode($data, JSON_PRETTY_PRINT);

echo "<h2>Data Leopard Gecko</h2>";
echo "<h3>Data dalam format Array:</h3>";
echo "<pre>";
print_r($data);
echo "</pre>";

echo "<h3>Data dalam format JSON:</h3>";
echo "<pre>";
echo $json;
echo "</pre>";
?>