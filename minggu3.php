<?php
$Tugas = 80;
$UTS = 80;
$UAS = 80;

$nilaiAkhir = ($Tugas * 0.3) + ($UTS * 0.3) + ($UAS * 0.4);
if ($nilaiAkhir >= 75) {
    echo "Nilai Akhir: " . $nilaiAkhir . "<br>";
    echo "Lulus";
} else {
    echo "Nilai Akhir: " . $nilaiAkhir . "<br>";
    echo "Tidak Lulus";
}