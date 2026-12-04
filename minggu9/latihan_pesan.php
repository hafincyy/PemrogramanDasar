<?php
$menuList = ["Nasi Goreng", "Mie Ayam", "Ayam Geprek", "Bakso"];
$pedasList = ["Tidak pedas", "Sedang", "Pedas"];
$toppingList = ["Telur", "Keju", "Sosis", "Kerupuk"];

$kirim = $_SERVER['REQUEST_METHOD'] === 'POST';
$nama  = trim($_POST['nama'] ?? "");
$menu  = $_POST['menu'] ?? "";
$pedas = $_POST['pedas'] ?? "";
$topping = $_POST['topping'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pemesanan Makanan</title></head>
<body>
<h2>Pemesanan Makanan</h2>
<form method="post" action="">
  Nama pemesan: <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>

  Menu:
  <select name="menu">
    <option value="">-- Pilih --</option>
    <?php foreach ($menuList as $m): ?>
      <option <?= $menu === $m ? "selected" : "" ?>><?= $m ?></option>
    <?php endforeach; ?>
  </select><br><br>

  Tingkat pedas:
  <?php foreach ($pedasList as $p): ?>
    <input type="radio" name="pedas" value="<?= $p ?>" <?= $pedas === $p ? "checked" : "" ?>> <?= $p ?>
  <?php endforeach; ?>
  <br><br>

  Topping:
  <?php foreach ($toppingList as $t): ?>
    <input type="checkbox" name="topping[]" value="<?= $t ?>" <?= in_array($t, $topping, true) ? "checked" : "" ?>> <?= $t ?>
  <?php endforeach; ?>
  <br><br>

  <button type="submit">Pesan</button>
</form>

<?php if ($kirim): ?>
  <h3>Ringkasan Pesanan</h3>
  Nama: <?= htmlspecialchars($nama) ?><br>
  Menu: <?= htmlspecialchars($menu ?: "-") ?><br>
  Pedas: <?= htmlspecialchars($pedas ?: "-") ?><br>
  Topping: <?= count($topping) ? htmlspecialchars(implode(", ", $topping)) : "-" ?><br>
<?php endif; ?>
</body>
</html>
