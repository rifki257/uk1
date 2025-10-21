<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="index.html" class="logo">
                        <img
                            src="../../../depan/partial/foto/logo.png"
                            alt="navbar brand"
                            class="navbar-brand"
                            height="25px" />
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more">
                        <i class="gg-more-vertical-alt"></i>
                    </button>
                </div>
                <!-- End Logo Header -->
            </div>
            <!-- disini -->
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        <li class="nav-item <?php if (strpos($_SERVER['REQUEST_URI'], '/dashboard/') !== false) echo 'active'; ?>">
                            <a href="../dashboard/index.php">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>


                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i> </span>
                            <h4 class="text-section">Komponen</h4>
                        </li>
                        <li class="nav-item <?php if (strpos($_SERVER['REQUEST_URI'], 'barang') !== false) echo 'active'; ?>">
                            <a href="../barang/index.php">
                                <i class="fas fa-layer-group"></i>
                                <p>Barang</p>
                            </a>
                        </li>
                        <li class="nav-item <?php if (preg_match('/\/user\/|\/user$/', $_SERVER['REQUEST_URI'])) echo 'active'; ?>">
                            <a href="../user/index.php">
                                <i class="fas fa-layer-group"></i>
                                <p class="text-capitalize">Akun User</p>
                            </a>
                        </li>
                        <!-- <li class="nav-item <?php if (strpos($_SERVER['REQUEST_URI'], 'sosmed') !== false) echo 'active'; ?>">
                            <a href="../sosmed/index.php">
                                <i class="fas fa-layer-group"></i>
                                <p class="text-capitalize">sosmed</p>
                            </a>
                        </li> -->
                        <li class="nav-item <?php if (strpos($_SERVER['REQUEST_URI'], 'prlelang') !== false) echo 'active'; ?>">
                            <a href="../prlelang/index.php">
                                <i class="fas fa-layer-group"></i>
                                <p class="text-capitalize">History</p>
                            </a>
                        </li>
                        <li class="nav-item <?php if (preg_match('/\/userlogin\/|\/userlogin$/', $_SERVER['REQUEST_URI'])) echo 'active'; ?>">
                            <a href="../userlogin/index.php">
                                <i class="fas fa-layer-group"></i>
                                <p class="text-capitalize">User login</p>
                            </a>
                        </li>
                        <li class="nav-item <?php if (strpos($_SERVER['REQUEST_URI'], 'wlgl') !== false) echo 'active'; ?>">
                            <a href="../wlgl/index.php">
                                <i class="fas fa-layer-group"></i>
                                <p class="text-capitalize">Win Lelang</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Sidebar -->