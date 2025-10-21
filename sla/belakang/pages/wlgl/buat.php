<?php
include '../../../config/connection.php'; // pastikan path benar

// Ambil data barang dari tb_barang
$barangQuery = "SELECT id_barang, nama_barang FROM tb_barang";
$barangResult = mysqli_query($connect, $barangQuery) or die(mysqli_error($connect));

// Ambil data user dari tb_masyarakat
$userQuery = "SELECT id_user, nama_lengkap FROM tb_masyarakat";
$userResult = mysqli_query($connect, $userQuery) or die(mysqli_error($connect));

// Ambil data petugas dari tb_petugas
$petugasQuery = "SELECT id_petugas, nama_petugas FROM tb_petugas";
$petugasResult = mysqli_query($connect, $petugasQuery) or die(mysqli_error($connect));

include '../../partial/head.php';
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
                            <!-- Barang -->
                            <div class="mb-3">
                                <label for="id_barang" class="form-label">Barang</label>
                                <select name="id_barang" class="form-control" id="id_barang" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php while ($b = mysqli_fetch_assoc($barangResult)): ?>
                                        <option value="<?= $b['id_barang'] ?>"><?= htmlspecialchars($b['nama_barang']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <!-- User -->
                            <div class="mb-3">
                                <label for="id_user" class="form-label">User (Masyarakat)</label>
                                <select name="id_user" class="form-control" id="id_user" required>
                                    <option value="">-- Pilih User --</option>
                                    <?php while ($u = mysqli_fetch_assoc($userResult)): ?>
                                        <option value="<?= $u['id_user'] ?>"><?= htmlspecialchars($u['nama_lengkap']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <!-- Petugas -->
                            <div class="mb-3">
                                <label for="id_petugas" class="form-label">Petugas</label>
                                <select name="id_petugas" class="form-control" id="id_petugas" required>
                                    <option value="">-- Pilih Petugas --</option>
                                    <?php while ($p = mysqli_fetch_assoc($petugasResult)): ?>
                                        <option value="<?= $p['id_petugas'] ?>"><?= htmlspecialchars($p['nama_petugas']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success mb-5" name="tombol">Tambah</button>
                            <a href="./index.php" class="btn btn-primary mb-5">Kembali</a>
                        </form>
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