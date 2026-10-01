<?php
$nilai = 80;
if ($nilai >= 90 && $nilai <= 100) {
    echo "Nilai: " . $nilai . "<br>";
    echo "Grade: A";
} elseif ($nilai >= 80 && $nilai < 90) {
    echo "Nilai: " . $nilai . "<br>";
    echo "Grade: B";
} elseif ($nilai >= 70 && $nilai < 80) {
    echo "Nilai: " . $nilai . "<br>";
    echo "Grade: C";
} elseif ($nilai >= 60 && $nilai < 70) {
    echo "Nilai: " . $nilai . "<br>";
    echo "Grade: D";
} elseif ($nilai >= 0 && $nilai < 60) {
    echo "Nilai: " . $nilai . "<br>";
    echo "Grade: E";
}

if ($nilai >= 75) {
    echo "<br>Status: Lulus";
} else {
    echo "<br>Status: Tidak Lulus";
}