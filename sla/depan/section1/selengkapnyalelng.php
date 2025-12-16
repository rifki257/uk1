<?php
include '../config/connection.php';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'car';
$filter = strtolower($filter);

$tb_barang = "SELECT * FROM tb_barang WHERE LOWER(filter) = '$filter' AND status_lelang = 1";


$result = mysqli_query($connect, $tb_barang) or die(mysqli_error($connect));
?>

<body>
    <style>
        #lelang {
            scroll-margin-top: 81px;
        }

        .modal-backdrop.show {
            background-color: rgba(0, 0, 0, 0.0);
        }

        .modal-content {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);

        }
    </style>
    <!-- Car categories Start -->
    <div id="lelang" class="container-fluid categories py-5 ">
        <h1 class="display-5 text-capitalize mt-2 text-center">auctions</h1>
        <div class="container py-5">
            <div class="row g-4">
                <nav id="pagination" aria-label="..." class="justify-content-end d-flex mt-3">
                    <ul class="pagination pagination-sm">
                        <li class="page-item <?= $filter == 'car' ? 'active' : '' ?>">
                            <a class="page-link" href="?filter=car#lelang" style="width: 70px;">Cars</a>
                        </li>
                        <li class="page-item <?= $filter == 'motor' ? 'active' : '' ?>">
                            <a class="page-link" href="?filter=motor#lelang" style="width: 70px;">Motor</a>
                        </li>
                    </ul>
                </nav>

                <?php
                while ($item = $result->fetch_object()):
                ?>
                    <!-- Car Item Start -->
                    <div class="col-md-6 col-lg-4">
                        <div class="categories-item p-4 h-100">
                            <div class="categories-item-inner h-100 d-flex flex-column">
                                <?php
                                $id_barang = $item->id_barang;
                                $queryMaxBid = "SELECT MAX(penawaran_harga) AS max_bid FROM history_lelang WHERE id_barang = $id_barang";
                                $resMaxBid = mysqli_query($connect, $queryMaxBid);
                                $rowMaxBid = mysqli_fetch_assoc($resMaxBid);
                                $maxBid = $rowMaxBid['max_bid'] ?? 0;

                                // Jika belum ada penawaran, gunakan harga awal
                                $hargaTampil = ($maxBid > 0) ? $maxBid : $item->harga_awal;
                                $imgList = json_decode($item->img, true);
                                if (is_array($imgList) && count($imgList) > 0) {
                                    $imgSrc = $imgList[0];
                                } else {
                                    $imgSrc = $item->img;
                                }
                                ?>
                                <div class="categories-img rounded-top">
                                    <img src="../image/barang/<?= htmlspecialchars($imgSrc) ?>" class="img-fluid w-100 rounded-top" alt="" style="height: 230px;">
                                </div>

                                <div class="categories-content rounded-bottom p-4 bg-light flex-grow-1 d-flex flex-column justify-content-between">
                                    <div>
                                        <h4><?= $item->nama_barang ?></h4>
                                        <div class="categories-review mb-3">
                                        </div>
                                        <div class="mb-3">
                                            <h4 class="bg-white text-primary rounded-pill py-2 px-4 mb-0"> Rp <?= number_format($item->harga_awal, 0, ',', '.') ?></h4>
                                        </div>
                                        <div class="row gy-2 gx-0 text-center mb-4">
                                            <div class="col-4 border-end border-white">
                                                <i class="fa fa-users text-dark"></i> <span class="text-body ms-1"><?= $item->seat ?></span>
                                            </div>
                                            <div class="col-4 border-end border-white">
                                                <i class="fa fa-cogs text-dark"></i> <span class="text-body ms-1"><?= $item->transmisi ?></span>
                                            </div>
                                            <div class="col-4 border-end border-white">
                                                <i class="fa fa-car text-dark"></i> <span class="text-body ms-1"><?= $item->tahun ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-auto g-1">
                                        <p class="countdown mb-3">
                                            ⏰ Time left:
                                            <?php
                                            $endTime = $item->end_time ? strtotime($item->end_time) : strtotime('+1 minutes');

                                            ?>
                                            <span class="timer" id="timer<?= $item->id_barang ?>" data-endtime="<?= $endTime ?>"></span>


                                        </p>

                                        <div class="col-5">
                                            <button type="button" class="btn btn-secondary w-100 rounded-pill" data-bs-container="body" data-bs-toggle="popover" data-bs-placement="right" data-bs-content="<?= $item->deskripsi_barang ?>">
                                                Description
                                            </button>
                                        </div>
                                        <div class="col-7">
                                            <?php if (isset($_SESSION['id_user'])): ?>
                                                <a href="section1/history.php?id_barang=<?= $item->id_barang ?>"
                                                    class="btn btn-outline-secondary rounded-pill w-100">
                                                    See History
                                                </a>
                                            <?php else: ?>
                                                <a href="userakses/login.php" class="btn btn-outline-primary rounded-pill w-100">
                                                    Login to See History
                                                </a>
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <?php if ($item->status_lelang == 1): ?>
                                            <?php if (isset($_SESSION['id_user'])): ?>
                                                <button
                                                    type="button"
                                                    class="btn btn-primary w-100 rounded-pill auction-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#auctionModal<?= $item->id_barang ?>"
                                                    data-endtime="<?= $endTime ?>"
                                                    id="auctionBtn<?= $item->id_barang ?>">
                                                    Auction Now
                                                </button>
                                            <?php else: ?>
                                                <a href="userakses/login.php" class="btn btn-outline-primary w-100 rounded-pill">
                                                    Login to Auction
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-secondary w-100 rounded-pill" disabled>
                                                Lelang Ditutup
                                            </button>
                                        <?php endif; ?>

                                    </div>
                                    <!-- Auction input -->
                                    <div class="modal fade" id="auctionModal<?= $item->id_barang ?>" tabindex="-1" aria-labelledby="auctionModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="proses/process_bid.php" method="post">
                                                    <!-- Hidden agar tetap terkirim ke server -->
                                                    <input type="hidden" name="id_barang" value="<?= $item->id_barang ?>">
                                                    <input type="hidden" name="id_user" value="<?= $_SESSION['id_user'] ?>">
                                                    <!-- Tampilkan Nama Barang -->
                                                    <div class="form-floating form-section-col mx-3 my-3">
                                                        <input type="text" class="form-control" value="<?= $item->nama_barang ?>" disabled>
                                                        <label>Nama Barang</label>
                                                    </div>
                                                    <!-- Tampilkan Nama User -->
                                                    <div class="form-floating form-section-col mx-3 my-3">
                                                        <input type="text" class="form-control" value="<?= $_SESSION['nama_lengkap'] ?>" disabled>
                                                        <label>Nama User</label>
                                                    </div>
                                                    <!-- Harga Awal -->
                                                    <div class="form-floating form-section-col mx-3 my-3">
                                                        <input type="text" class="form-control border-0" value="Rp <?= number_format($item->harga_awal, 0, ',', '.') ?>" disabled>
                                                        <label>Harga Awal</label>
                                                    </div>
                                                    <div class="form-floating form-section-col mx-3 my-3">
                                                        <input type="text" class="form-control border-0"
                                                            value="Rp <?= number_format($hargaTampil, 0, ',', '.') ?>" disabled>
                                                        <label>Harga Tertinggi</label>
                                                    </div>
                                                    <!-- Penawaran -->
                                                    <div class="form-floating form-section-col mx-3 my-3">
                                                        <!-- INPUT TAMPILAN -->
                                                        <input
                                                            type="text"
                                                            class="form-control border-0"
                                                            id="penawaran_display"
                                                            placeholder="Masukkan penawaran minimal Rp <?= number_format($hargaTampil + 1, 0, ',', '.') ?>"
                                                            required>

                                                        <!-- INPUT ASLI (DIKIRIM KE SERVER) -->
                                                        <input
                                                            type="hidden"
                                                            name="penawaran_harga"
                                                            id="penawaran_harga"
                                                            min="<?= $hargaTampil + 1 ?>">

                                                        <label for="penawaran_display">Penawaran</label>
                                                    </div>

                                                    <button class="btn-primary w-100 py-3 px-5">Kirim</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- akhir input -->
                            </div>
                        </div>
                    </div>
            </div>
        <?php endwhile; ?>
        </div>
    </div>
    </div>
    <!-- Car categories End -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const timers = document.querySelectorAll('.timer');

            timers.forEach(function(timer) {
                const endTime = parseInt(timer.getAttribute('data-endtime')) * 1000;

                function updateCountdown() {
                    const now = new Date().getTime();
                    const distance = endTime - now;

                    if (distance <= 0) {
                        timer.innerText = 'Selesai';
                        return;
                    }

                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    timer.innerText = `${minutes}m ${seconds}s`;

                    setTimeout(updateCountdown, 1000);
                }

                updateCountdown();
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const auctionButtons = document.querySelectorAll('.auction-btn');

            auctionButtons.forEach(function(btn) {
                const endTime = parseInt(btn.getAttribute('data-endtime')) * 1000;

                function updateButton() {
                    const now = Date.now();
                    if (now >= endTime) {
                        btn.textContent = 'Sold Out'; // atau "Lelang Selesai"
                        btn.classList.remove('btn-primary');
                        btn.classList.add('btn-secondary');
                        btn.disabled = true;
                        btn.removeAttribute('data-bs-toggle');
                        btn.removeAttribute('data-bs-target');
                    } else {
                        setTimeout(updateButton, endTime - now);
                    }
                }

                updateButton();
            });
        });
    </script>
    <script>
        const displayInput = document.getElementById('penawaran_display');
        const hiddenInput = document.getElementById('penawaran_harga');
        const minValue = <?= (int)($hargaTampil + 1) ?>;

        displayInput.addEventListener('input', function() {
            // Ambil angka saja
            let value = this.value.replace(/\D/g, '');

            if (value === '') {
                hiddenInput.value = '';
                this.value = '';
                return;
            }

            // Set ke hidden (angka murni)
            hiddenInput.value = value;

            // Format ke Rupiah
            this.value = formatRupiah(value);
        });

        // Validasi sebelum submit
        displayInput.closest('form').addEventListener('submit', function(e) {
            if (parseInt(hiddenInput.value || 0) < minValue) {
                alert('Penawaran harus lebih dari Rp ' + formatRupiah(minValue));
                e.preventDefault();
            }
        });

        // Formatter Rupiah
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    </script>

</body>

</html>