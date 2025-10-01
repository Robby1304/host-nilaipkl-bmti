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

/// =====================
// Keyword per section
// =====================
$keyword_siswa   = isset($_GET['keyword_siswa']) ? trim($_GET['keyword_siswa']) : '';
$keyword_durasi  = isset($_GET['keyword_durasi']) ? trim($_GET['keyword_durasi']) : '';
$keyword_laporan = isset($_GET['keyword_laporan']) ? trim($_GET['keyword_laporan']) : '';

// =====================
// Query data siswa
// =====================
if ($keyword_siswa) {
    $query_siswa = "SELECT * FROM siswa 
                    WHERE nama_siswa LIKE '%$keyword_siswa%' 
                       OR nis LIKE '%$keyword_siswa%'";
} else {
    $query_siswa = "SELECT * FROM siswa";
}
$result_siswa = mysqli_query($conn, $query_siswa);
$data_siswa = mysqli_fetch_all($result_siswa, MYSQLI_ASSOC);

// =====================
// Query data durasi
// =====================
if ($keyword_durasi) {
    $query_durasi = "SELECT d.id_pkl, d.nis, s.nama_siswa, s.asal_sekolah, s.jenis_kelamin,
                            d.tanggal_mulai, d.tanggal_selesai
                     FROM durasi_pkl d
                     JOIN siswa s ON d.nis = s.nis
                     WHERE s.nama_siswa LIKE '%$keyword_durasi%' OR d.nis LIKE '%$keyword_durasi%'";
} else {
    $query_durasi = "SELECT d.id_pkl, d.nis, s.nama_siswa, s.asal_sekolah, s.jenis_kelamin,
                            d.tanggal_mulai, d.tanggal_selesai
                     FROM durasi_pkl d
                     JOIN siswa s ON d.nis = s.nis";
}
$result_durasi = mysqli_query($conn, $query_durasi);
$data_durasi = mysqli_fetch_all($result_durasi, MYSQLI_ASSOC);

// =====================
// Query data laporan
// =====================
if ($keyword_laporan) {
    $query_laporan = "SELECT l.id_laporan, l.nis, l.link_file_laporan, l.link_file_project, s.nama_siswa 
                      FROM laporan l
                      JOIN siswa s ON l.nis = s.nis
                      WHERE s.nama_siswa LIKE '%$keyword_laporan%' 
                         OR l.nis LIKE '%$keyword_laporan%'";
} else {
    $query_laporan = "SELECT l.id_laporan, l.nis, l.link_file_laporan, l.link_file_project, s.nama_siswa 
                      FROM laporan l
                      JOIN siswa s ON l.nis = s.nis";
}
$result_laporan = mysqli_query($conn, $query_laporan);
$data_laporan = mysqli_fetch_all($result_laporan, MYSQLI_ASSOC);


// =====================
// Pencarian nilai
// =====================
$keyword_nilai = isset($_GET['keyword_nilai']) ? $_GET['keyword_nilai'] : '';

// =====================
// Query data nilai
// =====================
if ($keyword_nilai) {
    $query_nilai = "SELECT n.id_nilai, n.nis, n.nilai_database, n.nilai_web, n.nilai_android, n.nilai_gamedev, s.nama_siswa 
                    FROM nilai n
                    JOIN siswa s ON n.nis = s.nis
                    WHERE s.nama_siswa LIKE '%$keyword_nilai%' 
                       OR n.nis LIKE '%$keyword_nilai%'";
} else {
    $query_nilai = "SELECT n.id_nilai, n.nis, n.nilai_database, n.nilai_web, n.nilai_android, n.nilai_gamedev, s.nama_siswa 
                    FROM nilai n
                    JOIN siswa s ON n.nis = s.nis";
}

$result_nilai = mysqli_query($conn, $query_nilai);
$data_nilai = mysqli_fetch_all($result_nilai, MYSQLI_ASSOC);



?>
  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">
      <div class="hero-bg">
        <img src="assets/img/hero-bg-light.webp" alt="">
      </div>
      <div class="container text-center">
        <div class="d-flex flex-column justify-content-center align-items-center">
          <h1 data-aos="fade-up">Welcome to <span>Web Nilai Siswa PKL</span></h1>
          <p data-aos="fade-up" data-aos-delay="100">Manage Nilai Praktik Siswa Lebih Mudah<br></p>
          <div class="d-flex" data-aos="fade-up" data-aos-delay="200">
            <a href="index.php#datasiswa" class="btn-get-started">Lihat Siswa</a>
          </div>
          <img src="assets-img/p4tk.png" class="img-fluid hero-img mt-5" alt="" data-aos="zoom-out" data-aos-delay="300">
        </div>
      </div>
    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="datasiswa" class="about section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Data Siswa</h2>
      <p>Daftar Siswa Praktik Kerja Lapangan BBPPMPV BMTI</p>
    </div><!-- End Section Title -->

    <div class="container mb-4" data-aos="fade-up" data-aos-delay="100">
      <div class="container mb-5">
        <div class="card shadow-lg rounded-3">
          <div class="card-header text-white">
            <h5 class="ml-5"><i class="fas fa-user"></i> Daftar Siswa PKL</h5>
          </div>
          <div class="card-body">
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="tambahsiswa.php" 
              class="btn btn-primary btn-sm mb-2 rounded-pill shadow-sm">
              <i class="fas fa-circle-plus"></i> Tambah Siswa
            </a>
            <a href="export-pdf.php" class="btn btn-danger btn-sm mb-2 rounded-pill shadow-sm">
              <i class="fas fa-file-pdf"></i> Download PDF
            </a>
            <a href="export_siswa_excel.php" class="btn btn-success btn-sm mb-2 rounded-pill shadow-sm">
              <i class="fas fa-file-excel"></i> Export Excel
            </a>
            <?php endif; ?>
            <!-- FORM SEARCH -->
            <form method="get" class="mb-3">
              <div class="input-group">
                <input type="text" name="keyword_siswa" class="form-control" placeholder="Cari nama atau NIS..."
                      value="<?= htmlspecialchars($keyword_siswa); ?>">
                <button class="btn btn-primary" type="submit">Search</button>
                <a href="index.php#datasiswa" class="btn btn-outline-secondary">Reset</a>
              </div>
            </form>
            <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped align-middle text-center">
              <thead class="table-dark">
                <tr>
                  <th>No</th>
                  <th>NIS</th>
                  <th>Nama Siswa</th>
                  <th>Asal Sekolah</th>
                  <th>Jenis Kelamin</th>
                  <th>Nomor Telepon</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($data_siswa) > 0): ?>
                  <?php $no = 1; foreach ($data_siswa as $siswa): ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($siswa['nis']); ?></td>
                    <td><?= htmlspecialchars($siswa['nama_siswa']); ?></td>
                    <td><?= htmlspecialchars($siswa['asal_sekolah']); ?></td>
                    <td><?= $siswa['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan'; ?></td>
                    <td><?= htmlspecialchars($siswa['nomor_phone']); ?></td>
                    <td class="text-center">
                        <a href="detailsiswa.php?nis=<?= $siswa['nis']; ?>" 
                          class="btn btn-info btn-sm mb-1 rounded-pill text-white">
                          <i class="fas fa-circle-info"></i> Detail
                        </a>
                        
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="editsiswa.php?nis=<?= $siswa['nis']; ?>" 
                          class="btn btn-warning btn-sm mb-1 rounded-pill text-dark">
                          <i class="fas fa-pen-to-square"></i> Ubah
                        </a>
                        <?php endif; ?>

                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="hapussiswa.php?nis=<?= $siswa['nis']; ?>" 
                          class="btn btn-danger btn-sm mb-1 rounded-pill"
                          onclick="return confirm('Yakin Data Siswa Akan Dihapus?');">
                          <i class="fas fa-trash-can"></i> Hapus
                        </a>
                        <?php endif; ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section><!-- /About Section -->


    <!-- Features Section -->
 <section id="datadurasi" class="features section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
      <h2>Data Durasi Praktik</h2>
      <p>Daftar Durasi Praktik Kerja Lapangan BBPPMPV BMTI</p>
  </div><!-- End Section Title -->

  <div class="container mb-4" data-aos="fade-up" data-aos-delay="100">
      <div class="container mb-5">
          <div class="card shadow-lg rounded-3">
              <div class="card-header text-white">
                  <h5 class="ml-5"><i class="fas fa-clock"></i> Daftar Durasi Praktik Siswa</h5>
              </div>
              <div class="card-body">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                  <a href="tambahdurasi.php" 
                    class="btn btn-primary btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-circle-plus"></i> Tambah Siswa
                  </a>
                  <a href="export-durasi-pdf.php" class="btn btn-danger btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-file-pdf"></i> Download PDF
                  </a>
                  <a href="export_durasi_excel.php" class="btn btn-success btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                  </a>
                <?php endif; ?>

                  <!-- FORM SEARCH -->
                  <form method="get" class="mb-3">
                    <div class="input-group">
                      <input type="text" name="keyword_durasi" class="form-control" placeholder="Cari nama atau NIS..."
                            value="<?= htmlspecialchars($keyword_durasi); ?>">
                      <button class="btn btn-primary" type="submit">Search</button>
                      <a href="index.php#datadurasi" class="btn btn-outline-secondary">Reset</a>
                    </div>
                  </form>
                  <div class="table-responsive">
                  <table class="table table-bordered table-hover table-striped align-middle text-center">
                      <thead class="table-dark">
                          <tr>
                            <th>Id PKL</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Asal Sekolah</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (count($data_durasi) > 0): ?>
                          <?php foreach ($data_durasi as $durasi): ?>
                          <tr>
                              <td><?= htmlspecialchars($durasi['id_pkl']); ?></td>
                              <td><?= htmlspecialchars($durasi['nis']); ?></td>
                              <td><?= htmlspecialchars($durasi['nama_siswa']); ?></td>
                              <td><?= htmlspecialchars($durasi['asal_sekolah']); ?></td>
                              <td><?= $durasi['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan'; ?></td>
                              <td><?= date("d/m/Y", strtotime($durasi['tanggal_mulai'])); ?></td>
                              <td><?= date("d/m/Y", strtotime($durasi['tanggal_selesai'])); ?></td>
                              <?php if ($_SESSION['role'] === 'admin'): ?>
                              <td class="text-center">
                                  <a href="editdurasi.php?id_pkl=<?= $durasi['id_pkl']; ?>" 
                                    class="btn btn-warning btn-sm mb-1 rounded-pill text-dark">
                                    <i class="fas fa-pen-to-square"></i> Ubah
                                  </a>
                                  
                                  <a href="hapusdurasi.php?id_pkl=<?= $durasi['id_pkl']; ?>" 
                                    class="btn btn-danger btn-sm mb-1 rounded-pill"
                                    onclick="return confirm('Yakin Data Durasi PKL Akan Dihapus?');">
                                    <i class="fas fa-trash-can"></i> Hapus
                                  </a>
                              </td>
                            <?php endif; ?>
                          </tr>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <tr><td colspan="8" class="text-center">Data tidak ditemukan</td></tr>
                        <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
          </div>
      </div>
  </div>
</section>  <!-- /Features Section -->

<!-- Laporan Section -->
<!-- Laporan Section -->
<section id="datalaporan" class="services section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Data Laporan</h2>
    <p>Daftar Laporan PKL Siswa BBPPMPV BMTI</p>
  </div>

  <div class="container mb-4" data-aos="fade-up" data-aos-delay="100">
      <div class="container mb-5">
          <div class="card shadow-lg rounded-3">
              <div class="card-header text-white">
                  <h5 class="ml-5"><i class="fas fa-file-alt"></i> Daftar Laporan PKL</h5>
              </div>
              <div class="card-body">
                  <a href="tambahlaporan.php" 
                    class="btn btn-primary btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-circle-plus"></i> Tambah Laporan
                  </a>
                  <?php if ($_SESSION['role'] === 'admin'): ?>
                  <a href="export-laporan-pdf.php" class="btn btn-danger btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-file-pdf"></i> Download PDF
                  </a>
                  <a href="export_laporan_excel.php" class="btn btn-success btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                  </a>
                  <?php endif; ?>
                  <!-- FORM SEARCH -->
                  <form method="get" class="mb-3">
                    <div class="input-group">
                      <input type="text" name="keyword_laporan" class="form-control" placeholder="Cari nama atau NIS..."
                            value="<?= htmlspecialchars($keyword_laporan); ?>">
                      <button class="btn btn-primary" type="submit">Search</button>
                      <a href="index.php#datalaporan" class="btn btn-outline-secondary">Reset</a>
                    </div>
                  </form>
                  <div class="table-responsive">
                  <table class="table table-bordered table-hover table-striped align-middle text-center">
                      <thead class="table-dark">
                          <tr>
                            <th>ID Laporan</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>File Laporan</th>
                            <th>File Project</th>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                          </tr>
                      </thead>
                      <tbody>
                        <?php if (count($data_laporan) > 0): ?>
                          <?php foreach ($data_laporan as $laporan): ?>
                          <tr>
                              <td><?= htmlspecialchars($laporan['id_laporan']); ?></td>
                              <td><?= htmlspecialchars($laporan['nis']); ?></td>
                              <td><?= htmlspecialchars($laporan['nama_siswa']); ?></td>
                              <td>
                                <?php if ($laporan['link_file_laporan']): ?>
                                  <a href="<?= htmlspecialchars($laporan['link_file_laporan']); ?>" target="_blank" class="btn btn-sm btn-info rounded-pill">
                                    <i class="fas fa-file"></i> Lihat Laporan
                                  </a>
                                <?php else: ?>
                                  <span class="text-muted">Belum ada file</span>
                                <?php endif; ?>
                              </td>
                              <td>
                                <?php if ($laporan['link_file_project']): ?>
                                  <a href="<?= htmlspecialchars($laporan['link_file_project']); ?>" target="_blank" class="btn btn-sm btn-warning rounded-pill">
                                    <i class="fas fa-link"></i> Lihat Project
                                  </a>
                                <?php else: ?>
                                  <span class="text-muted">Belum ada file</span>
                                <?php endif; ?>
                              </td>
                              <?php if ($_SESSION['role'] === 'admin'): ?>
                              <td class="text-center">
                                  <a href="editlaporan.php?id_laporan=<?= $laporan['id_laporan']; ?>" 
                                    class="btn btn-warning btn-sm mb-1 rounded-pill text-dark">
                                    <i class="fas fa-pen-to-square"></i> Ubah
                                  </a>
                                  
                                  <a href="hapuslaporan.php?id_laporan=<?= $laporan['id_laporan']; ?>" 
                                    class="btn btn-danger btn-sm mb-1 rounded-pill"
                                    onclick="return confirm('Yakin Data Laporan Akan Dihapus?');">
                                    <i class="fas fa-trash-can"></i> Hapus
                                  </a>
                              </td>
                              <?php endif; ?>
                          </tr>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <tr><td colspan="6" class="text-center">Data tidak ditemukan</td></tr>
                        <?php endif; ?>
                      </tbody>
                  </table>
                  </div>
                  <p>*Hubungi Admin Untuk Ubah/Hapus Data</p>
              </div>
          </div>
      </div>
  </div>
</section>

<!-- /Services Section -->

   <section id="datanilai" class="more-features section"> <!-- More Features Section -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Data Nilai</h2>
    <p>Daftar Nilai PKL Siswa BBPPMPV BMTI</p>
  </div>

  <div class="container mb-4" data-aos="fade-up" data-aos-delay="100">
      <div class="container mb-5">
          <div class="card shadow-lg rounded-3">
              <div class="card-header text-white ">
                  <h5 class="ml-5"><i class="fas fa-star"></i> Daftar Nilai PKL</h5>
              </div>
              <div class="card-body">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                  <a href="tambahnilai.php" 
                    class="btn btn-primary btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-circle-plus"></i> Tambah Nilai
                  </a>
                  <a href="export-nilai-pdf.php" class="btn btn-danger btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-file-pdf"></i> Download PDF
                  </a>
                  <a href="export_nilai_excel.php" class="btn btn-success btn-sm mb-2 rounded-pill shadow-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                  </a>
                <?php endif; ?>
                  <!-- FORM SEARCH -->
                  <form method="get" class="mb-3">
                    <div class="input-group">
                      <input type="text" name="keyword_nilai" class="form-control" placeholder="Cari nama atau NIS..."
                            value="<?= htmlspecialchars($keyword_nilai); ?>">
                      <button class="btn btn-primary" type="submit">Search</button>
                      <a href="index.php#datanilai" class="btn btn-outline-secondary">Reset</a>
                    </div>
                  </form>

                  <!-- TABEL DATA -->
                  <div class="table-responsive">
                      <table class="table table-bordered table-hover table-striped align-middle text-center">
                          <thead class="table-dark">
                              <tr>
                                <th>ID Nilai</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Database</th>
                                <th>Web</th>
                                <th>Android</th>
                                <th>Game Dev</th>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                <th>Aksi</th>
                                <?php endif; ?>
                              </tr>
                          </thead>
                          <tbody>
                            <?php if (!empty($data_nilai)): ?>
                              <?php foreach ($data_nilai as $nilai): ?>
                              <tr>
                                  <td><?= htmlspecialchars($nilai['id_nilai']); ?></td>
                                  <td><?= htmlspecialchars($nilai['nis']); ?></td>
                                  <td><?= htmlspecialchars($nilai['nama_siswa']); ?></td>
                                  <td><?= htmlspecialchars($nilai['nilai_database']); ?></td>
                                  <td><?= htmlspecialchars($nilai['nilai_web']); ?></td>
                                  <td><?= htmlspecialchars($nilai['nilai_android']); ?></td>
                                  <td><?= htmlspecialchars($nilai['nilai_gamedev']); ?></td>
                                  <?php if ($_SESSION['role'] === 'admin'): ?>
                                  <td class="text-center">
                                      <a href="editnilai.php?id_nilai=<?= $nilai['id_nilai']; ?>" 
                                        class="btn btn-warning btn-sm mb-1 rounded-pill text-dark">
                                        <i class="fas fa-pen-to-square"></i> Ubah
                                      </a>
                                      
                                      <a href="hapusnilai.php?id_nilai=<?= $nilai['id_nilai']; ?>" 
                                        class="btn btn-danger btn-sm mb-1 rounded-pill"
                                        onclick="return confirm('Yakin Data Nilai Akan Dihapus?');">
                                        <i class="fas fa-trash-can"></i> Hapus
                                      </a>
                                  </td>
                                <?php endif; ?>
                              </tr>
                              <?php endforeach; ?>
                            <?php else: ?>
                              <tr><td colspan="8" class="text-center">Data nilai tidak ditemukan</td></tr>
                            <?php endif; ?>
                          </tbody>
                      </table>
                  </div>
              </div>
          </div>
      </div>
  </div>
</section><!-- /More Features Section -->

    <!-- Testimonials Section -->
    <section id="team" class="team section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Our Team</h2>
    <p>Kenali tim inti yang bekerja di balik project ini</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 justify-content-center">

      <div class="col-lg-4 col-md-6">
        <div class="team-card p-4 shadow-sm rounded-3 text-center h-100">
          <div class="icon mb-3">
            <i class="bi bi-person-badge fs-1 text-primary"></i>
          </div>
          <h4 class="mb-1">Robby Abdurohman</h4>
          <small class="text-muted d-block mb-2">Siswa &amp; SMKN 1 BOJONG</small>
          <p class="mb-0">Siswa Praktik Kerja Lapangan</p>
        </div>
      </div><!-- End Team Member -->

      <div class="col-lg-4 col-md-6">
        <div class="team-card p-4 shadow-sm rounded-3 text-center h-100">
          <div class="icon mb-3">
            <i class="bi bi-person-badge fs-1 text-primary"></i>
          </div>
          <h4 class="mb-1">Gustav Maulana</h4>
          <small class="text-muted d-block mb-2">Siswa &amp; SMKN 1 BOJONG</small>
          <p class="mb-0">Siswa Praktik Kerja Lapangan</p>
        </div>
      </div><!-- End Team Member -->

      <div class="col-lg-4 col-md-6">
        <div class="team-card p-4 shadow-sm rounded-3 text-center h-100">
          <div class="icon mb-3">
            <i class="bi bi-person-badge fs-1 text-primary"></i>
          </div>
          <h4 class="mb-1">Noval Syamsul Asy'ari</h4>
          <small class="text-muted d-block mb-2">Siswa &amp; SMKN 1 BOJONG</small>
          <p class="mb-0">Siswa Praktik Kerja Lapangan</p>
        </div>
      </div><!-- End Team Member -->

    </div>
  </div>

</section>


    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 mb-5">

          <div class="col-lg-6">
            <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt"></i>
              <h3>Alamat</h3>
              <p>Jl. Pesantren No.Km.2, Cibabat, Kec. Cimahi Utara, Kota Cimahi, Jawa Barat 40514</p>
            </div>
          </div><!-- End Info Item -->

          <div class="col-lg-3 col-md-6">
            <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone"></i>
              <h3>Call Us</h3>
              <p>0226652326</p>
            </div>
          </div><!-- End Info Item -->

          <div class="col-lg-3 col-md-6">
            <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope"></i>
              <h3>Email Us</h3>
              <p>bbppmpv.bmti@kemdikbud.go.id</p>
            </div>
          </div><!-- End Info Item -->

        </div>

              <div class="mt-1" data-aos="fade-up" data-aos-delay="300">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.134773343779!2d107.56031087475664!3d-6.874451093124297!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e43ca7edd2a1%3A0x4208cba0173db01f!2sBBPPMPV%20BMTI!5e0!3m2!1sen!2sid!4v1758078511177!5m2!1sen!2sid"
                  frameborder="0" 
                  style="border:0; width: 100%; height: 400px;" 
                  allowfullscreen="" 
                  loading="lazy" 
                  referrerpolicy="no-referrer-when-downgrade">
                </iframe>
              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <?php include 'layout/footer.php'  ?>