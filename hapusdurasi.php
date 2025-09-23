<?php
session_start();
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu!');
            document.location.href='login.php';
          </script>";
    exit;
}


include 'config/app.php';
include 'config/controller.php';

if (!isset($_GET['id_pkl'])) {
    die("ID tidak ditemukan!");
}

$id_pkl = (int) $_GET['id_pkl'];

if (hapus_durasi($id_pkl) > 0) {
    echo "<script>
            alert('Durasi PKL berhasil dihapus!');
            document.location.href='index.php#datadurasi';
          </script>";
} else {
    echo "<script>
            alert('Durasi PKL gagal dihapus!');
            document.location.href='index.php#datadurasi';
          </script>";
}