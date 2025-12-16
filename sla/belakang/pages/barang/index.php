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

// Ambil semua barang motor
$queryMotor = "SELECT * FROM tb_barang WHERE filter='motor' ORDER BY created_at DESC";
$resultMotor = mysqli_query($connect, $queryMotor) or die(mysqli_error($connect));

$queryCar = "SELECT * FROM tb_barang WHERE filter='car' ORDER BY created_at DESC";
$resultCar = mysqli_query($connect, $queryCar) or die(mysqli_error($connect));


$limit = 4; // jumlah data per halaman

// Motor
$pageMotor = isset($_GET['pageMotor']) ? (int)$_GET['pageMotor'] : 1;
$startMotor = ($pageMotor - 1) * $limit;

// Car
$pageCar = isset($_GET['pageCar']) ? (int)$_GET['pageCar'] : 1;
$startCar = ($pageCar - 1) * $limit;

$totalMotorQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_barang WHERE filter='motor'");
$totalMotor = mysqli_fetch_assoc($totalMotorQuery)['total'];
$totalPageMotor = ceil($totalMotor / $limit);

$queryMotor = "SELECT * FROM tb_barang WHERE filter='motor' LIMIT $startMotor, $limit";
$resultMotor = mysqli_query($connect, $queryMotor) or die(mysqli_error($connect));

$totalCarQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_barang WHERE filter='car'");
$totalCar = mysqli_fetch_assoc($totalCarQuery)['total'];
$totalPageCar = ceil($totalCar / $limit);

$queryCar = "SELECT * FROM tb_barang WHERE filter='car' LIMIT $startCar, $limit";
$resultCar = mysqli_query($connect, $queryCar) or die(mysqli_error($connect));

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchSql = $search ? "AND nama_barang LIKE '%" . mysqli_real_escape_string($connect, $search) . "%'" : '';

$totalMotorQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_barang WHERE filter='motor' $searchSql");
$totalMotor = mysqli_fetch_assoc($totalMotorQuery)['total'];
$totalPageMotor = ceil($totalMotor / $limit);

$queryMotor = "SELECT * FROM tb_barang WHERE filter='motor' $searchSql LIMIT $startMotor, $limit";
$resultMotor = mysqli_query($connect, $queryMotor) or die(mysqli_error($connect));

$totalCarQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_barang WHERE filter='car' $searchSql");
$totalCar = mysqli_fetch_assoc($totalCarQuery)['total'];
$totalPageCar = ceil($totalCar / $limit);

$queryCar = "SELECT * FROM tb_barang WHERE filter='car' $searchSql LIMIT $startCar, $limit";
$resultCar = mysqli_query($connect, $queryCar) or die(mysqli_error($connect));
$tb_barang = "SELECT * FROM tb_barang WHERE filter='$filter' AND status_lelang = 1";

?>
<style>
    #home {
        scroll-margin-top: 100px;
    }
</style>
<div id="home" class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <!-- Judul kiri -->
                        <h5 class="text-capitalize mb-0">Daftar Barang</h5>

                        <!-- Form + Tambah di kanan -->
                        <div class="d-flex align-items-center ms-auto mt-2 mt-md-0">
                            <!-- Form pencarian -->
                            <form method="GET" class="d-flex align-items-center me-2">
                                <input type="text" name="search" class="form-control form-control-sm me-2"
                                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                    placeholder="Cari Barang...">

                                <!-- Tombol Cari -->
                                <button class="btn btn-primary btn-sm me-1" type="submit">Cari</button>

                                <!-- Tombol Reset -->
                                <?php if (!empty($_GET['search'])): ?>
                                    <a href="<?= strtok($_SERVER["REQUEST_URI"], '?') ?>" class="btn btn-secondary btn-sm">Reset</a>
                                <?php endif; ?>
                            </form>

                            <!-- Tombol Tambah -->
                            <a href="./buat.php" class="btn btn-success btn-sm">Tambah</a>
                        </div>
                    </div>


                    <div class="card-body">
                        <!-- Nav Tabs -->
                        <ul class="nav nav-tabs" id="barangTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="motor-tab" data-bs-toggle="tab" data-bs-target="#motor" type="button" role="tab" aria-controls="motor" aria-selected="true">Motor</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="car-tab" data-bs-toggle="tab" data-bs-target="#car" type="button" role="tab" aria-controls="car" aria-selected="false">Car</button>
                            </li>
                        </ul>

                        <div class="tab-content mt-3" id="barangTabContent">
                            <!-- Tabel Motor -->
                            <div class="tab-pane fade show active" id="motor" role="tabpanel" aria-labelledby="motor-tab">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="text-center text-capitalize">
                                            <tr>
                                                <th>No</th>
                                                <th>Gambar</th>
                                                <th>Barang</th>
                                                <th>Harga</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            while ($item = $resultMotor->fetch_object()):
                                                $imgList = json_decode($item->img, true);
                                                $img = (is_array($imgList) && count($imgList) > 0) ? $imgList[0] : $item->img;
                                            ?>
                                                <tr class="text-center">
                                                    <td><?= $no ?></td>
                                                    <td><img src="../../../image/barang/<?= htmlspecialchars($img) ?>" alt="gambar" style="height: 50px; width:50px"></td>
                                                    <td><?= htmlspecialchars($item->nama_barang) ?></td>
                                                    <td><?= number_format($item->harga_awal, 0, ',', '.') ?></td>
                                                    <td>
                                                        <div class="form-check form-switch d-flex justify-content-center">
                                                            <?php if ($_SESSION['role'] !== 'admin'): ?>
                                                                <input class="form-check-input toggle-lelang" type="checkbox" data-id="<?= $item->id_barang ?>" <?= $item->status_lelang ? 'checked' : '' ?>>
                                                            <?php else: ?>
                                                                <span class="badge <?= $item->status_lelang ? 'bg-success' : 'bg-secondary' ?>">
                                                                    <?= $item->status_lelang ? 'Aktif' : 'Nonaktif' ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="./edit.php?id_barang=<?= $item->id_barang ?>" class="btn btn-warning text-white">Ubah</a>
                                                        <a href="./detail.php?id_barang=<?= $item->id_barang ?>" class="btn btn-primary">Detail</a>
                                                        <a href="../../action/barang/hapus.php?id_barang=<?= $item->id_barang ?>" class="btn btn-danger">Hapus</a>
                                                    </td>
                                                </tr>
                                            <?php $no++;
                                            endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <nav>
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item <?= ($pageMotor <= 1) ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?pageMotor=<?= $pageMotor - 1 ?>&search=<?= urlencode($search) ?>#motor">«</a>
                                        </li>
                                        <?php for ($i = 1; $i <= $totalPageMotor; $i++): ?>
                                            <li class="page-item <?= ($i == $pageMotor) ? 'active' : '' ?>">
                                                <a class="page-link" href="?pageMotor=<?= $i ?>&search=<?= urlencode($search) ?>#motor"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <li class="page-item <?= ($pageMotor >= $totalPageMotor) ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?pageMotor=<?= $pageMotor + 1 ?>&search=<?= urlencode($search) ?>#motor">»</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <!-- Tabel Car -->
                            <div class="tab-pane fade" id="car" role="tabpanel" aria-labelledby="car-tab">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="text-center text-capitalize">
                                            <tr>
                                                <th>No</th>
                                                <th>Gambar</th>
                                                <th>Barang</th>
                                                <th>Harga</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            while ($item = $resultCar->fetch_object()):
                                                $imgList = json_decode($item->img, true);
                                                $img = (is_array($imgList) && count($imgList) > 0) ? $imgList[0] : $item->img;
                                            ?>
                                                <tr class="text-center">
                                                    <td><?= $no ?></td>
                                                    <td><img src="../../../image/barang/<?= htmlspecialchars($img) ?>" alt="gambar" style="width:50px;"></td>
                                                    <td><?= htmlspecialchars($item->nama_barang) ?></td>
                                                    <td><?= number_format($item->harga_awal, 0, ',', '.') ?></td>
                                                    <td>
                                                        <div class="form-check form-switch d-flex justify-content-center">
                                                            <?php if ($_SESSION['role'] !== 'admin'): ?>
                                                                <input class="form-check-input toggle-lelang" type="checkbox" data-id="<?= $item->id_barang ?>" <?= $item->status_lelang ? 'checked' : '' ?>>
                                                            <?php else: ?>
                                                                <span class="badge <?= $item->status_lelang ? 'bg-success' : 'bg-secondary' ?>">
                                                                    <?= $item->status_lelang ? 'Aktif' : 'Nonaktif' ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="./edit.php?id_barang=<?= $item->id_barang ?>" class="btn btn-warning text-white">Ubah</a>
                                                        <a href="./detail.php?id_barang=<?= $item->id_barang ?>" class="btn btn-primary">Detail</a>
                                                        <a href="../../action/barang/hapus.php?id_barang=<?= $item->id_barang ?>" class="btn btn-danger">Hapus</a>
                                                    </td>
                                                </tr>
                                            <?php $no++;
                                            endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <nav>
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item <?= ($pageCar <= 1) ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?pageCar=<?= $pageCar - 1 ?>&search=<?= urlencode($search) ?>#car">«</a>
                                        </li>
                                        <?php for ($i = 1; $i <= $totalPageCar; $i++): ?>
                                            <li class="page-item <?= ($i == $pageCar) ? 'active' : '' ?>">
                                                <a class="page-link" href="?pageCar=<?= $i ?>&search=<?= urlencode($search) ?>#car"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <li class="page-item <?= ($pageCar >= $totalPageCar) ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?pageCar=<?= $pageCar + 1 ?>&search=<?= urlencode($search) ?>#car">»</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div> <!-- tab-content -->
                    </div> <!-- card-body -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JQuery untuk toggle status lelang -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on("change", ".toggle-lelang", function() {
        let id_barang = $(this).data("id");
        let status = $(this).is(":checked") ? 1 : 0;

        $.ajax({
            url: "../../action/barang/toggle_lelang.php",
            type: "POST",
            data: {
                id_barang: id_barang,
                status: status
            },
            success: function(res) {
                console.log("Status lelang berhasil diubah:", res);
            },
            error: function() {
                alert("Gagal mengubah status lelang");
            }
        });

    });
</script>
<script>
    $(document).ready(function() {
        // Buka tab sesuai hash
        var hash = window.location.hash;
        if (hash) {
            var tab = new bootstrap.Tab(document.querySelector('button[data-bs-target="' + hash + '"]'));
            tab.show();
        }

        // Update hash saat klik tab
        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            history.replaceState(null, null, e.target.getAttribute('data-bs-target'));
        });
    });
</script>


<?php
include '../../partial/footer.php';
include '../../partial/script.php';
?>