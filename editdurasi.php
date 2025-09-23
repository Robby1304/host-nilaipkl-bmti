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
include 'layout/header.php';

// ambil id_pkl dari URL
if (!isset($_GET['id_pkl'])) {
    die("ID tidak ditemukan");
}
$id_pkl = (int) $_GET['id_pkl'];

// ambil data durasi_pkl berdasarkan id_pkl
$query = "SELECT durasi_pkl.*, siswa.nama_siswa 
          FROM durasi_pkl 
          JOIN siswa ON durasi_pkl.nis = siswa.nis
          WHERE id_pkl = '$id_pkl'";
$result = mysqli_query($conn, $query);
$durasi = mysqli_fetch_assoc($result);

if (!$durasi) {
    die("Data tidak ditemukan");
}

// ambil semua siswa untuk dropdown
$siswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa");

// jika tombol update ditekan
if (isset($_POST['update'])) {
    if (ubah_durasi($_POST) > 0) {
        echo "<script>
                alert('Durasi PKL berhasil diubah!');
                document.location.href='index.php#datadurasi';
              </script>";
    } else {
        echo "<script>
                alert('Durasi PKL gagal diubah!');
                document.location.href='editdurasi.php?id_pkl=$id_pkl';
              </script>";
    }
}
?>

<section class="bg-hero" style="align-items:center; display:flex; justify-content:center;">
  <div class="container mt-5">
      <h1>Edit Durasi PKL</h1>
      <hr>
      <a href="index.php#datadurasi" class="btn btn-primary mb-3">
          <i class="fa-solid fa-right-from-bracket"></i> Kembali
      </a>

      <!-- ✅ action kosong, submit ke file ini sendiri -->
      <form action="" method="post">
          <input type="hidden" name="id_pkl" value="<?= $durasi['id_pkl']; ?>">

          <div class="mb-3">
              <label for="nis" class="form-label">Pilih Siswa</label>
              <select name="nis" id="nis" class="form-control" required>
                  <option value="">-- Pilih Siswa --</option>
                  <?php while ($row = mysqli_fetch_assoc($siswa)) : ?>
                      <option value="<?= $row['nis']; ?>" 
                          <?= $row['nis'] == $durasi['nis'] ? 'selected' : ''; ?>>
                          <?= $row['nis']; ?> - <?= $row['nama_siswa']; ?>
                      </option>
                  <?php endwhile; ?>
              </select>
          </div>

          <div class="row">
              <div class="mb-3 col-6">
                  <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                  <input type="date" class="form-control" id="tanggal_mulai" 
                         name="tanggal_mulai" 
                         value="<?= $durasi['tanggal_mulai']; ?>" required>
              </div>

              <div class="mb-3 col-6">
                  <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                  <input type="date" class="form-control" id="tanggal_selesai" 
                         name="tanggal_selesai" 
                         value="<?= $durasi['tanggal_selesai']; ?>" required>
              </div>
          </div>
          
          <br>
          <button type="submit" class="btn btn-success" name="update" style="float: right;">
              <i class="fas fa-save"></i> Update
          </button>
      </form>
      <hr>
  </div>
</section>

<?php include 'layout/footer.php'; ?>
