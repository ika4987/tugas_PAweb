<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM data_mainan WHERE id_mainan='$id'");

echo "
<script>
    alert('Data mainan berhasil dihapus');
    window.location='data_mainan.php';
</script>
";
?>