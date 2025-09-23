<?php
session_start();
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu!');
            document.location.href='login.php';
          </script>";
    exit;
}



include 'layout/header.php';


// menagmbil id mahasiswa dari url
$nis = $_GET['nis'];

// menampilkan data mahasiswa
$siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE nis = '$nis'") or die(mysqli_error($conn));
$siswa = mysqli_fetch_array($siswa);

?>
<section class="bg-hero" style="align-items:center; align-content:center; display:flex; justify-content:center;">
<div class="content-wrapper mt-5" data-aos="fade-up" data-aos-delay="100" style="width:90%;">
    <h1>Data <?= $siswa['nama_siswa']; ?></h1>
    <hr>

    <table class="table table-bordered table-striped mt-3">

        <tr>
            <td>NIS</td>
            <td>: <?= $siswa['nis']; ?></td>
        </tr>

        <tr>
            <td>Nama Siswa</td>
            <td>: <?= $siswa['nama_siswa']; ?></td>
        </tr>

        <tr>
            <td>Asal Sekolah</td>
            <td>: <?= $siswa['asal_sekolah']; ?></td>
        </tr>

        <tr>
            <td>Jenis Kelamin</td>
            <td>: <?= $siswa['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan'; ?></td>
        </tr>

        <tr>
            <td>Nomor Telepon</td>
            <td>: <?= $siswa['nomor_phone']; ?></td>
        </tr>

        <tr>
            <td width="30%">Foto</td>
            <td>
                <a href="assets-img/img/<?= $siswa['foto'] ?>">
                    <img src="assets-img/img/<?= $siswa['foto'] ?>" . alt="foto" width="20%">
                </a>
            </td>
        </tr>
    </table>
    <a href="index.php#datasiswa" class="btn btn-secondary mb-0 rounded-pill" style="float: right;">Kembali</a>
</div>
</section>
<?php include 'layout/footer.php'; ?>