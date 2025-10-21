<?php
    if(!isset($_GET['id_lelang'])){
        echo "
        <script>
        alert('tidak bisa memilih ini');
        window.location.href='../../pages/wlgl/index.php';
        </script>
        ";
    }

    $id_lelang = $_GET['id_lelang'];

    $qSelect = "SELECT * FROM tb_lelang WHERE id_lelang='$id_lelang'";
    $result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

    $tb_lelang = $result->fetch_object();
    if(!$tb_lelang){
        die("data tidak di temukan");
    }
    ?>
