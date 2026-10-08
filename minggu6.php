<?php
// Tugas Mandiri Minggu 6 - Daftar Nilai Mahasiswa (array multidimensi)

$mahasiswa = [
    ["nama" => "Andi",   "nim" => "E231001", "tugas" => 80, "uts" => 75, "uas" => 90],
    ["nama" => "Budi",   "nim" => "E231002", "tugas" => 70, "uts" => 65, "uas" => 80],
    ["nama" => "Citra",  "nim" => "E231003", "tugas" => 90, "uts" => 85, "uas" => 95],
    ["nama" => "Dewi",   "nim" => "E231004", "tugas" => 60, "uts" => 70, "uas" => 65],
    ["nama" => "Eko",    "nim" => "E231005", "tugas" => 85, "uts" => 80, "uas" => 75],
    ["nama" => "Fitri",  "nim" => "E231006", "tugas" => 75, "uts" => 90, "uas" => 85],
];

$jumlah = count($mahasiswa);

$tertinggi = null;      // data mahasiswa dengan nilai akhir tertinggi
$nilaiTertinggi = -1;   // nilai akhir tertinggi sementara
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Nilai Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 760px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: center;
        }

        th {
            background: #2e5eaa;
            color: #fff;
        }

        td.kiri {
            text-align: left;
        }

        .info {
            margin: 12px 0;
        }

        .tertinggi {
            margin-top: 20px;
            padding: 12px;
            background: #e8f5e9;
            border-left: 5px solid #2e7d32;
            max-width: 736px;
        }
    </style>
</head>

<body>
    <h2>Daftar Nilai Mahasiswa</h2>
    <p class="info">Jumlah mahasiswa: <strong><?= $jumlah ?></strong></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Tugas (30%)</th>
            <th>UTS (30%)</th>
            <th>UAS (40%)</th>
            <th>Nilai Akhir</th>
        </tr>
        <?php
        $no = 1;
        foreach ($mahasiswa as $mhs) {
            $nilaiAkhir = ($mhs["tugas"] * 0.3) + ($mhs["uts"] * 0.3) + ($mhs["uas"] * 0.4);

            // Bonus: simpan mahasiswa dengan nilai akhir tertinggi
            if ($nilaiAkhir > $nilaiTertinggi) {
                $nilaiTertinggi = $nilaiAkhir;
                $tertinggi = $mhs;
            }
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td class="kiri"><?= htmlspecialchars($mhs["nama"]) ?></td>
                <td><?= htmlspecialchars($mhs["nim"]) ?></td>
                <td><?= $mhs["tugas"] ?></td>
                <td><?= $mhs["uts"] ?></td>
                <td><?= $mhs["uas"] ?></td>
                <td><strong><?= number_format($nilaiAkhir, 2) ?></strong></td>
            </tr>
        <?php } ?>
    </table>

    <?php if ($tertinggi !== null) { ?>
        <div class="tertinggi">
            Nilai akhir tertinggi: <strong><?= htmlspecialchars($tertinggi["nama"]) ?></strong>
            (NIM <?= htmlspecialchars($tertinggi["nim"]) ?>)
            dengan nilai <strong><?= number_format($nilaiTertinggi, 2) ?></strong>
        </div> 
    <?php } ?>
</body>

</html>