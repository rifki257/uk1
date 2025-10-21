<?php
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';
include '../../../config/connection.php';

// Tentukan jumlah data per halaman
$limit = 10;

// Ambil halaman dari query string, default halaman 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung offset untuk query
$offset = ($page - 1) * $limit;

// Hitung total data
$totalQuery = "SELECT COUNT(*) AS total FROM sosmed";
$totalResult = mysqli_query($connect, $totalQuery) or die(mysqli_error($connect));
$totalRow = mysqli_fetch_assoc($totalResult);
$totalData = $totalRow['total'];

// Hitung total halaman
$totalPages = ceil($totalData / $limit);

// Query data dengan limit dan offset
$sosmed = "SELECT * FROM sosmed LIMIT $limit OFFSET $offset";
$result = mysqli_query($connect, $sosmed) or die(mysqli_error($connect));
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
                                        <th>link</th>
                                        <th>aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = $offset + 1;
                                    while ($item = $result->fetch_object()):
                                    ?>
                                        <tr class="text-center">
                                            <td><?= $no ?></td>
                                            <td><?= htmlspecialchars($item->link) ?></td>
                                            <td>
                                                <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning text-white">Ubah</a>
                                                <a href="../../action/sosmed/hapus.php?id=<?= $item->id ?>" class="btn btn-danger">Delete</a>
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
                                <!-- Tombol Previous -->
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page - 1 ?>" tabindex="-1">Previous</a>
                                </li>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <!-- Tombol Next -->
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