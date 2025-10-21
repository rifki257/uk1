<?php
include '../../config/connection.php'; // sesuaikan path

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username     = $_POST['username'];
    $email        = $_POST['email'];
    $telp         = $_POST['telp'];
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // cek username/email duplikat
    $cek = mysqli_query($connect, "SELECT id_user FROM tb_masyarakat WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username atau Email sudah terdaftar'); window.history.back();</script>";
        exit;
    }

    $query = "INSERT INTO tb_masyarakat (nama_lengkap, username, email, password, telp) 
                VALUES ('$nama_lengkap','$username','$email','$password','$telp')";

    if (mysqli_query($connect, $query)) {
        echo "<script>alert('Registrasi berhasil, silakan login!'); 
        window.location.href='../userakses/login.php';
</script>";
    } else {
        echo "<script>alert('Registrasi gagal: " . mysqli_error($connect) . "'); window.history.back();</script>";
    }
}
?>