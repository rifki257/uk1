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
    m.nama_lengkap AS nama_user,
    p.nama_petugas
FROM tb_lelang l
JOIN tb_barang b ON l.id_barang = b.id_barang
JOIN tb_masyarakat m ON l.id_user = m.id_user
JOIN tb_petugas p ON l.id_petugas = p.id_petugas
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
                                        <th>user</th>
                                        <th>petugas</th>
                                        <th style="width: 25%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($item = $result->fetch_object()):
                                    ?>
                                        <tr class="align-middle text-center">
                                            <td><?= $no ?></td>
                                            <td class="text-capitalize"><?= $item->nama_barang ?></td>
                                            <td><?= $item->nama_user ?></td>
                                            <td><?= $item->nama_petugas ?></td>
                                            <td>
                                                <!-- <a href="edit.php?id=<?= $item->id_lelang ?>" class="btn btn-warning text-white">Ubah</a> -->
                                                <a href="./detail.php?id=<?= $item->id_lelang ?>" class="btn btn-secondary text-white">Detail</a>
                                                <!-- <a href="../../action/wlgl/delete.php?id=<?= $item->id_lelang ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin')">Hapus</a> -->
                                            </td>
                                        </tr>
                                    <?php
                                        $no++;
                                    endwhile;
                                    ?>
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