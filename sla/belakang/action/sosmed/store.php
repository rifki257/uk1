<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $link = escapeString($_POST['link']);

    // 🔹 Insert data baru
    $qInsert = "INSERT INTO sosmed (link) 
                VALUES('$link')";

    if (mysqli_query($connect, $qInsert)) {
        echo "
        <script>
            alert('Data Berhasil Ditambah');
            window.location.href = '../../pages/sosmed/index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data Gagal Ditambah: " . mysqli_error($connect) . "');
            window.location.href = '../../pages/sosmed/buat.php';
        </script>";
    }
} else {
    echo "
    <script>
        alert('Form tidak valid!');
        window.location.href = '../../pages/sosmed/buat.php';
    </script>";
}
