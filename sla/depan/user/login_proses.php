<?php
session_start();
include '../../config/connection.php'; // sesuaikan path ke koneksi DB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $username = mysqli_real_escape_string($connect, trim($_POST['username']));
    $password = trim($_POST['password']);

    // Query cek user (username atau email)
    $query  = "SELECT * FROM tb_masyarakat WHERE username='$username' OR email='$username' LIMIT 1";
    $result = mysqli_query($connect, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        $dbPassword = $user['password'];

        // ✅ Cek apakah password di DB sudah hash (biasanya panjang > 50)
        if (strlen($dbPassword) > 50) {
            $isValid = password_verify($password, $dbPassword);
        } else {
            // fallback: password masih plain text
            $isValid = ($password === $dbPassword);
        }

        if ($isValid) {
            // Set session login
            $_SESSION['id_user']      = $user['id_user'];       // pastikan nama kolom sesuai di DB
            $_SESSION['username']     = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

            // Redirect ke dashboard
            header("Location: ..    /index.php");
            exit;
        } else {
            // Password salah
            header("Location: ../../pages/anu_mas/login.php?error=Password salah");
            exit;
        }
    } else {
        // User tidak ditemukan
        header("Location: ../../pages/anu_mas/login.php?error=User tidak ditemukan");
        exit;
    }
} else {
    // Jika akses langsung tanpa POST
    header("Location: ../../pages/anu_mas/login.php?error=Akses tidak valid");
    exit;
}
