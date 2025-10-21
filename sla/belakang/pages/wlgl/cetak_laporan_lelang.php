<?php
include '../../../config/connection.php';

// Validasi ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid!'); window.close();</script>";
    exit;
}

$id = (int)$_GET['id'];

// Ambil detail lelang
$query = "
    SELECT 
        l.id_lelang,
        b.nama_barang,
        b.harga_awal,
        m.nama_lengkap AS nama_user,
        p.nama_petugas,
        l.created_at,
        (
            SELECT MAX(h.penawaran_harga)
            FROM history_lelang h
            WHERE h.id_lelang = l.id_lelang
        ) AS penawaran_tertinggi
    FROM tb_lelang l
    JOIN tb_barang b ON l.id_barang = b.id_barang
    JOIN tb_masyarakat m ON l.id_user = m.id_user
    JOIN tb_petugas p ON l.id_petugas = p.id_petugas
    WHERE l.id_lelang = $id
";

$result = mysqli_query($connect, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Laporan Detail Lelang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            text-align: left;
            padding: 10px;
            border: 1px solid #000;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <h2>Laporan Detail Data Lelang</h2>

    <table>
        <tr>
            <th>Nama Barang</th>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
        </tr>
        <tr>
            <th>Nama User</th>
            <td><?= htmlspecialchars($data['nama_user']) ?></td>
        </tr>
        <tr>
            <th>Nama Petugas</th>
            <td><?= htmlspecialchars($data['nama_petugas']) ?></td>
        </tr>
        <tr>
            <th>Harga Awal</th>
            <td>Rp <?= number_format($data['harga_awal'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Penawaran Tertinggi</th>
            <td>
                <?= $data['penawaran_tertinggi'] !== null ? 'Rp ' . number_format($data['penawaran_tertinggi'], 0, ',', '.') : 'Belum ada penawaran' ?>
            </td>
        </tr>
        <tr>
            <th>Created At</th>
            <td><?= date('d M Y H:i:s', strtotime($data['created_at'])) ?></td>
        </tr>
    </table>

    <div class="no-print" style="margin-top: 30px;">
        <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.close()">❌ Tutup</button>
    </div>

</body>

</html>