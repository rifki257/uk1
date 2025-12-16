<?php
session_start();
if (!isset($_SESSION['nama_petugas'])) {
    header("Location: ../anu_mas/login.php?error=Silakan login dulu");
    exit;
}
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';
include '../../../config/connection.php';

$tb_lelang = "
SELECT 
    l.id_lelang,
    b.nama_barang,
    u.nama_lengkap AS nama_user,
    hl.penawaran_harga AS tawaran_tertinggi,
    p.nama_petugas
FROM tb_lelang l
JOIN tb_barang b 
    ON l.id_barang = b.id_barang
JOIN tb_petugas p 
    ON l.id_petugas = p.id_petugas

-- ambil tawaran tertinggi per BARANG
LEFT JOIN (
    SELECT id_barang, MAX(penawaran_harga) AS max_tawaran
    FROM history_lelang
    GROUP BY id_barang
) ht ON b.id_barang = ht.id_barang

-- ambil history sesuai tawaran tertinggi
LEFT JOIN history_lelang hl
    ON hl.id_barang = ht.id_barang
    AND hl.penawaran_harga = ht.max_tawaran

-- ambil user penawar tertinggi
LEFT JOIN tb_masyarakat u 
    ON hl.id_user = u.id_user

ORDER BY l.id_lelang DESC
";





$result = mysqli_query($connect, $tb_lelang) or die(mysqli_error($connect));
?>
<!-- conntent -->
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="text-capitalize">Kontak</h5>
                        <a href="./buat.php" class="btn btn-primary">Tambah Data</a>
                    </div>
                    <div class="card-body mb-5">
                        <div class="tabel-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-capitalize text-center">
                                        <th>no</th>
                                        <th>barang</th>
                                        <th>user & penawaran</th>
                                        <th>petugas</th>
                                        <th style="width: 25%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0): ?>
                                        <?php $no = 1; ?>
                                        <?php while ($item = $result->fetch_object()): ?>
                                            <tr class="align-middle text-center">
                                                <td><?= $no++ ?></td>

                                                <td class="text-capitalize">
                                                    <?= htmlspecialchars($item->nama_barang) ?>
                                                </td>
                                                <td>
                                                    <?php if ($item->nama_user): ?>
                                                        <?= htmlspecialchars($item->nama_user) ?><br>
                                                        <strong>
                                                            Rp <?= number_format($item->tawaran_tertinggi, 0, ',', '.') ?>
                                                        </strong>
                                                    <?php else: ?>
                                                        <span class="text-muted">Belum ada penawaran</span>
                                                    <?php endif; ?>
                                                </td>


                                                <td><?= htmlspecialchars($item->nama_petugas) ?></td>

                                                <td>
                                                    <a href="./detail.php?id=<?= $item->id_lelang ?>"
                                                        class="btn btn-secondary btn-sm">
                                                        Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-danger">
                                                Data lelang belum tersedia
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>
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