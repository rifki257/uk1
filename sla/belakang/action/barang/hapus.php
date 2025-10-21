<?php
include '../../app.php';
include './show.php';

$image = '../../../image/barang/';

// Hapus file gambar jika ada
if (!empty($barang->img) && file_exists($image . $barang->img)) {
    unlink($image . $barang->img);
}

// Hapus data dari history_lelang yang berelasi dengan barang ini
$qDeleteHistory = "DELETE FROM history_lelang WHERE id_barang = '$barang->id_barang'";
mysqli_query($connect, $qDeleteHistory) or exit(mysqli_error($connect));

// Hapus data dari tb_lelang yang menggunakan barang ini
$qDeleteLelang = "DELETE FROM tb_lelang WHERE id_barang = '$barang->id_barang'";
mysqli_query($connect, $qDeleteLelang) or exit(mysqli_error($connect));

// Sekarang baru aman hapus dari tb_barang
$qDelete = "DELETE FROM tb_barang WHERE id_barang = '$barang->id_barang'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// Cek hasil
if ($result) {
    echo "
    <script>
    alert('Data Berhasil Dihapus');
    window.location.href='../../pages/barang/index.php';
    </script>
    ";
} else {
    echo "
    <script>
    alert('Data Gagal Dihapus');
    window.location.href='../../pages/barang/index.php';
    </script>
    ";
}
