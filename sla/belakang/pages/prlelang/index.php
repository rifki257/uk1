<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../../pages/anu_mas/login.php");
    exit();
}
include '../../../config/connection.php';
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';

// === Konfigurasi Pagination per kategori ===
$limit = 3;

// Page dan search untuk "car"
$pageCar = isset($_GET['page_car']) ? (int) $_GET['page_car'] : 1;
$startCar = ($pageCar - 1) * $limit;

// Page dan search untuk "motor"
$pageMotor = isset($_GET['page_motor']) ? (int) $_GET['page_motor'] : 1;
$startMotor = ($pageMotor - 1) * $limit;

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($connect, $_GET['search']) : "";

// Tab aktif (default 'car')
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'car';

$whereCar = "WHERE b.filter = 'car'";
$whereMotor = "WHERE b.filter = 'motor'";

if (!empty($search)) {
    $searchCondition = " AND (m.nama_lengkap LIKE '%$search%' OR b.nama_barang LIKE '%$search%')";
    $whereCar .= $searchCondition;
    $whereMotor .= $searchCondition;
}

// Total data dan halaman untuk Car
$totalQueryCar = mysqli_query($connect, "
    SELECT COUNT(*) as total 
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    JOIN tb_barang b ON h.id_barang = b.id_barang
    $whereCar
");
$totalDataCar = mysqli_fetch_assoc($totalQueryCar)['total'];
$totalPageCar = ceil($totalDataCar / $limit);

// Total data dan halaman untuk Motor
$totalQueryMotor = mysqli_query($connect, "
    SELECT COUNT(*) as total 
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    JOIN tb_barang b ON h.id_barang = b.id_barang
    $whereMotor
");
$totalDataMotor = mysqli_fetch_assoc($totalQueryMotor)['total'];
$totalPageMotor = ceil($totalDataMotor / $limit);

// Query data Car
$sqlCar = "
    SELECT h.*, m.nama_lengkap, b.nama_barang, b.harga_awal
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    JOIN tb_barang b ON h.id_barang = b.id_barang
    $whereCar
    ORDER BY h.created_at DESC 
    LIMIT $startCar, $limit
";
$resultCar = mysqli_query($connect, $sqlCar) or die(mysqli_error($connect));

// Query data Motor
$sqlMotor = "
    SELECT h.*, m.nama_lengkap, b.nama_barang, b.harga_awal
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    JOIN tb_barang b ON h.id_barang = b.id_barang
    $whereMotor
    ORDER BY h.created_at DESC 
    LIMIT $startMotor, $limit
";
$resultMotor = mysqli_query($connect, $sqlMotor) or die(mysqli_error($connect));

?>

<style>
    .col-12 {
        margin-top: 100px;
        margin-bottom: 50px;
    }

    .card-body {
        min-height: 400px;
    }

    .table-responsive {
        margin-top: 20px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <!-- Search Form -->
            <form method="GET" class="mb-4 d-flex" role="search">
                <input type="hidden" name="tab" value="<?= htmlspecialchars($activeTab) ?>">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control me-2" placeholder="Cari Nama User atau Nama Barang...">
                <button type="submit" class="btn btn-primary me-2">Cari</button>
                <a href="?tab=<?= $activeTab ?>&page_car=1&page_motor=1" class="btn btn-secondary">Reset</a>
            </form>

            <!-- Nav Tabs -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link <?= ($activeTab === 'car') ? 'active' : '' ?>" href="?tab=car&search=<?= urlencode($search) ?>&page_car=<?= $pageCar ?>&page_motor=<?= $pageMotor ?>" role="tab" aria-selected="<?= ($activeTab === 'car') ? 'true' : 'false' ?>">Car</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link <?= ($activeTab === 'motor') ? 'active' : '' ?>" href="?tab=motor&search=<?= urlencode($search) ?>&page_car=<?= $pageCar ?>&page_motor=<?= $pageMotor ?>" role="tab" aria-selected="<?= ($activeTab === 'motor') ? 'true' : 'false' ?>">Motor</a>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="myTabContent">
                <!-- Car Tab -->
                <div class="tab-pane fade <?= ($activeTab === 'car') ? 'show active' : '' ?>" role="tabpanel">

                    <div class="card">
                        <div class="card-header">
                            <h5>Data Penawaran Lelang - Car</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama User</th>
                                            <th>Nama Barang</th>
                                            <th>Harga Awal</th>
                                            <th>Penawaran</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $noCar = $startCar + 1;
                                        if ($totalDataCar == 0) {
                                            echo '<tr><td colspan="7">Data tidak ditemukan</td></tr>';
                                        } else {
                                            while ($item = $resultCar->fetch_object()):
                                        ?>
                                                <tr>
                                                    <td><?= $noCar ?></td>
                                                    <td><?= htmlspecialchars($item->nama_lengkap) ?></td>
                                                    <td><?= htmlspecialchars($item->nama_barang) ?></td>
                                                    <td><?= number_format($item->harga_awal, 0, ',', '.') ?></td>
                                                    <td>Rp <?= number_format($item->penawaran_harga, 0, ',', '.') ?></td>
                                                    <td><?= $item->created_at ?></td>
                                                    <td>
                                                        <a href="../../action/prlelang/hapus.php?id=<?= $item->id_history ?>"
                                                            class="btn btn-danger"
                                                            onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>

                                                    </td>
                                                </tr>
                                        <?php
                                                $noCar++;
                                            endwhile;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination Car -->
                            <nav>
                                <ul class="pagination justify-content-center">
                                    <li class="page-item <?= ($pageCar <= 1) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?tab=car&search=<?= urlencode($search) ?>&page_car=<?= $pageCar - 1 ?>&page_motor=<?= $pageMotor ?>">«</a>
                                    </li>

                                    <?php for ($i = 1; $i <= $totalPageCar; $i++): ?>
                                        <li class="page-item <?= ($i == $pageCar) ? 'active' : '' ?>">
                                            <a class="page-link" href="?tab=car&search=<?= urlencode($search) ?>&page_car=<?= $i ?>&page_motor=<?= $pageMotor ?>"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>

                                    <li class="page-item <?= ($pageCar >= $totalPageCar) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?tab=car&search=<?= urlencode($search) ?>&page_car=<?= $pageCar + 1 ?>&page_motor=<?= $pageMotor ?>">»</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Motor Tab -->
                <div class="tab-pane fade <?= ($activeTab === 'motor') ? 'show active' : '' ?>" role="tabpanel">

                    <div class="card">
                        <div class="card-header">
                            <h5>Data Penawaran Lelang - Motor</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama User</th>
                                            <th>Nama Barang</th>
                                            <th>Harga Awal</th>
                                            <th>Penawaran</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $noMotor = $startMotor + 1;
                                        if ($totalDataMotor == 0) {
                                            echo '<tr><td colspan="7">Data tidak ditemukan</td></tr>';
                                        } else {
                                            while ($item = $resultMotor->fetch_object()):
                                        ?>
                                                <tr>
                                                    <td><?= $noMotor ?></td>
                                                    <td><?= htmlspecialchars($item->nama_lengkap) ?></td>
                                                    <td><?= htmlspecialchars($item->nama_barang) ?></td>
                                                    <td><?= number_format($item->harga_awal, 0, ',', '.') ?></td>
                                                    <td>Rp <?= number_format($item->penawaran_harga, 0, ',', '.') ?></td>
                                                    <td><?= $item->created_at ?></td>
                                                    <td>
                                                        <a href="../../action/prlelang/hapus.php?id=<?= $item->id_history ?>&tab=motor&page_car=<?= $pageCar ?>&page_motor=<?= $pageMotor ?>&search=<?= urlencode($search) ?>"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                                    </td>
                                                </tr>
                                        <?php
                                                $noMotor++;
                                            endwhile;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination Motor -->
                            <nav>
                                <ul class="pagination justify-content-center">
                                    <li class="page-item <?= ($pageMotor <= 1) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?tab=motor&search=<?= urlencode($search) ?>&page_car=<?= $pageCar ?>&page_motor=<?= $pageMotor - 1 ?>">«</a>
                                    </li>

                                    <?php for ($i = 1; $i <= $totalPageMotor; $i++): ?>
                                        <li class="page-item <?= ($i == $pageMotor) ? 'active' : '' ?>">
                                            <a class="page-link" href="?tab=motor&search=<?= urlencode($search) ?>&page_car=<?= $pageCar ?>&page_motor=<?= $i ?>"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>

                                    <li class="page-item <?= ($pageMotor >= $totalPageMotor) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?tab=motor&search=<?= urlencode($search) ?>&page_car=<?= $pageCar ?>&page_motor=<?= $pageMotor + 1 ?>">»</a>
                                    </li>
                                </ul>
                            </nav>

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