<?php
include 'koneksi.php';

$id=$_GET['id'];

mysqli_query($koneksi,"DELETE FROM data_penyewa WHERE id_penyewa='$id'");

header("Location:data_penyewa.php");
?>