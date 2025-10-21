<?php
include '../config/connection.php';
$id_lelang = intval($_GET['id_lelang']);

$query = "
    SELECT h.*, m.nama_lengkap
    FROM history_lelang h
    JOIN tb_masyarakat m ON h.id_user = m.id_user
    WHERE h.id_lelang = $id_lelang
    ORDER BY h.penawaran_harga DESC
";

$result = mysqli_query($connect, $query) or die(mysqli_error($connect));
?>

<div class="container">
    <h3>History Lelang ID: <?= $id_lelang ?></h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Harga Bid</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while ($row = $result->fetch_object()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row->nama_lengkap) ?></td>
                <td>Rp <?= number_format($row->penawaran_harga, 0, ',', '.') ?></td>
                <td><?= $row->created_at ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
