<?php

echo "<h2>Bagian A — Tabel Perkalian</h2>";
$angka = 4; 

for ($i = 1; $i <= 10; $i++) {
    $hasil = $angka * $i;
    echo "$angka x $i = $hasil <br>";
}

echo "<h2>Bagian B — Deret Angka</h2>";

echo "<h3>1. Deret 1 sampai 10 (menggunakan while)</h3>";
$j = 1;
while ($j <= 10) {
    $jenis = ($j % 2 == 0) ? "Genap" : "Ganjil";
    echo "$j = $jenis <br>";
    $j++;
}

echo "<h3>2. Deret 10 sampai 1 (menggunakan do...while)</h3>";
$k = 10;
do {
    $jenis = ($k % 2 == 0) ? "Genap" : "Ganjil";
    echo "$k = $jenis <br>";
    $k--;
} while ($k >= 1);

echo "<h2>Bonus — Pola Bintang</h2>";
for ($row = 1; $row <= 5; $row++) {
    for ($col = 1; $col <= $row; $col++) {
        echo "*";
    }
    echo "<br>";
}

?>
