<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM sewa_mainan WHERE id_transaksi='$id'");

header("Location: transaksi.php");
?>