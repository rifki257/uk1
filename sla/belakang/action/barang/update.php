<?php
include '../../app.php';

// Cek id_barang
if (!isset($_GET['id_barang'])) {
    echo "
    <script>
    alert('Tidak Memilih Data');
    window.location.href='../../pages/barang/index.php';
    </script>
    ";
    exit;
}

$id_barang = (int) $_GET['id_barang'];

// Ambil data barang
$qSelect = "SELECT * FROM tb_barang WHERE id_barang='$id_barang'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));
$barang = $result->fetch_object();

if (!$barang) {
    exit('Data Tidak Ditemukan');
}

// Jika tombol submit ditekan
if (isset($_POST['tombol'])) {
    $nama_barang = escapeString($_POST['nama_barang']);
    $harga_awal = escapeString($_POST['harga_awal']);
    $deskripsi_barang = escapeString($_POST['deskripsi_barang']);
    $tahun = escapeString($_POST['tahun']);
    $transmisi = escapeString($_POST['transmisi']);
    $seat = escapeString($_POST['seat']);
    $filter = escapeString($_POST['filter']);

    // Bersihkan harga supaya hanya angka
    $harga_awal = preg_replace('/[^0-9]/', '', $harga_awal);
    if (empty($harga_awal)) {
        $harga_awal = 0;
    }

    $imagePath = '../../../image/barang/';
    $fileNames = [];

    // Upload gambar baru
    if (!empty($_FILES['img']['name'][0])) {
        // Hapus gambar lama
        if (!empty($barang->img)) {
            $oldImages = json_decode($barang->img, true);
            if (is_array($oldImages)) {
                foreach ($oldImages as $oldImage) {
                    if (file_exists($imagePath . $oldImage)) {
                        unlink($imagePath . $oldImage);
                    }
                }
            } else {
                if (file_exists($imagePath . $barang->img)) {
                    unlink($imagePath . $barang->img);
                }
            }
        }

        $uploadedFiles = $_FILES['img'];
        $jumlahFile = count($uploadedFiles['name']);
        $maxFiles = 10;
        $filesToUpload = min($jumlahFile, $maxFiles);
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        for ($i = 0; $i < $filesToUpload; $i++) {
            $tmpName = $uploadedFiles['tmp_name'][$i];
            $originalName = $uploadedFiles['name'][$i];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt)) continue;

            $newFileName = time() . '_' . $i . '.' . $ext;
            $targetFile = $imagePath . $newFileName;

            if (move_uploaded_file($tmpName, $targetFile)) {
                $fileNames[] = $newFileName;
            }
        }

        if (count($fileNames) > 0) {
            $imgNew = json_encode($fileNames);
        } else {
            $imgNew = $barang->img;
        }
    } else {
        $imgNew = $barang->img;
    }

    // Update data
    $qUpdate = "UPDATE tb_barang 
                SET img='$imgNew', 
                    nama_barang='$nama_barang', 
                    harga_awal='$harga_awal', 
                    deskripsi_barang='$deskripsi_barang',
                    seat='$seat',
                    transmisi='$transmisi',
                    tahun='$tahun', filter='$filter'
                WHERE id_barang='$id_barang'";

    $result = mysqli_query($connect, $qUpdate);

    if ($result) {
        echo "
        <script>
        alert('Data Berhasil Diubah');
        window.location.href='../../pages/barang/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data Gagal Diubah');
        window.location.href='../../pages/barang/edit.php?id_barang=$id_barang';
        </script>
        ";
    }
}
?>
