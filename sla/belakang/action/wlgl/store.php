<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $id_barang = (int) $_POST['id_barang'];
    $id_user = (int) $_POST['id_user'];
    $id_petugas = (int) $_POST['id_petugas'];

    $checkBarang = mysqli_query($connect, "SELECT 1 FROM tb_barang WHERE id_barang = $id_barang");
    $checkUser = mysqli_query($connect, "SELECT 1 FROM tb_masyarakat WHERE id_user = $id_user");
    $checkPetugas = mysqli_query($connect, "SELECT 1 FROM tb_petugas WHERE id_petugas = $id_petugas");
    if (mysqli_num_rows($checkBarang) && mysqli_num_rows($checkUser) && mysqli_num_rows($checkPetugas)) {
        $qInsert = "INSERT INTO tb_lelang (id_barang, id_user, id_petugas) 
                    VALUES ($id_barang, $id_user, $id_petugas)";

        if (mysqli_query($connect, $qInsert)) {
            echo "
            <script>
                alert('Data berhasil ditambahkan!');
                window.location.href = '../../pages/wlgl/index.php';
            </script>";
        } else {
            echo "
            <script>
                alert('Gagal menambahkan data: " . mysqli_error($connect) . "');
                window.location.href = '../../pages/wlgl/buat.php';
            </script>";
        }
    } else {
        echo "
        <script>
            alert('Data tidak valid. Pastikan barang, user, dan petugas ada!');
            window.location.href = '../../pages/wlgl/buat.php';
        </script>";
    }
}
?>
