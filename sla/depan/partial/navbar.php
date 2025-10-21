<?php
session_start();
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!-- Navbar & Hero Start -->
<div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0 shadow">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div href="index.php" class="navbar-brand d-flex align-items-center p-0">
                <!-- <img src="partial/foto/hahehong.png" alt="Logo" style="height: 100px; margin-right: 10px;"> -->
                <h1 class="display-6 text-primary m-0">Leroh</h1>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="index.php?page=home#hero" class="nav-item nav-link <?= $page == 'home' ? 'active' : '' ?>">Home</a>
                    <a href="index.php?page=about#bot" class="nav-item nav-link <?= $page == 'about' ? 'active' : '' ?>">About</a>
                    <a href="index.php?page=auction#lelang" class="nav-item nav-link <?= $page == 'auction' ? 'active' : '' ?>">Auction</a>

                    <!-- <a href="index.php#comingsoon" class="nav-item nav-link">Coming soon</a> -->
                    <!-- <a href="index.php#berita" class="nav-item nav-link">Blog</a> -->
                </div>
                <!-- Tombol login/logout -->
                <?php if (isset($_SESSION['id_user'])): ?>
                    <a href="userakses/logout.php" class="btn btn-success rounded-pill py-2 px-4">
                        Logout
                    </a>
                <?php else: ?>
                    <a href="userakses/login.php" class="btn btn-primary rounded-pill py-2 px-4">
                        Login
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar & Hero End -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const links = document.querySelectorAll('.nav-link');

        links.forEach(link => {
            link.addEventListener('click', () => {
                links.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            });
        });
    });
</script>