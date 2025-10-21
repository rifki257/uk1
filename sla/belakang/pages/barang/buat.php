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
                        <h5 class="text-capitalize">buat data barang</h5>
                    </div>
                    <div class="card-body text-capitalize">
                        <form action="../../action/barang/store.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="imgInput" class="form-label">Pilih Gambar</label>
                                        <input type="file" name="img[]" class="form-control" id="imgInput" multiple required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama_barangInput" class="form-label">Nama</label>
                                        <input type="text" name="nama_barang" class="form-control" id="nama_barangInput" placeholder="Nama Barang..." required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="transmisiInput" class="form-label">Transmisi</label>
                                        <select name="transmisi" class="form-control" id="transmisiInput" required>
                                            <option value="">-- Pilih Transmisi --</option>
                                            <option value="Manual">Manual</option>
                                            <option value="Matic">Automatic</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="harga_awalInput" class="form-label">harga Awal</label>
                                        <input type="text" name="harga_awal" class="form-control" id="harga_awalInput" placeholder="Masukkan Harga Barang..." required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tahunInput" class="form-label">Tahun</label>
                                        <input type="number" name="tahun" class="form-control" id="tahunInput"
                                            placeholder="contoh: 2020" required min="1900" max="2099">
                                    </div>
                                    <div class="mb-3">
                                        <label for="seatInput" class="form-label">Seat</label>
                                        <select name="seat" class="form-control" id="seatInput" required>
                                            <option value="">-- Pilih Seat --</option>
                                            <option value="1-2">1–2 Seat</option>
                                            <option value="4-5">4–5 Seat</option>
                                            <option value="7+">Seat 7 ke atas</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="filterInput" class="form-label">filter</label>
                                        <select name="filter" class="form-control" id="filterInput" required>
                                            <option value="">-- Pilih filter --</option>
                                            <option value="Motor">Motor</option>
                                            <option value="Car">Car</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi_barang" class="form-label">keterangan</label>
                                <textarea name="deskripsi_barang" class="form-control" id="deskripsi_barangInput" placeholder="Massukan Keterangan Barang..." rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success" name="tombol">Tambah</button>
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