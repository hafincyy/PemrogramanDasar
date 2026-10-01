<?php

$nama = "Mohammad Hafid";
$nim = "E41262858";
$prodi = "Teknik Informatika";
$umur = 19;
$ipk = 4.0;
$status_mahasiswa = true;

echo "Nama Lengkap : $nama <br>";
echo "NIM : $nim <br>";
echo "Program Studi : $prodi <br>";
echo "Umur : $umur <br>";
echo "IPK : $ipk <br>";
echo "Status Mahasiswa : " . ($status_mahasiswa ? "Aktif" : "Tidak Aktif") . "<br><br>";

var_dump($nama); echo "<br>";
var_dump($nim); echo "<br>";
var_dump($prodi);echo "<br>";
var_dump($umur);echo "<br>";
var_dump($ipk);echo "<br>";
var_dump($status_mahasiswa);echo "<br>";