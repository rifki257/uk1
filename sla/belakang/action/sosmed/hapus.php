<?php
include '../../app.php';
include './show.php';

$qDelete = "DELETE FROM sosmed WHERE id = '$sosmed->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

if ($result) {
    echo "
    <script>
    alert('Data Berhasil Dihapus');
    window.location.href='../../pages/sosmed/index.php';
    </script>
    ";
}else{
    echo "
    <script>
    alert('Data Gagal Dihapus');
    window.location.href='../../pages/sosmed/index.php';
    </script>
    ";
}
?>