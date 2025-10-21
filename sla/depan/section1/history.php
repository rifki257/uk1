<?php
session_start();
include '../../config/connection.php';

if (!isset($_GET['id_barang'])) {
    die('ID barang tidak ditemukan.');
}

$id_barang = intval($_GET['id_barang']);
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'car';

// Ambil data barang (optional)
$sqlBarang = "SELECT nama_barang FROM tb_barang WHERE id_barang = $id_barang";
$resultBarang = mysqli_query($connect, $sqlBarang);
if (!$resultBarang || mysqli_num_rows($resultBarang) == 0) {
    die('Barang tidak ditemukan.');
}
$barang = mysqli_fetch_object($resultBarang);

// Query histori
$sqlHistori = "
    SELECT h.id_history, m.nama_lengkap, h.penawaran_harga, h.created_at 
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    WHERE h.id_barang = $id_barang
    ORDER BY h.created_at DESC
";
$resultHistori = mysqli_query($connect, $sqlHistori);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Histori Lelang - <?= htmlspecialchars($barang->nama_barang) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <h2 class="mb-4">Histori Lelang: <?= htmlspecialchars($barang->nama_barang) ?></h2>
        <a href="../index.php?filter=<?= htmlspecialchars($filter) ?>#lelang" class="btn btn-secondary mb-3">Kembali ke Lelang</a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Penawaran Harga</th>
                        <th>Tanggal Penawaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultHistori) == 0): ?>
                        <tr>
                            <td colspan="4">Belum ada penawaran untuk barang ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_object($resultHistori)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row->nama_lengkap) ?></td>
                                <td>Rp <?= number_format($row->penawaran_harga, 0, ',', '.') ?></td>
                                <td><?= date('d-m-Y H:i:s', strtotime($row->created_at)) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>