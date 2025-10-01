<?php
$host = "sql100.infinityfree.com";
$user = "if0_40004944";
$pass = "EiCDKBb8EI";
$db = "if0_40004944_db_pkl";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>