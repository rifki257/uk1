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
                        <h5 class="text-capitalize">ubah data barang</h5>
                    </div>
                    <div class="card-body text-capitalize">
                        <?php
                        include '../../action/barang/show.php';
                        ?>
                        <form action="../../action/barang/update.php?id_barang=<?= $barang->id_barang ?>" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="imgInput" class="form-label d-block">Gambar maksimal 10 foto:</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            <?php
                                            $imgList = json_decode($barang->img, true);
                                            if (is_array($imgList)) {
                                                foreach ($imgList as $img) {
                                                    echo '<img src="../../../image/barang/' . $img . '" alt="gambar" style="width: 80px; height: 80px; object-fit: cover; border: 1px solid #ccc;">';
                                                }
                                            } else {
                                                echo '<img src="../../../image/barang/' . $barang->img . '" alt="gambar" style="width: 80px;">';
                                            }
                                            ?>
                                        </div>
                                        <input type="file" name="img[]" class="form-control" id="imgInput" multiple>
                                    </div>
                                    <div class="mb-3">
                                        <label for="transmisiInput" class="form-label">Transmisi</label>
                                        <select name="transmisi" class="form-control" id="transmisiInput" required>
                                            <option value="Manual" <?= $barang->transmisi == 'Manual' ? 'selected' : '' ?>>Manual</option>
                                            <option value="Matic" <?= $barang->transmisi == 'Matic' ? 'selected' : '' ?>>Automatic</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama_barangInput" class="form-label">Nama</label>
                                        <input type="text" name="nama_barang" class="form-control" id="nama_barangInput" required value="<?= $barang->nama_barang ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="tahunInput" class="form-label">Tahun</label>
                                        <input type="text" name="tahun" class="form-control" id="tahunInput"
                                            required value="<?= $barang->tahun ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="harga_awalInput" class="form-label">Harga</label>
                                        <input type="text" name="harga_awal" class="form-control" id="harga_awalInput" required value="<?= $barang->harga_awal ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="seatInput" class="form-label">Seat</label>
                                        <select name="seat" class="form-control" id="seatInput" required>
                                            <option value="1-2" <?= $barang->seat == '1-2' ? 'selected' : '' ?>>1 - 2 Seat</option>
                                            <option value="4-5" <?= $barang->seat == '4-5' ? 'selected' : '' ?>>4 - 6 Seat</option>
                                            <option value="7+" <?= $barang->seat == '7+' ? 'selected' : '' ?>> Seat 7 ke atas</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="filterInput" class="form-label">filter</label>
                                        <select name="filter" class="form-control" id="filterInput" required>
                                            <option value="Motor" <?= $barang->filter == 'Motor' ? 'selected' : '' ?>>Motor</option>
                                            <option value="Car" <?= $barang->filter == 'Car' ? 'selected' : '' ?>>Car</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi_barangInput" class="form-label">Keterangan</label>
                                <textarea name="deskripsi_barang" class="form-control" id="deskripsi_barang" rows="5"><?= $barang->deskripsi_barang ?></textarea>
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