<?php
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';
?>
<div class="container">
    <div class="page-inner">
        
<!-- content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Ubah Data Social Media</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/sosmed/show.php';
                ?>
                <form action="../../action/sosmed/update.php?id=<?= $sosmed->id ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="linkInput" class="form-label">Link</label>
                        <input type="text" name="link" id="linkInput" class="form-control" placeholder="Masukkan link social media..." required value="<?= $sosmed->link ?>">
                    </div>
                    <button type="submit" class="btn btn-success" name="tombol">Ubah</button>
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