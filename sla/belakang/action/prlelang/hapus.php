<?php
include '../../../config/connection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('ID tidak valid.');
        window.location.href='../../pages/prlelang/index.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];
$tab = $_GET['tab'] ?? 'car';
$page_car = $_GET['page_car'] ?? 1;
$page_motor = $_GET['page_motor'] ?? 1;
$search = $_GET['search'] ?? '';

// Hapus data
$query = "DELETE FROM history_lelang WHERE id_history = $id";
$result = mysqli_query($connect, $query);

$redirectUrl = "../../pages/prlelang/index.php?tab=$tab&page_car=$page_car&page_motor=$page_motor&search=" . urlencode($search);

if ($result) {
    echo "<script>
        alert('Data berhasil dihapus.');
        window.location.href='$redirectUrl';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data.');
        window.location.href='$redirectUrl';
    </script>";
}
?>
