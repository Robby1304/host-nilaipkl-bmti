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

$id_nilai = $_GET['id_nilai'];

if (delete_nilai($id_nilai) > 0) {
    echo "<script>
            alert('Data Nilai Berhasil Dihapus');
            document.location.href='index.php#datanilai';
          </script>";
} else {
    echo "<script>
            alert('Data Nilai Gagal Dihapus');
            document.location.href='index.php#datanilai';
          </script>";
}
?>
