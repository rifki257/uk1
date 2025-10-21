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

// Jumlah data per halaman
$limit = 10;

// Ambil halaman dari query string, default halaman 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung offset
$offset = ($page - 1) * $limit;

// Hitung total data
$totalQuery = "SELECT COUNT(*) AS total FROM tb_petugas";
$totalResult = mysqli_query($connect, $totalQuery) or die(mysqli_error($connect));
$totalRow = mysqli_fetch_assoc($totalResult);
$totalData = $totalRow['total'];

// Hitung total halaman
$totalPages = ceil($totalData / $limit);

// Query data dengan limit dan offset
$tb_petugas = "SELECT * FROM tb_petugas LIMIT $limit OFFSET $offset";
$result = mysqli_query($connect, $tb_petugas) or die(mysqli_error($connect));
?>

<div class="container">
    <div class="page-inner">
        <div class="row mx-3 mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="text-capitalize">tabel user</h5>
                        <a href="./buat.php" class="btn btn-success text-capitalize">Buat user</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-capitalize text-center">
                                        <th>no</th>
                                        <th>nama</th>
                                        <th>email</th>
                                        <th>role</th>
                                        <th>aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Nomor urut disesuaikan dengan halaman sekarang
                                    $no = $offset + 1;
                                    while ($item = $result->fetch_object()):
                                    ?>
                                    <tr class="text-center">
                                        <td><?= $no ?></td>
                                        <td><?= htmlspecialchars($item->nama_petugas) ?></td>
                                        <td><?= htmlspecialchars($item->email) ?></td>
                                        <td><?= htmlspecialchars($item->role) ?></td>
                                        <td>
                                            <a href="./edit.php?id_petugas=<?= $item->id_petugas ?>" class="btn btn-warning text-white">Ubah</a>
                                            <a href="../../action/user/hapus.php?id_petugas=<?= $item->id_petugas ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin hapus?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                        $no++;
                                    endwhile;
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <nav>
                            <ul class="pagination justify-content-center">
                                <!-- Previous button -->
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page - 1 ?>" tabindex="-1">Previous</a>
                                </li>

                                <!-- Nomor halaman -->
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <!-- Next button -->
                                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                                </li>
                            </ul>
                        </nav>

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
