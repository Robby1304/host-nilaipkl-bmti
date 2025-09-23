<?php 

//create siswa

if (!function_exists('create_siswa')) {
    function create_siswa($post)
    {
        global $conn;

        // ambil data dari form dengan aman
        $nis           = mysqli_real_escape_string($conn, htmlspecialchars($post['nis']));
        $nama_siswa    = mysqli_real_escape_string($conn, htmlspecialchars($post['nama_siswa']));
        $asal_sekolah  = mysqli_real_escape_string($conn, htmlspecialchars($post['asal_sekolah']));
        $jenis_kelamin = mysqli_real_escape_string($conn, htmlspecialchars($post['jenis_kelamin']));
        $nomor_phone   = mysqli_real_escape_string($conn, htmlspecialchars($post['nomor_phone']));

        // upload file
        $foto = upload_file();

        // kalau upload gagal (return false)
        if ($foto === false) {
            return false;
        }

        // query tambah data (sesuai tabel siswa)
        $query = "INSERT INTO siswa (nis, nama_siswa, asal_sekolah, jenis_kelamin, nomor_phone, foto)
          VALUES ('$nis', '$nama_siswa', '$asal_sekolah', '$jenis_kelamin', '$nomor_phone', '$foto')";


        if (!mysqli_query($conn, $query)) {
            // debug error query
            die("Query error: " . mysqli_error($conn));
        }

        return mysqli_affected_rows($conn);
    }
}

//upload foto

if (!function_exists('upload_file')) {
    function upload_file()
    {
        $namaFile   = $_FILES['foto']['name'];
        $ukuranFile = $_FILES['foto']['size'];
        $error      = $_FILES['foto']['error'];
        $tmpName    = $_FILES['foto']['tmp_name'];

        // jika user tidak upload foto → pakai default.png
        if ($error === 4) {
            return 'default.png';
        }

        // kalau ada error selain "tidak upload"
        if ($error !== 0) {
            echo "<script>alert('Terjadi kesalahan saat mengupload file!');</script>";
            return false;
        }

        // cek ekstensi file
        $extensifileValid = ['jpg', 'jpeg', 'png'];
        $extensifile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (!in_array($extensifile, $extensifileValid)) {
            echo "<script>alert('Format File Tidak Valid! (hanya JPG, JPEG, PNG)');</script>";
            return false;
        }

        // cek ukuran file (max 2MB)
        if ($ukuranFile > 2048000) {
            echo "<script>alert('Ukuran File Tidak Boleh Lebih Dari 2MB!');</script>";
            return false;
        }

        // generate nama file unik
        $namaFileBaru = uniqid() . '.' . $extensifile;

        // pastikan folder tujuan ada
        $folderTujuan = 'assets-img/img/';
        if (!is_dir($folderTujuan)) {
            mkdir($folderTujuan, 0777, true);
        }

        // pindahkan file
        if (move_uploaded_file($tmpName, $folderTujuan . $namaFileBaru)) {
            return $namaFileBaru;
        } else {
            echo "<script>alert('Gagal memindahkan file!');</script>";
            return false;
        }
    }
}


//ubah mahasiwa
if (!function_exists('ubah_siswa')) {
    function ubah_siswa($post)
    {
        global $conn;

        $nis = mysqli_real_escape_string($conn, htmlspecialchars($post['nis']));
        $nama_siswa = mysqli_real_escape_string($conn, htmlspecialchars($post['nama_siswa']));
        $asal_sekolah = mysqli_real_escape_string($conn, htmlspecialchars($post['asal_sekolah']));
        $jenis_kelamin = mysqli_real_escape_string($conn, htmlspecialchars($post['jenis_kelamin']));
        $nomor_phone = mysqli_real_escape_string($conn, htmlspecialchars($post['nomor_phone']));
        $fotolama = strip_tags($post['fotolama']);

        // check upload foto baru atau tidak
        if ($_FILES['foto']['error'] === 4) {
            $foto = $fotolama;
        } else {
            $foto = upload_file();
        }

        // query ubah data
        $query = "UPDATE siswa SET
            nama_siswa = '$nama_siswa',
            asal_sekolah = '$asal_sekolah',
            jenis_kelamin = '$jenis_kelamin',
            nomor_phone = '$nomor_phone',
            foto = '$foto'
            WHERE nis = '$nis'";

        if (!mysqli_query($conn, $query)) {
            die("Query error: " . mysqli_error($conn));
        }

        return mysqli_affected_rows($conn);
    }
}

//hapus siswa
if (!function_exists('delete_siswa')) {
    function delete_siswa($nis)
    {
        global $conn;

        //query hapus data akun
        $query = "DELETE FROM siswa WHERE nis = '$nis'";

        if (!mysqli_query($conn, $query)) {
            die("Query error: " . mysqli_error($conn));
        }

        return mysqli_affected_rows($conn);


    }
}



//edit durasi

// Update durasi PKL
if (!function_exists('ubah_durasi')) {
    function ubah_durasi($post)
    {
        global $conn;

        $id_pkl          = (int) $post['id_pkl'];
        $nis             = mysqli_real_escape_string($conn, htmlspecialchars($post['nis']));
        $tanggal_mulai   = mysqli_real_escape_string($conn, htmlspecialchars($post['tanggal_mulai']));
        $tanggal_selesai = mysqli_real_escape_string($conn, htmlspecialchars($post['tanggal_selesai']));

        $query = "UPDATE durasi_pkl SET 
                    nis = '$nis', 
                    tanggal_mulai = '$tanggal_mulai', 
                    tanggal_selesai = '$tanggal_selesai'
                  WHERE id_pkl = $id_pkl";

        if (!mysqli_query($conn, $query)) {
            die("Query error: " . mysqli_error($conn));
        }

        return mysqli_affected_rows($conn);
    }
}


//hapus durasi
// hapus durasi
if (!function_exists('hapus_durasi')) {
    function hapus_durasi($id_pkl) {
        global $conn;
        $query = "DELETE FROM durasi_pkl WHERE id_pkl = $id_pkl";
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }
}


//createlaporan
if (!function_exists('create_laporan')) {
    function create_laporan($data)
    {
        global $conn;

        $nis = htmlspecialchars($data['nis']);
        $link_file_laporan = htmlspecialchars($data['link_file_laporan']);
        $link_file_project = htmlspecialchars($data['link_file_project']);

        $query = "INSERT INTO laporan (nis, link_file_laporan, link_file_project) 
                VALUES ('$nis', '$link_file_laporan', '$link_file_project')";

        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }
}


//edit laporan
if (!function_exists('update_laporan')) {
    function update_laporan($data){
        global $conn;

        $id_laporan        = (int)$data['id_laporan'];
        $link_file_laporan = htmlspecialchars($data['link_file_laporan']);
        $link_file_project = htmlspecialchars($data['link_file_project']);

        $query = "UPDATE laporan 
                SET link_file_laporan = '$link_file_laporan',
                    link_file_project = '$link_file_project'
                WHERE id_laporan = $id_laporan";

        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }
}

//hapus laporan
if (!function_exists('hapus_laporan')) {
    function hapus_laporan($id)
    {
        global $conn;
        $id = intval($id);
        $query = "DELETE FROM laporan WHERE id_laporan = $id";
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }
}


// createnilai
if (!function_exists('create_nilai')) {
    function create_nilai($data)
    {
        global $conn;

        $nis            = htmlspecialchars($data['nis']);
        $nilai_database = (int)$data['nilai_database'];
        $nilai_web      = (int)$data['nilai_web'];
        $nilai_android  = (int)$data['nilai_android'];
        $nilai_gamedev  = (int)$data['nilai_gamedev'];

        $query = "INSERT INTO nilai (nis, nilai_database, nilai_web, nilai_android, nilai_gamedev) 
                  VALUES ('$nis', '$nilai_database', '$nilai_web', '$nilai_android', '$nilai_gamedev')";

        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }
}
