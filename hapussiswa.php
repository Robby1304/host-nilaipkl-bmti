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

$nis = $_GET['nis'];

session_start();


if (!isset($_SESSION["login"])) {
    echo"<script>
            alert('Login Dulu!!');
            document.location.href='login.php';
        </script>";
    exit;
  }

    if (delete_siswa($nis) > 0 )
    {
        echo"<script> 
        alert('Data Siswa Berhasil DiHapus');
        document.location.href='index.php#datasiswa';
        </script>";
    } else {
        echo"<script> 
        alert('Data Siswa Gagal Diapus');
        document.location.href='index.php#datasiswa';
        </script>";

    }


    

