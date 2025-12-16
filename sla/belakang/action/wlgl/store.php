<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ================== AMBIL DATA ==================
    $id_barang  = isset($_POST['id_barang']) ? (int) $_POST['id_barang'] : 0;
    $id_user    = isset($_POST['id_user']) ? (int) $_POST['id_user'] : 0;
    $id_petugas = isset($_POST['id_petugas']) ? (int) $_POST['id_petugas'] : 0;

    // ================== VALIDASI ==================
    if ($id_barang <= 0 || $id_user <= 0 || $id_petugas <= 0) {
        echo "
        <script>
            alert('Data tidak lengkap!');
            window.location.href='../../pages/wlgl/buat.php';
        </script>";
        exit;
    }

    // ================== CEK DATA ==================
    $cekBarang  = mysqli_query($connect, "SELECT 1 FROM tb_barang WHERE id_barang='$id_barang'");
    $cekUser    = mysqli_query($connect, "SELECT 1 FROM tb_masyarakat WHERE id_user='$id_user'");
    $cekPetugas = mysqli_query($connect, "SELECT 1 FROM tb_petugas WHERE id_petugas='$id_petugas'");

    if (
        mysqli_num_rows($cekBarang) === 0 ||
        mysqli_num_rows($cekUser) === 0 ||
        mysqli_num_rows($cekPetugas) === 0
    ) {
        echo "
        <script>
            alert('Barang / User / Petugas tidak valid!');
            window.location.href='../../pages/wlgl/buat.php';
        </script>";
        exit;
    }

    // ================== INSERT ==================
    $queryInsert = "
        INSERT INTO tb_lelang (id_barang, id_user, id_petugas)
        VALUES ('$id_barang', '$id_user', '$id_petugas')
    ";

    if (mysqli_query($connect, $queryInsert)) {
        echo "
        <script>
            alert('Data lelang berhasil ditambahkan!');
            window.location.href='../../pages/wlgl/index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Gagal menyimpan data: " . mysqli_error($connect) . "');
            window.location.href='../../pages/wlgl/buat.php';
        </script>";
    }
}
?>
