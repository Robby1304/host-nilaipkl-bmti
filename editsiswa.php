<?php
session_start();
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu!');
            document.location.href='login.php';
          </script>";
    exit;
}


$title = 'Ubah Mahasiswa';
include 'layout/header.php';

if (isset($_POST['ubah_siswa'])) {
    if (ubah_siswa($_POST) > 0) {
        echo "<script>
                alert('Data Siswa Berhasil Di Ubah');
                document.location.href='index.php#datasiswa';
            </script>";
    } else {
        echo "<script>
                alert('Data Siswa Gagal Di Ubah');
                document.location.href='index.php#datasiswa';
            </script>";
    }
}

// ambil id mahasiswa dari url
$nis = $_GET['nis'];

// ambil data mahasiswa
$siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE nis = '$nis'") or die(mysqli_error($conn));
$siswa = mysqli_fetch_array($siswa);
?>
<section class="bg-hero" style="align-items:center; align-content:center; display:flex; justify-content:center;">
<div class=" container mt-5">
    <h1>Ubah Siswa</h1>
    <hr>

    <a href="index.php#datasiswa" class="btn btn-primary mb-3 rounded-pill"><i class="fa-solid fa-right-from-bracket"></i> Kembali</a>
    
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="nis" value="<?= $siswa['nis']; ?>">
        <input type="hidden" name="fotolama" value="<?= $siswa['foto']; ?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Siswa</label>
            <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" placeholder="Nama Siswa....." required
                value="<?= $siswa['nama_siswa'] ?>">
        </div>
    
        <div class="mb-3">
            <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
            <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" placeholder="Asal Sekolah....." required
                value="<?= $siswa['asal_sekolah'] ?>">
        </div>

        <div class="row">
            <div class="mb-3 col-6">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <?php $jenis_kelamin = $siswa['jenis_kelamin']; ?>
                    <option value="L" <?= $jenis_kelamin == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $jenis_kelamin == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
    
            <div class="mb-3 col-6">
                <label for="nomor_phone" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="nomor_phone" name="nomor_phone" placeholder="Nomor Telepon....." required
                value="<?= $siswa['nomor_phone'] ?>">
            </div>  
        </div>
    
        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto">

            <p><small>Gambar sebelumnya:</small></p>
            <img src="assets-img/img/<?= $siswa['foto']; ?>" alt="foto" width="100px">
        </div>
    
        <button type="submit" class="btn btn-primary mb-0 rounded-pill" name="ubah_siswa" style="float: right;">Ubah</button>
    </form>
    <hr>
    </div>
</section>
