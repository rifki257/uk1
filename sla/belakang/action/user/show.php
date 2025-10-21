<?php
include '../../app.php';

if (!isset($_GET['id_petugas'])) {
    echo "
    <script>
    alert('Bias Tidak Memilih Ini');
    window.location.href='../../pages/user/index.php';
    </script>
    ";
    exit;
}

$id_petugas = (int) $_GET['id_petugas'];
$qSelect = "SELECT * FROM tb_petugas WHERE id_petugas='$id_petugas'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));
$user = $result->fetch_object();

if (!$user) {
    exit ('Data Tidak Ditemukan');
}
?>
