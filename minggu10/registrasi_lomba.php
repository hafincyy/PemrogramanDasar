<?php
/**
 * Formulir Registrasi Lomba Coding
 * Validasi server-side dengan PHP
 */

// --- Whitelist ---
$kategori_whitelist = ['Web Development', 'Mobile App', 'Data Science', 'Cyber Security', 'Game Development'];
$peserta_whitelist  = ['Individu', 'Tim'];

// --- Inisialisasi ---
$errors  = [];
$success = false;
$data    = [
    'nama'     => '',
    'email'    => '',
    'no_hp'    => '',
    'umur'     => '',
    'github'   => '',
    'kategori' => '',
    'peserta'  => '',
];

// --- Proses Form ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil input (trim spasi)
    foreach ($data as $key => &$val) {
        $val = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }
    unset($val);

    // 1. Nama — wajib, 3-50 karakter
    if ($data['nama'] === '') {
        $errors['nama'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($data['nama']) < 3 || mb_strlen($data['nama']) > 50) {
        $errors['nama'] = 'Nama harus antara 3 sampai 50 karakter.';
    }

    // 2. Email — wajib, format valid
    if ($data['email'] === '') {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    // 3. Nomor HP — wajib, validasi REGEXP (format Indonesia: 08xx / +628xx, 10-15 digit)
    if ($data['no_hp'] === '') {
        $errors['no_hp'] = 'Nomor HP wajib diisi.';
    } elseif (!preg_match('/^(\+62|62|0)8[1-9][0-9]{7,11}$/', $data['no_hp'])) {
        $errors['no_hp'] = 'Nomor HP tidak valid. Gunakan format 08xx atau +628xx (10-15 digit).';
    }

    // 4. Umur — wajib, rentang 17-19 tahun
    if ($data['umur'] === '') {
        $errors['umur'] = 'Umur wajib diisi.';
    } elseif (!ctype_digit($data['umur'])) {
        $errors['umur'] = 'Umur harus berupa angka.';
    } else {
        $umur_int = (int) $data['umur'];
        if ($umur_int < 17 || $umur_int > 19) {
            $errors['umur'] = '⚠️ Umur harus dalam rentang 17–19 tahun. Pendaftaran tidak dapat disimpan.';
        }
    }

    // 5. URL GitHub — opsional, tapi kalau diisi harus URL valid
    if ($data['github'] !== '') {
        if (!filter_var($data['github'], FILTER_VALIDATE_URL)) {
            $errors['github'] = 'URL GitHub tidak valid. Masukkan URL lengkap (https://...).';
        }
    }

    // 6. Kategori — wajib, harus ada di whitelist
    if ($data['kategori'] === '') {
        $errors['kategori'] = 'Kategori wajib dipilih.';
    } elseif (!in_array($data['kategori'], $kategori_whitelist, true)) {
        $errors['kategori'] = 'Kategori yang dipilih tidak valid.';
    }

    // 7. Peserta — wajib, harus ada di whitelist
    if ($data['peserta'] === '') {
        $errors['peserta'] = 'Jenis peserta wajib dipilih.';
    } elseif (!in_array($data['peserta'], $peserta_whitelist, true)) {
        $errors['peserta'] = 'Jenis peserta yang dipilih tidak valid.';
    }

    // Jika tidak ada error → sukses
    if (empty($errors)) {
        $success = true;
    }
}

// Helper: aman tampilkan value
function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Lomba Coding</title>
    <style>
        /* ===== Reset & Base ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            color: #e0e0e0;
        }

        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 560px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
        }

        h1 {
            text-align: center;
            font-size: 1.7rem;
            margin-bottom: .3rem;
            background: linear-gradient(90deg, #00d2ff, #7b2ff7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            text-align: center;
            font-size: .9rem;
            color: #aaa;
            margin-bottom: 2rem;
        }

        /* ===== Form Elements ===== */
        .form-group { margin-bottom: 1.3rem; }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: .4rem;
            font-size: .92rem;
        }

        label .req { color: #ff6b6b; }
        label .opt { color: #888; font-weight: 400; font-size: .8rem; }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="url"],
        input[type="tel"],
        select {
            width: 100%;
            padding: .7rem 1rem;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            background: rgba(255,255,255,0.07);
            color: #f0f0f0;
            font-size: .95rem;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #7b2ff7;
            box-shadow: 0 0 0 3px rgba(123, 47, 247, 0.25);
        }

        input.is-invalid, select.is-invalid {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.15);
        }

        select option { background: #1e1e2f; color: #e0e0e0; }

        /* Radio group */
        .radio-group {
            display: flex;
            gap: 1.5rem;
            margin-top: .4rem;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            gap: .4rem;
            font-weight: 400;
            cursor: pointer;
        }

        .radio-group input[type="radio"] {
            accent-color: #7b2ff7;
            width: 18px;
            height: 18px;
        }

        /* Error message */
        .error-msg {
            color: #ff6b6b;
            font-size: .82rem;
            margin-top: .35rem;
            display: flex;
            align-items: flex-start;
            gap: .3rem;
        }

        .error-msg::before {
            content: '✕';
            font-weight: bold;
            flex-shrink: 0;
        }

        /* Submit */
        .btn-submit {
            width: 100%;
            padding: .85rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #7b2ff7, #00d2ff);
            color: #fff;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .2s, transform .15s;
            margin-top: .5rem;
        }

        .btn-submit:hover { opacity: .9; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        /* Success Card */
        .success-card {
            background: rgba(0, 210, 100, 0.08);
            border: 1px solid rgba(0, 210, 100, 0.3);
            border-radius: 14px;
            padding: 1.8rem;
            text-align: center;
        }

        .success-card h2 {
            color: #00d264;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .success-card .data-table {
            text-align: left;
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .success-card .data-table th,
        .success-card .data-table td {
            padding: .55rem .7rem;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            font-size: .9rem;
        }

        .success-card .data-table th {
            color: #aaa;
            font-weight: 500;
            width: 35%;
            white-space: nowrap;
        }

        .success-card .data-table td { color: #f0f0f0; }

        .btn-back {
            display: inline-block;
            margin-top: 1.5rem;
            padding: .65rem 2rem;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            color: #e0e0e0;
            text-decoration: none;
            font-size: .9rem;
            transition: background .2s;
        }

        .btn-back:hover { background: rgba(255,255,255,0.18); }
    </style>
</head>
<body>
<div class="container">
    <h1>🏆 Registrasi Lomba Coding</h1>
    <p class="subtitle">Isi formulir di bawah untuk mendaftar kompetisi</p>

    <?php if ($success): ?>
        <!-- ===== HASIL SUKSES (output aman) ===== -->
        <div class="success-card">
            <h2>✅ Pendaftaran Berhasil!</h2>
            <p>Data kamu telah tercatat.</p>
            <table class="data-table">
                <tr><th>Nama</th><td><?= safe($data['nama']) ?></td></tr>
                <tr><th>Email</th><td><?= safe($data['email']) ?></td></tr>
                <tr><th>No. HP</th><td><?= safe($data['no_hp']) ?></td></tr>
                <tr><th>Umur</th><td><?= safe($data['umur']) ?> tahun</td></tr>
                <tr><th>GitHub</th><td><?= $data['github'] !== '' ? safe($data['github']) : '<em>Tidak diisi</em>' ?></td></tr>
                <tr><th>Kategori</th><td><?= safe($data['kategori']) ?></td></tr>
                <tr><th>Peserta</th><td><?= safe($data['peserta']) ?></td></tr>
            </table>
            <a href="<?= safe($_SERVER['PHP_SELF']) ?>" class="btn-back">← Daftar Lagi</a>
        </div>

    <?php else: ?>
        <!-- ===== FORMULIR ===== -->
        <form method="POST" action="<?= safe($_SERVER['PHP_SELF']) ?>" novalidate>

            <!-- Nama -->
            <div class="form-group">
                <label for="nama">Nama Lengkap <span class="req">*</span></label>
                <input type="text" id="nama" name="nama"
                       value="<?= safe($data['nama']) ?>"
                       placeholder="Masukkan nama (3–50 karakter)"
                       minlength="3" maxlength="50" required
                       class="<?= isset($errors['nama']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['nama'])): ?>
                    <div class="error-msg"><?= safe($errors['nama']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email"
                       value="<?= safe($data['email']) ?>"
                       placeholder="contoh@email.com" required
                       class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="error-msg"><?= safe($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Nomor HP -->
            <div class="form-group">
                <label for="no_hp">Nomor HP <span class="req">*</span></label>
                <input type="tel" id="no_hp" name="no_hp"
                       value="<?= safe($data['no_hp']) ?>"
                       placeholder="08xxxxxxxxxx" required
                       class="<?= isset($errors['no_hp']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['no_hp'])): ?>
                    <div class="error-msg"><?= safe($errors['no_hp']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Umur -->
            <div class="form-group">
                <label for="umur">Umur <span class="req">*</span> <span class="opt">(17–19 tahun)</span></label>
                <input type="number" id="umur" name="umur"
                       value="<?= safe($data['umur']) ?>"
                       placeholder="Masukkan umur" min="17" max="19" required
                       class="<?= isset($errors['umur']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['umur'])): ?>
                    <div class="error-msg"><?= safe($errors['umur']) ?></div>
                <?php endif; ?>
            </div>

            <!-- GitHub URL -->
            <div class="form-group">
                <label for="github">URL Repositori GitHub <span class="opt">(opsional)</span></label>
                <input type="url" id="github" name="github"
                       value="<?= safe($data['github']) ?>"
                       placeholder="https://github.com/username/repo"
                       class="<?= isset($errors['github']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['github'])): ?>
                    <div class="error-msg"><?= safe($errors['github']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Kategori (select + whitelist) -->
            <div class="form-group">
                <label for="kategori">Kategori Lomba <span class="req">*</span></label>
                <select id="kategori" name="kategori" required
                        class="<?= isset($errors['kategori']) ? 'is-invalid' : '' ?>">
                    <option value="">— Pilih Kategori —</option>
                    <?php foreach ($kategori_whitelist as $kat): ?>
                        <option value="<?= safe($kat) ?>"
                            <?= $data['kategori'] === $kat ? 'selected' : '' ?>>
                            <?= safe($kat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['kategori'])): ?>
                    <div class="error-msg"><?= safe($errors['kategori']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Peserta (radio + whitelist) -->
            <div class="form-group">
                <label>Jenis Peserta <span class="req">*</span></label>
                <div class="radio-group">
                    <?php foreach ($peserta_whitelist as $p): ?>
                        <label>
                            <input type="radio" name="peserta" value="<?= safe($p) ?>"
                                <?= $data['peserta'] === $p ? 'checked' : '' ?>>
                            <?= safe($p) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['peserta'])): ?>
                    <div class="error-msg"><?= safe($errors['peserta']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">🚀 Daftar Sekarang</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
