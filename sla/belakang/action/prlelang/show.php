<?php
include '../../../config/connection.php'; // Ubah sesuai struktur foldermu

// Cek apakah ID ada di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "
        <script>
            alert('ID tidak valid.');
            window.location.href='../../pages/prlelang/index.php';
        </script>
    ";
    exit;
}

$id = (int)$_GET['id'];

// Ambil data dari database
$query = "
    SELECT h.*, m.nama_lengkap, b.nama_barang, b.harga_awal
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    JOIN tb_barang b ON h.id_barang = b.id_barang
    WHERE h.id_history = $id
";
$result = mysqli_query($connect, $query);

// Validasi hasil
if (!$result || mysqli_num_rows($result) == 0) {
    echo "
        <script>
            alert('Data tidak ditemukan.');
            window.location.href='../../pages/prlelang/index.php';
        </script>
    ";
    exit;
}

$data = mysqli_fetch_assoc($result);
?>

<!-- Tampilkan data -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Detail Penawaran</title>
    <link rel="stylesheet" href="../../../assets/css/bootstrap.min.css"> <!-- Sesuaikan jika pakai template -->
</head>

<body class="container mt-5">

    <h2>Detail Penawaran</h2>
    <table class="table table-bordered mt-4">
        <tr>
            <th>ID History</th>
            <td><?= $data['id_history'] ?></td>
        </tr>
        <tr>
            <th>Nama User</th>
            <td><?= htmlspecialchars($data['nama_lengkap']) ?></td>
        </tr>
        <tr>
            <th>Nama Barang</th>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
        </tr>
        <tr>
            <th>Harga Awal</th>
            <td>Rp <?= number_format($data['harga_awal'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Penawaran</th>
            <td>Rp <?= number_format($data['penawaran_harga'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Tanggal Penawaran</th>
            <td><?= $data['created_at'] ?></td>
        </tr>
    </table>

    <a href="../../pages/prlelang/index.php" class="btn btn-secondary">Kembali</a>

</body>

</html>