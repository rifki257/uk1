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
                        <h5 class="text-capitalize">detail user</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../action/user/show.php';
                        ?>
                        <form action="">
                            <div class="mb-3">
                                <label for="nama_petugasInput" class="form-label">Nama</label>
                                <input type="text" name="nama_petugas" class="form-control" id="nama_petugasInput" value="<?= $user->nama_petugas ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="emailInput" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" id="emailInput" value="<?= $user->email ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="roleInput" class="form-label">Role</label>
                                <input type="text" name="role" class="form-control" id="roleInput" value="<?= $user->role ?>" disabled>
                            </div>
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