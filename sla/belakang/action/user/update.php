<?php
include '../../app.php';

if (!isset($_GET['id_petugas'])) {
    echo "
    <script>
        alert('Bias Tidak Memilih Ini');
        window.location.href='../../pages/user/index.php';
    </script>";
    exit;
}

$id_petugas = (int) $_GET['id_petugas'];

$qSelect = "SELECT * FROM tb_petugas WHERE id_petugas='$id_petugas'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));
$user = $result->fetch_object();

if (!$user) {
    exit('Data Tidak Ditemukan');
}

if (isset($_POST['tombol'])) {
    $nama_petugas = escapeString($_POST['nama_petugas']);
    $email        = escapeString($_POST['email']);
    $role         = escapeString($_POST['role']);

    // 🔹 Cek email apakah sudah dipakai user lain
    $cekEmail = mysqli_query(
        $connect,
        "SELECT id_petugas FROM tb_petugas WHERE email='$email' AND id_petugas != '$id_petugas'"
    );
    if (mysqli_num_rows($cekEmail) > 0) {
        echo "
        <script>
            alert('Email sudah digunakan oleh user lain!');
            window.history.back();
        </script>";
        exit;
    }

    // 🔹 Update data
    $qUpdate = "UPDATE tb_petugas 
                SET nama_petugas='$nama_petugas',
                    email='$email', 
                    role='$role' 
                WHERE id_petugas='$id_petugas'";

    if (mysqli_query($connect, $qUpdate)) {
        echo "
        <script>
            alert('Data Berhasil Diubah');
            window.location.href='../../pages/user/index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data Gagal Diubah: " . mysqli_error($connect) . "');
            window.location.href='../../pages/user/edit.php?id_petugas=$id_petugas';
        </script>";
    }
}
?>
