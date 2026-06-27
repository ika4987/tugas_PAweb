<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_penyewa    = $_POST['nama_penyewa'];
    $nama_mainan     = $_POST['nama_mainan'];
    $tanggal_sewa    = $_POST['tanggal_sewa'];
    $lama_sewa       = $_POST['lama_sewa'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $harga_per_hari  = $_POST['harga_per_hari'];
    $status          = $_POST['status'];

    // Hitung total harga
    $total_harga = $lama_sewa * $harga_per_hari;

    mysqli_query($koneksi,"
    INSERT INTO sewa_mainan
    (nama_penyewa,nama_mainan,tanggal_sewa,lama_sewa,tanggal_kembali,harga_per_hari,total_harga,status)
    VALUES
    ('$nama_penyewa',
    '$nama_mainan',
    '$tanggal_sewa',
    '$lama_sewa',
    '$tanggal_kembali',
    '$harga_per_hari',
    '$total_harga',
    '$status')
    ");

    echo "<script>
    alert('Data berhasil ditambahkan');
    window.location='transaksi.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<div class="card">
<div class="card-header bg-primary text-white">
<h4>Tambah Data Transaksi</h4>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Nama Penyewa</label>
<input type="text" name="nama_penyewa" class="form-control" required>
</div>

<div class="mb-3">
<label>Nama Mainan</label>
<input type="text" name="nama_mainan" class="form-control" required>
</div>

<div class="mb-3">
<label>Tanggal Sewa</label>
<input type="date" name="tanggal_sewa" class="form-control" required>
</div>

<div class="mb-3">
<label>Lama Sewa</label>
<input type="number" id="lama_sewa" name="lama_sewa" class="form-control" onkeyup="hitungTotal()" required>
</div>

<div class="mb-3">
<label>Tanggal Kembali</label>
<input type="date" name="tanggal_kembali" class="form-control" required>
</div>

<div class="mb-3">
<label>Harga Per Hari</label>
<input type="number" id="harga_per_hari" name="harga_per_hari" class="form-control" onkeyup="hitungTotal()" required>
</div>

<div class="mb-3">
<label>Total Harga</label>
<input type="number" id="total_harga" class="form-control" readonly>
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-select">
<option value="dipinjam">Dipinjam</option>
<option value="dikembalikan">Dikembalikan</option>
</select>
</div>

<button type="submit" name="simpan" class="btn btn-success">Simpan</button>
<a href="transaksi.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

</div>

<script>
function hitungTotal(){
    var lama = document.getElementById("lama_sewa").value;
    var harga = document.getElementById("harga_per_hari").value;

    if(lama=="") lama=0;
    if(harga=="") harga=0;

    document.getElementById("total_harga").value = lama * harga;
}
</script>

</body>
</html>