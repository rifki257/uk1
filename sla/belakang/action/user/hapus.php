<?php
include '../../app.php';
include './show.php';

$id = $user->id_petugas;

// Cek apakah petugas digunakan di tb_lelang
$qCheck = "SELECT COUNT(*) as total FROM tb_lelang WHERE id_petugas = '$id'";
$rCheck = mysqli_query($connect, $qCheck);
$totalUsed = mysqli_fetch_assoc($rCheck)['total'];

if ($totalUsed > 0) {
    echo "
    <script>
    alert('Petugas tidak bisa dihapus karena masih digunakan di data lelang.');
    window.location.href='../../pages/user/index.php';
    </script>
    ";
    exit;
}

// Lanjut hapus
$qDelete = "DELETE FROM tb_petugas WHERE id_petugas = '$id'";
$result = mysqli_query($connect, $qDelete);

if ($result) {
    echo "
    <script>
    alert('Data Berhasil Dihapus');
    window.location.href='../../pages/user/index.php';
    </script>
    ";
} else {
    echo "
    <script>
    alert('Data Gagal Dihapus');
    window.location.href='../../pages/user/index.php';
    </script>
    ";
}
