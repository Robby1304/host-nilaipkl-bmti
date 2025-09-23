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

if (isset($_POST['tambah'])) {
    if (create_siswa($_POST) > 0) {
        echo "<script>
            alert('Data Siswa Berhasil Ditambahkan');
            document.location.href = 'index.php#datasiswa';
            </script>";
    } else {
        echo "<script>
        alert('Data Siswa Gagal Ditambahkan');
            document.location.href = 'index.php#datasiswa';
            </script>";
    }
}
?>

<section class="bg-hero" style="align-items:center; align-content:center; display:flex; justify-content:center;">
  <div class="content-wrapper" style="background-color:white; width:80%; padding:5vh; border-radius:15px;">
    <div class="content mt-5">
        <h1> Tambah Data Siswa</h1>
        <hr>
        <a href="index.php#datasiswa" class="btn btn-primary mb-3 rounded-pill"><i class="fa-solid fa-arrow-left-long"></i> Kembali</a>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" id="nis" name="nis" placeholder="Masukkan NIS Siswa" required>
            </div>

            <div class="mb-3">
                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" placeholder="Masukkan Nama Siswa" required>
            </div>

            <div class="mb-3">
                <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" placeholder="Masukkan Asal Sekolah Siswa" required>
            </div>
    
            <div class="row">
                <div class="mb-3 col-6">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                        <option value="">--Pilih Jenis Kelamin--</option>
                        <option value="L">Laki-Laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="mb-3 col-6">
                    <label for="nomor_phone" class="form-label">Nomor Telepon</label>
                    <input type="text" class="form-control" id="nomor_phone" name="nomor_phone" placeholder="Masukkan Nomor Telepon Siswa" required>
                </div>
            </div>
    
            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto...">
            </div>
    
            <button type="submit" name="tambah" class="btn btn-success rounded-pill" style="float: right;"> <i
                    class="fas fa-plus-circle"></i> Tambah</button>
    
        </form>
    </div>
    </div>
</section>
<?php include 'layout/footer.php'; ?>