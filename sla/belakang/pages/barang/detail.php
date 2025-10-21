<?php
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';
include '../../action/barang/show.php'; // ambil $barang
?>

<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="text-capitalize">detail barang</h5>
                    </div>
                    <div class="card-body text-capitalize">
                        <div class="mb-4 text-center">
                            <?php
                            $images = json_decode($barang->img, true);

                            if (is_array($images) && count($images) > 0):
                                foreach ($images as $index => $img): ?>
                                    <img src="../../../image/barang/<?= htmlspecialchars($img) ?>"
                                        alt="<?= htmlspecialchars($barang->nama_barang) ?>"
                                        style="max-height: 150px; cursor: pointer; margin: 5px;"
                                        class="img-thumbnail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#imageModal"
                                        data-imgsrc="../../../image/barang/<?= htmlspecialchars($img) ?>" />
                                <?php endforeach;
                            else: ?>
                                <img src="../../../image/barang/<?= htmlspecialchars($barang->img) ?>"
                                    alt="<?= htmlspecialchars($barang->nama_barang) ?>"
                                    style="max-height: 200px;"
                                    class="img-fluid rounded" />
                            <?php endif; ?>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content bg-transparent border-0">
                                    <div class="modal-body p-0 text-center position-relative">
                                        <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                                        <img src="" id="modalImage" class="img-fluid rounded" alt="Gambar Besar">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            // Script untuk ganti src gambar modal saat thumbnail di klik
                            document.querySelectorAll('[data-bs-toggle="modal"]').forEach(img => {
                                img.addEventListener('click', function() {
                                    const src = this.getAttribute('data-imgsrc');
                                    document.getElementById('modalImage').src = src;
                                });
                            });
                        </script>
                        <table class="table table-borderless">
                            <div class="row">
                                <div class="col-md-6">
                                    <tr>
                                        <th width="150">Nama</th>
                                        <td>: <?= $barang->nama_barang ?></td>
                                    </tr>
                                    <tr>
                                        <th>Harga</th>
                                        <td>: Rp<?= number_format($barang->harga_awal, 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>: <?= $barang->created_at ?></td>
                                    </tr>
                                </div>
                                <div class="col-md-6">
                                    <tr>
                                        <th>Tahun</th>
                                        <td>: <?= $barang->tahun ?></td>
                                    </tr>
                                    <tr>
                                        <th>Transmisi</th>
                                        <td>: <?= $barang->transmisi ?></td>
                                    </tr>
                                    <tr>
                                        <th>Seat</th>
                                        <td>: <?= $barang->seat ?></td>
                                    </tr>
                                    <tr>
                                        <th>Filter</th>
                                        <td>: <?= $barang->filter ?></td>
                                    </tr>
                                </div>
                            </div>
                            <tr>
                                <th>Keterangan</th>
                                <td>: <?= $barang->deskripsi_barang ?></td>
                            </tr>
                        </table>
                        <a href="./index.php" class="btn btn-secondary mt-3">Kembali</a>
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