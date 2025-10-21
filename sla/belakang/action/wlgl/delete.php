<?php
include '../../app.php';
include './show.php';

// Validasi data wlgl
if (!isset($wlgl) || !$wlgl) {
    echo "<script>alert('Data tidak ditemukan');window.location.href='../../pages/wlgl/index.php';</script>";
    exit;
}

// Hapus data wlgl
$qDelete = "DELETE FROM tb_lelang WHERE id_lelang='$wlgl->id_lelang'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if($result) {
    echo "<script>
    alert('Data berhasil dihapus');
    window.location.href = '../../pages/wlgl/index.php';
    </script>";
} else {
    echo "<script>
    alert('Data gagal dihapus');
    window.location.href = '../../pages/wlgl/index.php';
    </script>";
}
?>