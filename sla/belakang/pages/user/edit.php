<?php
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';
?>
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="text-capitalize">Ubah data user</h5>
                    </div>
                    <div class="card-body text-capitalize">
                        <?php
                        include '../../action/user/show.php';
                        ?>
                        <form action="../../action/user/update.php?id_petugas=<?= $user->id_petugas ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="nama_petugasInput" class="Form-label">Nama</label>
                                <input type="text" name="nama_petugas" class="form-control" id="nama_petugasInput" required value="<?= $user->nama_petugas ?>">
                            </div>
                            <div class="mb-3">
                                <label for="emailInput" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" id="emailInput" required value="<?= $user->email ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" aria-label="Default select example" name="role" required value="<?= $user->role ?>">
                                    <option disabled <?= empty($user->role) ? 'selected' : '' ?>> pilih kategori</option>
                                    <option value="admin" <?= ($user->role == 'admin') ? 'selected' : '' ?>>Admin</option>
                                    <option value="petugas" <?= ($user->role == 'petugas') ? 'selected' : '' ?>>Petugas</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-warning text-white" name="tombol">Ubah</button>
                            <a href="./index.php" class="btn btn-secondary">Kembali</a>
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