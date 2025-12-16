<?php
include '../../../config/connection.php';

// ================== BARANG ==================
$barangQuery = "SELECT id_barang, nama_barang FROM tb_barang";
$barangResult = mysqli_query($connect, $barangQuery) or die(mysqli_error($connect));

// ================== USER + TAWARAN TERTINGGI ==================
$userQuery = "
SELECT 
    m.id_user,
    m.nama_lengkap,
    MAX(h.penawaran_harga) AS tawaran_tertinggi
FROM tb_masyarakat m
LEFT JOIN history_lelang h 
    ON m.id_user = h.id_user
GROUP BY m.id_user, m.nama_lengkap
ORDER BY tawaran_tertinggi DESC
";
$userResult = mysqli_query($connect, $userQuery) or die(mysqli_error($connect));

// ================== PETUGAS ==================
$petugasQuery = "SELECT id_petugas, nama_petugas FROM tb_petugas";
$petugasResult = mysqli_query($connect, $petugasQuery) or die(mysqli_error($connect));

include '../../partial/head.php';
?>

<!-- SELECT2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<?php
include '../../partial/sidebar.php';
include '../../partial/navbar.php';
?>

<!-- content -->
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="text-capitalize">Tambah Data Lelang</h5>
                    </div>
                    <div class="card-body text-capitalize">

                        <form action="../../action/wlgl/store.php" method="POST">

                            <!-- BARANG -->
                            <div class="mb-3">
                                <label class="form-label">Barang</label>
                                <select name="id_barang" class="form-control select2" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php while ($b = mysqli_fetch_assoc($barangResult)): ?>
                                        <option value="<?= $b['id_barang'] ?>">
                                            <?= htmlspecialchars($b['nama_barang']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <!-- USER + PENAWARAN -->
                            <div class="mb-3">
                                <label class="form-label">User (Masyarakat)</label>
                                <select name="id_user" class="form-control select2" required>
                                    <option value="">-- Pilih User --</option>
                                    <?php while ($u = mysqli_fetch_assoc($userResult)): ?>
                                        <option value="<?= $u['id_user'] ?>">
                                            <?= htmlspecialchars($u['nama_lengkap']) ?>
                                            <?php if ($u['tawaran_tertinggi']): ?>
                                                - Rp <?= number_format($u['tawaran_tertinggi'], 0, ',', '.') ?>
                                            <?php else: ?>
                                                - Belum Menawar
                                            <?php endif; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <!-- PETUGAS -->
                            <div class="mb-3">
                                <label class="form-label">Petugas</label>
                                <select name="id_petugas" class="form-control select2" required>
                                    <option value="">-- Pilih Petugas --</option>
                                    <?php while ($p = mysqli_fetch_assoc($petugasResult)): ?>
                                        <option value="<?= $p['id_petugas'] ?>">
                                            <?= htmlspecialchars($p['nama_petugas']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success mb-5">
                                Tambah
                            </button>
                            <a href="./index.php" class="btn btn-primary mb-5">
                                Kembali
                            </a>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../partial/footer.php'; ?>

<!-- JQUERY + SELECT2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
    $('.select2').select2({
        width: '100%',
        placeholder: '-- Pilih --',
        allowClear: true
    });
});
</script>

<?php include '../../partial/script.php'; ?>
