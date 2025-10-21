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

// --- Konfigurasi pagination ---
$limit = 6; // jumlah data per halaman
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil keyword pencarian dari query string (search)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Bangun kondisi WHERE jika ada keyword pencarian
$where = '';
if ($search !== '') {
    $searchEscaped = mysqli_real_escape_string($connect, $search);
    $where = "WHERE nama_lengkap LIKE '%$searchEscaped%' OR email LIKE '%$searchEscaped%'";
}

// Hitung total data sesuai filter pencarian
$resultTotal = mysqli_query($connect, "SELECT COUNT(*) AS total FROM tb_masyarakat $where");
$rowTotal    = mysqli_fetch_assoc($resultTotal);
$totalData   = $rowTotal['total'];
$totalPages  = ceil($totalData / $limit);

// Ambil data sesuai filter dan halaman
$resultLogin = mysqli_query($connect, "SELECT * FROM tb_masyarakat $where ORDER BY id_user DESC LIMIT $offset, $limit");
?>

<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="text-capitalize mb-0">Tabel User Login</h5>
                        <!-- Form Search + Reset -->
                        <form method="GET" class="d-flex" role="search">
                            <input
                                type="search"
                                name="search"
                                class="form-control me-2"
                                placeholder="Cari nama atau email..."
                                value="<?= htmlspecialchars($search) ?>">
                            <button class="btn btn-primary me-2" type="submit">Search</button>
                            <a href="?page=1" class="btn btn-secondary">Reset</a>
                        </form>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-capitalize text-center">
                                        <th>No</th>
                                        <th>Nama Lengkap</th>
                                        <th>Email</th>
                                        <th>Nomor Telepon</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($totalData == 0):
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Data tidak ditemukan</td>
                                        </tr>
                                    <?php
                                    else:
                                        $no = $offset + 1;
                                        while ($row = mysqli_fetch_assoc($resultLogin)) {
                                            echo "
                                            <tr class='text-center'>
                                                <td>" . $no++ . "</td>
                                                <td>" . htmlspecialchars($row['nama_lengkap']) . "</td>
                                                <td>" . htmlspecialchars($row['email']) . "</td>
                                                <td>" . htmlspecialchars($row['telp']) . "</td>
                                            </tr>";
                                        }
                                    endif;
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <?php
                        // Bawa parameter search agar tetap aktif di pagination
                        $queryString = $search !== '' ? '&search=' . urlencode($search) : '';
                        ?>

                        <!-- Pagination -->
                        <nav>
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $page - 1 . $queryString ?>">Previous</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i . $queryString ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $page + 1 . $queryString ?>">Next</a>
                                    </li>
                                <?php endif; ?>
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