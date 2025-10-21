<?php
include '../../app.php';

if (!isset($_GET['id'])) {
    echo "
    <script>
    alert('Bias Tidak Memilih Ini');
    window.location.href='../../pages/sosmed/index.php';
    </script>
    ";
    exit;
}

$id = (int) $_GET['id'];
$qSelect = "SELECT * FROM sosmed WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));
$sosmed = $result->fetch_object();

if (!$sosmed) {
    exit ('Data Tidak Ditemukan');
}
?>
