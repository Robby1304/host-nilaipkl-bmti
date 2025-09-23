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

// ambil id_nilai dari parameter
if (!isset($_GET['id_nilai'])) {
    echo "<script>
            alert('ID Nilai tidak ditemukan');
            document.location.href='index.php#datanilai';
          </script>";
    exit;
}

$id_nilai = (int) $_GET['id_nilai'];

// ambil data nilai berdasarkan id_nilai
$nilai = mysqli_query($conn, "SELECT * FROM nilai WHERE id_nilai = $id_nilai");
$data_nilai = mysqli_fetch_assoc($nilai);

if (!$data_nilai) {
    echo "<script>
            alert('Data Nilai tidak ditemukan');
            document.location.href='index.php#datanilai';
          </script>";
    exit;
}

// jika tombol ubah ditekan
if (isset($_POST['ubah'])) {
    if (update_nilai($_POST) > 0) {
        echo "<script>
            alert('Data Nilai Berhasil Diubah');
            document.location.href = 'index.php#datanilai';
            </script>";
    } else {
        echo "<script>
            alert('Data Nilai Gagal Diubah');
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
        <h1> Ubah Data Nilai</h1>
        <hr>
        <a href="index.php#datanilai" class="btn btn-primary mb-3 rounded-pill">
          <i class="fa-solid fa-arrow-left-long"></i> Kembali
        </a>

        <form action="" method="post">
            <input type="hidden" name="id_nilai" value="<?= htmlspecialchars($data_nilai['id_nilai']); ?>">

            <div class="mb-3">
                <label for="nis" class="form-label">Pilih Siswa</label>
                <select class="form-control" id="nis" name="nis" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php while ($row = mysqli_fetch_assoc($siswa)) : ?>
                        <option value="<?= htmlspecialchars($row['nis']); ?>"
                            <?= ($row['nis'] == $data_nilai['nis']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($row['nis'] . " - " . $row['nama_siswa']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="nilai_database" class="form-label">Nilai Database</label>
                <input type="number" class="form-control" id="nilai_database" 
                       name="nilai_database" value="<?= htmlspecialchars($data_nilai['nilai_database']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="nilai_web" class="form-label">Nilai Web</label>
                <input type="number" class="form-control" id="nilai_web" 
                       name="nilai_web" value="<?= htmlspecialchars($data_nilai['nilai_web']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="nilai_android" class="form-label">Nilai Android</label>
                <input type="number" class="form-control" id="nilai_android" 
                       name="nilai_android" value="<?= htmlspecialchars($data_nilai['nilai_android']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="nilai_gamedev" class="form-label">Nilai GameDev</label>
                <input type="number" class="form-control" id="nilai_gamedev" 
                       name="nilai_gamedev" value="<?= htmlspecialchars($data_nilai['nilai_gamedev']); ?>" required>
            </div>

            <button type="submit" name="ubah" 
                    class="btn btn-warning rounded-pill text-dark" style="float: right;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
  </div>
</section>

<?php include 'layout/footer.php'; ?>
