<?php
include '../../../config/connection.php';

if (isset($_POST['id_barang']) && isset($_POST['status'])) {
    $id_barang = intval($_POST['id_barang']);
    $status = intval($_POST['status']); // 0 atau 1

    $query = "UPDATE tb_barang SET status_lelang = $status WHERE id_barang = $id_barang";
    if (mysqli_query($connect, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($connect)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
$id_barang = $_POST['id_barang'];
$status = $_POST['status'];

if ($status == 1) {
    // Aktifkan lelang dan atur waktu akhir 10 menit dari sekarang
    $end_time = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    $query = "UPDATE tb_barang SET status_lelang = 1, end_time = '$end_time' WHERE id_barang = $id_barang";
} else {
    // Nonaktifkan lelang dan kosongkan end_time
    $query = "UPDATE tb_barang SET status_lelang = 0, end_time = NULL WHERE id_barang = $id_barang";
}


mysqli_query($connect, $query) or die(mysqli_error($connect));

echo "Status updated";
?>
<script>
    $(document).on("change", ".toggle-lelang", function() {
        let id_barang = $(this).data("id");
        let status = $(this).is(":checked") ? 1 : 0;

        $.ajax({
            url: "../../action/barang/toggle_lelang.php",
            type: "POST",
            data: {
                id_barang: id_barang,
                status: status
            },
            success: function(res) {
                try {
                    const response = JSON.parse(res);
                    if (response.success) {
                        location.reload(); // ⬅️ ini untuk merefresh tampilan agar sesuai DB
                    } else {
                        alert("Gagal mengubah status: " + (response.error || "Unknown error"));
                    }
                } catch (e) {
                    alert("Terjadi kesalahan saat mengubah status.");
                }
            },
            error: function() {
                alert("Gagal mengubah status lelang");
            }
        });
    });
</script>