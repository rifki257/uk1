<?php
// koneksi database
include '../../config/connection.php';
include '../../config/escapeString.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_barang       = escapeString($_POST['id_barang']);
    $id_user         = escapeString($_POST['id_user']);
    $penawaran_harga = escapeString($_POST['penawaran_harga']);
    $waktu_penawaran = date('Y-m-d H:i:s');

    // Ambil harga_awal dari tb_barang
    $result = mysqli_query($connect, "SELECT harga_awal FROM tb_barang WHERE id_barang = '$id_barang' LIMIT 1");
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $harga_awal = $row['harga_awal'];
    } else {
        die("❌ Barang tidak ditemukan di database.");
    }

    if (!empty($id_barang) && !empty($id_user) && !empty($penawaran_harga)) {
        // Validasi: penawaran harus lebih tinggi dari harga_awal
        if ($penawaran_harga < $harga_awal) {
            die("❌ Penawaran harus lebih tinggi dari harga awal!");
        }

        // Simpan ke history_lelang
        $query = "INSERT INTO history_lelang (id_barang, id_user, penawaran_harga, waktu_penawaran) 
                    VALUES ('$id_barang', '$id_user', '$penawaran_harga', '$waktu_penawaran')";

        if (mysqli_query($connect, $query)) {
            // Tambahkan +1 menit ke end_time barang tersebut
            $updateTime = "UPDATE tb_barang SET end_time = DATE_ADD(end_time, INTERVAL 1 MINUTE)
                    WHERE id_barang = '$id_barang'";

            mysqli_query($connect, $updateTime);

            // Redirect kembali ke halaman sebelumnya (bisa diubah sesuai kebutuhan)
            header("Location: ../index.php?filter=car#lelang");
            exit();
        } else {
            echo "Gagal menambahkan penawaran: " . mysqli_error($connect);
        }

        if (mysqli_query($connect, $query)) {
            echo "<script>
                alert('Penawaran berhasil dikirim!');
                window.location.href='../index.php#lelang';
            </script>";
            exit;
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    } else {
        echo "Semua field wajib diisi!";
    }
} else {
    echo "Invalid request!";
}
