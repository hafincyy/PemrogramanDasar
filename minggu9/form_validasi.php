<?php
function bersihkan($data) {
    return htmlspecialchars(trim($data));
}

$errors = [];
$nama = $email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = bersihkan($_POST['nama'] ?? "");
    $email = bersihkan($_POST['email'] ?? "");

    if (empty($nama)) {
        $errors[] = "Nama wajib diisi.";
    }
    if (empty($email)) {
        $errors[] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Validasi</title></head>
<body>
<h2>Form dengan Validasi</h2>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
  <?php if (!empty($errors)): ?>
    <ul style="color:red">
      <?php foreach ($errors as $e): ?>
        <li><?= $e ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p style="color:green">Data valid! Halo, <?= $nama ?> (<?= $email ?>)</p>
  <?php endif; ?>
<?php endif; ?>

<form method="post" action="">
  Nama: <input type="text" name="nama" value="<?= $nama ?>"><br><br>
  Email: <input type="text" name="email" value="<?= $email ?>"><br><br>
  <button type="submit">Kirim</button>
</form>
</body>
</html>
