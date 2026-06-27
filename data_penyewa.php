<?php
include 'koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM data_penyewa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Data Penyewa</h2>

<a href="tambah_penyewa.php" class="btn btn-primary mb-3">
Tambah Penyewa
</a>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Kembali
</a>

<table class="table table-bordered table-striped">
<thead class="table-primary">
<tr>
    <th>ID Penyewa</th>
    <th>Nama Penyewa</th>
    <th>Alamat</th>
    <th>No Telepon</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>
    <td><?= $d['id_penyewa']; ?></td>
    <td><?= $d['nama_penyewa']; ?></td>
    <td><?= $d['alamat_penyewa']; ?></td>
    <td><?= $d['no_telepon']; ?></td>

    <td>
        <a href="edit_penyewa.php?id=<?= $d['id_penyewa']; ?>" class="btn btn-warning btn-sm">Edit</a>

        <a href="hapus_penyewa.php?id=<?= $d['id_penyewa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin dihapus?')">Hapus</a>
    </td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

</body>
</html>