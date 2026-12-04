<?php
echo "<pre>";
var_dump(filter_var("budi@kampus.ac.id", FILTER_VALIDATE_EMAIL));
var_dump(filter_var("budi@", FILTER_VALIDATE_EMAIL));

var_dump(filter_var("25", FILTER_VALIDATE_INT));
var_dump(filter_var("25.5", FILTER_VALIDATE_INT));
var_dump(filter_var("0", FILTER_VALIDATE_INT));

var_dump(filter_var("https://php.net", FILTER_VALIDATE_URL));
var_dump(filter_var("php.net", FILTER_VALIDATE_URL));

echo "\n--- Options dan Sanitasi ---\n";
$opsi = ["options" => ["min_range" => 17, "max_range" => 60]];
var_dump(filter_var("20", FILTER_VALIDATE_INT, $opsi));
var_dump(filter_var("70", FILTER_VALIDATE_INT, $opsi));

var_dump(filter_var("yes", FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE));
var_dump(filter_var("abc", FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE));

echo filter_var("Rp 1.500abc", FILTER_SANITIZE_NUMBER_INT), "\n";
echo filter_var("bu di@kampus.ac.id", FILTER_SANITIZE_EMAIL), "\n";

echo "\n--- REGEXP nomor HP ---\n";
$hp = "08123456789";
$opsiHp = ["options" => ["regexp" => "/^08[0-9]{8,11}$/"]];
var_dump(filter_var($hp, FILTER_VALIDATE_REGEXP, $opsiHp));
echo "</pre>";
