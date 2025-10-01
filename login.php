<?php
session_start();
include "config/app.php";

if (isset($_POST['login'])) {
    // Ambil response reCAPTCHA
    $recaptchaResponse = $_POST['g-recaptcha-response'];
    $secretKey = "6Lf8XdIrAAAAAOJwAXh6sxnBlMqFH0R6I9MVZYl7"; // Ganti dengan secret key kamu
    $userIP = $_SERVER['REMOTE_ADDR'];

    // Kirim request ke Google untuk verifikasi
    $verifyResponse = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse&remoteip=$userIP");
    $responseData = json_decode($verifyResponse);

    if ($responseData->success) {
        // Kalau lolos reCAPTCHA baru cek username & password
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = md5($_POST['password']); // nanti lebih baik ganti password_hash

        $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
        $data  = mysqli_fetch_assoc($query);

        if ($data) {
            // simpan session
            $_SESSION['login']   = true;
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama']    = $data['nama'];
            $_SESSION['role']    = $data['role']; // bisa 'admin' atau 'siswa'

            // kalau siswa, simpan NIS juga
            if ($data['role'] === 'siswa') {
                $_SESSION['nis'] = $data['nis'];
            }

            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('Login gagal! Username/Password salah.');</script>";
        }
    } else {
        echo "<script>alert('Verifikasi reCAPTCHA gagal, coba lagi.');</script>";
    }
}
?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <link href="assets-img/p4tk.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('assets-img/bg.webp')
        }
        .login-container {
            background: #ebeaeaff;
            padding: 30px;
            padding-inline: 10vh;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            height: 80vh
        }
        .login-container .form-floating input {
            border-radius: 10px;
            width: 60vh;
        }
        .login-container .btn-primary {
            border-radius: 10px;
            border: none;
        }
        .login-container .btn-primary:hover {
            background: #2575ff;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <img src="assets-img/p4tk.png" alt="Logo" width="100" class="mb-3">
        <h2 class="mb-4">Silahkan Login</h2>

        <form action="" method="POST">
            <div class="form-floating mb-3">
                <input type="text" name="username" class="form-control" id="floatingInput" placeholder="Username" required>
                <label for="floatingInput"><i class="fas fa-user"></i> Username</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword"><i class="fas fa-lock"></i> Password</label>
            </div>

            <!-- reCAPTCHA -->
            <div class="mb-3" style="justify-items:center;">
                <div class="g-recaptcha" data-sitekey="6Lf8XdIrAAAAAJByWqCEnRXLL8VqR7LPuBLGgEDJ"></div>
            </div>

            <button class="w-100 btn btn-lg btn-primary rounded-pill" type="submit" name="login">Login</button>
        </form>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
