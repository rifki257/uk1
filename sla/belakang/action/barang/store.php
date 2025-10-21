<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $nama_barang = escapeString($_POST['nama_barang']);
    $harga_awal = $_POST['harga_awal'];
    $seat = escapeString($_POST['seat']);
    $transmisi = escapeString($_POST['transmisi']);
    $tahun = escapeString($_POST['tahun']);
    $deskripsi_barang = escapeString($_POST['deskripsi_barang']);
    $filter = escapeString($_POST['filter']);

    if (!is_numeric($harga_awal)) {
        echo "<script>alert('Harga awal harus berupa angka!'); window.history.back();</script>";
        exit;
    }
    $harga_awal = (int)$harga_awal;

    $uploadedFiles = $_FILES['img'];
    $jumlahFile = count($uploadedFiles['name']);
        if ($jumlahFile > 10) {
        echo "<script>alert('Maksimal upload 10 gambar!'); window.history.back();</script>";
        exit;
    }

    $fileNames = [];
    $imagedir = '../../../image/barang/';

    for ($i = 0; $i < $jumlahFile; $i++) {
        $tmpName = $uploadedFiles['tmp_name'][$i];
        $originalName = $uploadedFiles['name'][$i];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            continue; // skip file yang tidak valid
        }

        // Buat nama file baru agar unik
        $newFileName = time() . '_' . $i . '.' . $ext;
        $targetfile = $imagedir . $newFileName;

        if (move_uploaded_file($tmpName, $targetfile)) {
            $fileNames[] = $newFileName;
        }
    }

    // Cek apakah ada gambar yang berhasil di-upload
    if (count($fileNames) > 0) {
        $jsonImg = json_encode($fileNames); // simpan sebagai JSON string

        $qInsert = "
            INSERT INTO tb_barang (img, nama_barang, harga_awal, seat, transmisi, tahun, deskripsi_barang, filter) 
            VALUES ('$jsonImg', '$nama_barang', '$harga_awal', '$seat', '$transmisi', '$tahun', '$deskripsi_barang','$filter')
        ";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
        <script>
        alert('Data Berhasil Ditambah');
        window.location.href = '../../pages/barang/index.php';
        </script> 
        ";
    } else {
        echo "
        <script>
        alert('Tidak ada gambar yang berhasil di-upload!');
        window.location.href = '../../pages/barang/buat.php';
        </script> 
        ";
    }
}
