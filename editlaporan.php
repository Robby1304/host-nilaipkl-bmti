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
include 'config/app.php';


// ambil data id dari URL
$id = $_GET['id_laporan'];

// query data laporan berdasarkan id
$result = mysqli_query($conn, "SELECT * FROM laporan WHERE id_laporan = $id");
$laporan = mysqli_fetch_assoc($result);

// jika tombol update ditekan
if (isset($_POST['update'])) {
    if (update_laporan($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diupdate!');
                document.location.href = 'index.php#datalaporan'; // ganti dengan halaman utama kamu
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diupdate!');
              </script>";
    }
}
?>

<section class="bg-hero" style=";min-height:80vh; align-content:center; display:flex; justify-content:center;">
<div class=" container mt-5">
    <h3>Edit Laporan</h3>
    <hr>
    <form action="" method="post">
        <input type="hidden" name="id_laporan" value="<?= $laporan['id_laporan']; ?>">

        <div class="mb-3">
            <label for="link_file_laporan" class="form-label">Link File Laporan</label>
            <input type="text" class="form-control" id="link_file_laporan" name="link_file_laporan" 
                   value="<?= $laporan['link_file_laporan']; ?>">
        </div>

        <div class="mb-3">
            <label for="link_file_project" class="form-label">Link File Project</label>
            <input type="text" class="form-control" id="link_file_project" name="link_file_project" 
                   value="<?= $laporan['link_file_project']; ?>">
        </div>

        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="index.php#datalaporan" class="btn btn-danger">Batal</a>
    </form>
</section>
<?php include 'layout/footer.php';?>
