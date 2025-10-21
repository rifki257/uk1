<?php
include '../../app.php';

if (!isset($_GET['id'])) {
    echo "
    <script>
        alert('Bias Tidak Memilih Ini');
        window.location.href='../../pages/sosmed/index.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];

$qSelect = "SELECT * FROM sosmed WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));
$sosmed = $result->fetch_object();

if (!$sosmed) {
    exit('Data Tidak Ditemukan');
}

if (isset($_POST['tombol'])) {
    $link = escapeString($_POST['link']);

    // 🔹 Update data
    $qUpdate = "UPDATE sosmed 
                SET link='$link'
                WHERE id='$id'";

    if (mysqli_query($connect, $qUpdate)) {
        echo "
        <script>
            alert('Data Berhasil Diubah');
            window.location.href='../../pages/sosmed/index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data Gagal Diubah: " . mysqli_error($connect) . "');
            window.location.href='../../pages/sosmed/edit.php?id=$id';
        </script>";
    }
}
?>
