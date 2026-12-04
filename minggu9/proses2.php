<?php
$nama   = $_POST['nama'] ?? "";
$gender = $_POST['gender'] ?? "Tidak dipilih";
$prodi  = $_POST['prodi'] ?? "";
$hobi   = $_POST['hobi'] ?? [];      // array
$setuju = isset($_POST['setuju']);   // true/false

echo "<h2>Data Pendaftaran</h2>";
echo "Nama: " . htmlspecialchars($nama) . "<br>";
echo "Gender: " . htmlspecialchars($gender) . "<br>";
echo "Prodi: " . htmlspecialchars($prodi) . "<br>";

echo "Hobi: ";
if (count($hobi) > 0) {
    echo htmlspecialchars(implode(", ", $hobi));
} else {
    echo "-";
}
echo "<br>";

echo "<ul>";
foreach ($hobi as $h) {
    echo "<li>" . htmlspecialchars($h) . "</li>";
}
echo "</ul>";

echo "Setuju: " . ($setuju ? "Ya" : "Tidak") . "<br>";

echo "<h3>Bukti hobi adalah array:</h3><pre>";
print_r($hobi);
echo "</pre>";
