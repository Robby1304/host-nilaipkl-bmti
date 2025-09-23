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
    if (create_laporan($_POST) > 0) {
        echo "<script>
            alert('Data Laporan Berhasil Ditambahkan');
            document.location.href = 'index.php#datalaporan';
            </script>";
    } else {
        echo "<script>
            alert('Data Laporan Gagal Ditambahkan');
            document.location.href = 'index.php#datalaporan';
            </script>";
    }
}

// ambil data siswa untuk pilihan NIS
$siswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa ORDER BY nama_siswa ASC");
?>

<section class="bg-hero" style="align-items:center; align-content:center; display:flex; justify-content:center;">
  <div class="content-wrapper" style="background-color:white; width:80%; padding:5vh; border-radius:15px;">
    <div class="content mt-5">
        <h1> Tambah Data Laporan</h1>
        <hr>
        <a href="index.php#datalaporan" class="btn btn-primary mb-3 rounded-pill">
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
                <label for="link_file_laporan" class="form-label">Link File Laporan</label>
                <input type="url" class="form-control" id="link_file_laporan" 
                       name="link_file_laporan" placeholder="Masukkan URL Laporan (Google Drive / OneDrive)" required>
            </div>

            <div class="mb-3">
                <label for="link_file_project" class="form-label">Link File Project</label>
                <input type="url" class="form-control" id="link_file_project" 
                       name="link_file_project" placeholder="Masukkan URL Project (GitHub / Drive)" required>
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
