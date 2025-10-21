<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $nama_petugas = escapeString($_POST['nama_petugas']);
    $email        = escapeString($_POST['email']);
    $password     = escapeString($_POST['password']);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role         = escapeString($_POST['role']);

    // 🔹 Cek apakah email sudah ada
    $cekEmail = mysqli_query($connect, "SELECT id_petugas FROM tb_petugas WHERE email='$email'");
    if (mysqli_num_rows($cekEmail) > 0) {
        echo "
        <script>
            alert('Email sudah digunakan, silakan pakai email lain!');
            window.history.back();
        </script>";
        exit;
    }


    // 🔹 Insert data baru
    $qInsert = "INSERT INTO tb_petugas(nama_petugas, email, password, role) 
                VALUES('$nama_petugas','$email','$hashedPassword','$role')";

    if (mysqli_query($connect, $qInsert)) {
        echo "
        <script>
            alert('Data Berhasil Ditambah');
            window.location.href = '../../pages/user/index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data Gagal Ditambah: " . mysqli_error($connect) . "');
            window.location.href = '../../pages/user/buat.php';
        </script>";
    }
} else {
    echo "
    <script>
        alert('Form tidak valid!');
        window.location.href = '../../pages/user/buat.php';
    </script>";
}
