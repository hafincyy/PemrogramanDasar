<?php
$hasil = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a  = (float) $_POST['angka1'];
    $b  = (float) $_POST['angka2'];
    $op = $_POST['operator'];

    switch ($op) {
        case '+': $hasil = $a + $b; break;
        case '-': $hasil = $a - $b; break;
        case '*': $hasil = $a * $b; break;
        case '/':
            $hasil = ($b != 0) ? $a / $b : "Tidak bisa dibagi nol";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kalkulator</title></head>
<body>
<h2>Kalkulator Sederhana</h2>
<form method="post" action="">
  <input type="number" step="any" name="angka1" required>
  <select name="operator">
    <option value="+">+</option>
    <option value="-">-</option>
    <option value="*">*</option>
    <option value="/">/</option>
  </select>
  <input type="number" step="any" name="angka2" required>
  <button type="submit">Hitung</button>
</form>

<?php if ($hasil !== ""): ?>
  <h3>Hasil: <?= htmlspecialchars((string) $hasil) ?></h3>
<?php endif; ?>
</body>
</html>
