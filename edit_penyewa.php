<?php
include 'koneksi.php';

$id=$_GET['id'];

$data=mysqli_query($koneksi,"SELECT * FROM data_penyewa WHERE id_penyewa='$id'");
$d=mysqli_fetch_array($data);

if(isset($_POST['update'])){

$nama=$_POST['nama_penyewa'];
$alamat=$_POST['alamat_penyewa'];
$no=$_POST['no_telepon'];

mysqli_query($koneksi,"UPDATE data_penyewa SET
nama_penyewa='$nama',
alamat_penyewa='$alamat',
no_telepon='$no'
WHERE id_penyewa='$id'");

header("Location:data_penyewa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Penyewa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Edit Penyewa</h2>

<form method="POST">

<label>ID Penyewa</label>
<input type="number" class="form-control" value="<?= $d['id_penyewa']; ?>" required><br>

<label>Nama Penyewa</label>
<input type="text" name="nama_penyewa" class="form-control" value="<?= $d['nama_penyewa']; ?>" required><br>

<label>Alamat Penyewa</label>
<textarea name="alamat_penyewa" class="form-control"><?= $d['alamat_penyewa']; ?></textarea><br>

<label>No Telepon</label>
<input type="text" name="no_telepon" class="form-control" value="<?= $d['no_telepon']; ?>" required><br>

<button type="submit" name="update" class="btn btn-warning">Update</button>
<a href="data_penyewa.php" class="btn btn-secondary">Kembali</a>

</form>

</div>

</body>
</html>