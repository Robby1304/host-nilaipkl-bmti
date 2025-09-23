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
include 'layout/header.php';

if (isset($_POST['tambah'])) {
    if (create_nilai($_POST) > 0) {
        echo "<script>
            alert('Data Nilai Berhasil Ditambahkan');
            document.location.href = 'index.php#datanilai';
            </script>";
    } else {
        echo "<script>
            alert('Data Nilai Gagal Ditambahkan');
            document.location.href = 'index.php#datanilai';
            </script>";
    }
}

// ambil data siswa untuk pilihan NIS
$siswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa ORDER BY nama_siswa ASC");
?>

<section class="bg-hero" style="align-items:center; align-content:center; display:flex; justify-content:center;">
  <div class="content-wrapper" style="background-color:white; width:80%; padding:5vh; border-radius:15px;">
    <div class="content mt-5">
        <h1> Tambah Data Nilai</h1>
        <hr>
        <a href="index.php#datanilai" class="btn btn-primary mb-3 rounded-pill">
          <i class="fa-solid fa-arrow-left-long"></i> Kembali
        </a>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nis" class="form-label">Pilih Siswa</label>
                <select class="form-control" id="nis" name="nis" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php while ($row = mysqli_fetch_assoc($siswa)) : ?>
                        <option value="<?= htmlspecialchars($row['nis']); ?>">
                          <?= htmlspecialchars($row['nis'] . " - " . $row['nama_siswa']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="nilai_database" class="form-label">Nilai Database</label>
                <input type="number" class="form-control" id="nilai_database" 
                       name="nilai_database" placeholder="Masukkan nilai Database" required>
            </div>

            <div class="mb-3">
                <label for="nilai_web" class="form-label">Nilai Web</label>
                <input type="number" class="form-control" id="nilai_web" 
                       name="nilai_web" placeholder="Masukkan nilai Web" required>
            </div>

            <div class="mb-3">
                <label for="nilai_android" class="form-label">Nilai Android</label>
                <input type="number" class="form-control" id="nilai_android" 
                       name="nilai_android" placeholder="Masukkan nilai Android" required>
            </div>

            <div class="mb-3">
                <label for="nilai_gamedev" class="form-label">Nilai GameDev</label>
                <input type="number" class="form-control" id="nilai_gamedev" 
                       name="nilai_gamedev" placeholder="Masukkan nilai Game Development" required>
            </div>

            <button type="submit" name="tambah" 
                    class="btn btn-success rounded-pill" style="float: right;">
                <i class="fas fa-plus-circle"></i> Tambah
            </button>
        </form>
    </div>
  </div>
</section>

<?php include 'layout/footer.php'; ?>
