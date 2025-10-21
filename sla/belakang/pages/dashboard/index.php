<?php
session_start();    
if (!isset($_SESSION['nama_petugas'])) {
    header("Location: ../anu_mas/login.php?error=Silakan login dulu");
    exit;
}
include '../../partial/head.php';
include '../../partial/sidebar.php';
include '../../partial/navbar.php';

?>

<div class="container">
    <div class="page-inner">
        <div class="card" style="background-color: black;">
            <div class="card-body">
                <h1 class="text-center text-white">hi ini dashboard</h1>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partial/footer.php';
?>
<!-- <div class="custom-template">
    <div class="title">Settings</div>
    <div class="custom-content">
        <div class="switcher">
            <div class="switch-block">
                <h4>Logo Header</h4>
                <div class="btnSwitch">
                    <button
                        type="button"
                        class="selected changeLogoHeaderColor"
                        data-color="dark"></button>
                    <button
                        type="button"
                        class="changeLogoHeaderColor"
                        data-color="blue"></button>
                    <button
                        type="button"
                        class="changeLogoHeaderColor"
                        data-color="purple"></button>
                    <button
                        type="button"
                        class="changeLogoHeaderColor"
                        data-color="light-blue"></button>
                    <button
                        type="button"
                        class="changeLogoHeaderColor"
                        data-color="green"></button>
                    <button
                        type="button"
                        class="changeLogoHeaderColor"
                        data-color="orange"></button>
                    <button
                        type="button"
                        class="changeLogoHeaderColor"
                        data-color="red"></button>
                    <button
                        type="button"
                        class="changeLogoHeaderColor"
                        data-color="white"></button>
                    <br />
                </div>
            </div>
            <div class="switch-block">
                <h4>Navbar Header</h4>
                <div class="btnSwitch">
                    <button
                        type="button"
                        class="changeTopBarColor"
                        data-color="dark"></button>
                    <button
                        type="button"
                        class="changeTopBarColor"
                        data-color="blue"></button>
                    <button
                        type="button"
                        class="changeTopBarColor"
                        data-color="purple"></button>
                    <button
                        type="button"
                        class="changeTopBarColor"
                        data-color="light-blue"></button>
                    <button
                        type="button"
                        class="changeTopBarColor"
                        data-color="green"></button>
                    <button
                        type="button"
                        class="changeTopBarColor"
                        data-color="orange"></button>
                    <button
                        type="button"
                        class="changeTopBarColor"
                        data-color="red"></button>
                    <button
                        type="button"
                        class="selected changeTopBarColor"
                        data-color="white"></button>
                    <br />
                </div>
            </div>
            <div class="switch-block">
                <h4>Sidebar</h4>
                <div class="btnSwitch">
                    <button
                        type="button"
                        class="changeSideBarColor"
                        data-color="white"></button>
                    <button
                        type="button"
                        class="selected changeSideBarColor"
                        data-color="dark"></button>
                    <button
                        type="button"
                        class="changeSideBarColor"
                        data-color="dark2"></button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="custom-toggle">
        <i class="icon-settings"></i>
    </div>
</div> -->

<?php
include '../../partial/script.php';
?>