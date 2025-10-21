<?php
include '../../app.php';

if (!isset($_GET['id_barang'])) {
    echo "
    <script>
    alert('Bias Tidak Memilih Ini');
    window.location.href='../../pages/barang/index.php';
    </script>
    ";
    exit;
}

$id_barang = (int) $_GET['id_barang'];
$qSelect = "SELECT * FROM tb_barang WHERE id_barang='$id_barang'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));
$barang = $result->fetch_object();

if (!$barang) {
    exit ('Data Tidak Ditemukan');
}
?>
