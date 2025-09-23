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
$title = 'Tambah Durasi PKL';
include 'layout/header.php';

// Proses simpan
if (isset($_POST['simpan'])) {
    $nis            = htmlspecialchars($_POST['nis']);
    $tanggal_mulai  = htmlspecialchars($_POST['tanggal_mulai']);
    $tanggal_selesai= htmlspecialchars($_POST['tanggal_selesai']);

    $query = "INSERT INTO durasi_pkl (nis, tanggal_mulai, tanggal_selesai) 
              VALUES ('$nis', '$tanggal_mulai', '$tanggal_selesai')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Durasi PKL berhasil ditambahkan');
                document.location.href='index.php#datadurasi';
              </script>";
    } else {
        echo "<script>
                alert('Durasi PKL gagal ditambahkan: " . mysqli_error($conn) . "');
                document.location.href='tambahdurasi.php';
              </script>";
    }
}

// Ambil data siswa buat dropdown
$siswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa");
?>

<section class="bg-hero" style="align-items:center; align-content:center; display:flex; justify-content:center;">
    <div class="container mt-5">
        <h1>Tambah Durasi PKL</h1>
        <hr>
        <a href="index.php#datadurasi" class="btn btn-primary mb-3">
            <i class="fa-solid fa-right-from-bracket"></i> Kembali
        </a>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nis" class="form-label">Pilih Siswa</label>
                <select name="nis" id="nis" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php while ($row = mysqli_fetch_assoc($siswa)) : ?>
                        <option value="<?= $row['nis']; ?>">
                            <?= $row['nis']; ?> - <?= $row['nama_siswa']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="row">
                <div class="mb-3 col-6">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                </div>

                <div class="mb-3 col-6">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                </div>
            </div>
             <br>
            <button type="submit" class="btn btn-success" name="simpan" style="float: right;">
                <i class="fas fa-save"></i> Simpan
            </button>
        </form>
        <hr>
    </div>
</section>

<?php include 'layout/footer.php'; ?>
