<?php
session_start();
include '../../../config/connection.php'; // sesuaikan path

$nama_petugas = $_POST['nama_petugas'];
$password     = $_POST['password'];

// Cek user di database
$query = "SELECT * FROM tb_petugas WHERE nama_petugas='$nama_petugas' LIMIT 1";
$result = mysqli_query($connect, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

    // cek password dengan password_verify (karena di DB pakai password_hash)
    if (password_verify($password, $user['password'])) {
        $_SESSION['nama_petugas'] = $user['nama_petugas'];
        $_SESSION['id_petugas']   = $user['id_petugas'];
        $_SESSION['role']         = $user['role'];

        header("Location: ../../pages/dashboard/index.php");
        exit;
    } else {
        header("Location: ../../pages/anu_mas/login.php?error=Password salah");
        exit;
    }
} else {
    header("Location: ../../pages/anu_mas/login.php?error=User tidak ditemukan");
    exit;
}
