<?php
include '../../../config/connection.php';
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid!'); window.location.href='index.php';</script>";
    exit;
}

$id = (int)$_GET['id'];
$query = "
SELECT 
    l.id_lelang,
    b.nama_barang,
    b.harga_awal,
    p.nama_petugas,
    l.status,
    l.created_at,

    -- ambil penawaran tertinggi berdasarkan BARANG
    (
        SELECT MAX(h.penawaran_harga)
        FROM history_lelang h
        WHERE h.id_barang = b.id_barang
    ) AS penawaran_tertinggi,

    -- ambil nama user penawar tertinggi
    (
        SELECT m.nama_lengkap
        FROM history_lelang h
        JOIN tb_masyarakat m ON h.id_user = m.id_user
        WHERE h.id_barang = b.id_barang
        ORDER BY h.penawaran_harga DESC
        LIMIT 1
    ) AS nama_user

FROM tb_lelang l
JOIN tb_barang b ON l.id_barang = b.id_barang
JOIN tb_petugas p ON l.id_petugas = p.id_petugas
WHERE l.id_lelang = $id
";



$result = mysqli_query($connect, $query) or die(mysqli_error($connect));

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);
?>

<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5>Detail Data Lelang</h5>
                        <a href="./cetak_laporan_lelang.php?id=<?= $data['id_lelang'] ?>" target="_blank" class="btn btn-success">Cetak Laporan</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Nama Barang</th>
                                <td><?= htmlspecialchars($data['nama_barang']) ?></td>
                            </tr>
                            <tr>
                                <th>Nama User</th>
                                <td><?= htmlspecialchars($data['nama_user']) ?></td>
                            </tr>
                            <tr>
                                <th>Nama Petugas</th>
                                <td><?= htmlspecialchars($data['nama_petugas']) ?></td>
                            </tr>
                            <tr>
                                <th>Harga awal</th>
                                <td>Rp <?= number_format((int)$data['harga_awal'], 0, ',', '.') ?></td>

                            </tr>
                            <tr>
                                <th>Penawaran Tertinggi</th>
                                <td>
                                    <?= $data['penawaran_tertinggi'] !== null
                                        ? 'Rp ' . number_format($data['penawaran_tertinggi'], 0, ',', '.')
                                        : 'Belum ada penawaran'
                                    ?>
                                </td>
                            </tr>

                            <tr>
                                <th>Created At</th>
                                <td><?= date('d M Y H:i:s', strtotime($data['created_at'])) ?></td>
                            </tr>
                        </table>
                        <a href="index.php" class="btn btn-primary mt-3">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partial/footer.php';
include '../../partial/script.php';
?>