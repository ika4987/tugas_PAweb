<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

$id = $_POST['id_penyewa'];
$nama = $_POST['nama_penyewa'];
$alamat = $_POST['alamat_penyewa'];
$no = $_POST['no_telepon'];

mysqli_query($koneksi,"INSERT INTO data_penyewa
(id_penyewa,nama_penyewa,alamat_penyewa,no_telepon)
VALUES
('$id','$nama','$alamat','$no')");

header("Location:data_penyewa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Penyewa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Tambah Penyewa</h2>

<form method="POST">

<label>ID Penyewa</label>
<input type="number" name="id_penyewa" class="form-control" required><br>

<label>Nama Penyewa</label>
<input type="text" name="nama_penyewa" class="form-control" required><br>

<label>Alamat Penyewa</label>
<textarea name="alamat_penyewa" class="form-control" required></textarea><br>

<label>No Telepon</label>
<input type="text" name="no_telepon" class="form-control" required><br>

<button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
<a href="data_penyewa.php" class="btn btn-secondary">Kembali</a>

</form>

</div>

</body>
</html>