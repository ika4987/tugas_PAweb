<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM sewa_mainan WHERE id_transaksi='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama_penyewa    = $_POST['nama_penyewa'];
    $nama_mainan     = $_POST['nama_mainan'];
    $tanggal_sewa    = $_POST['tanggal_sewa'];
    $lama_sewa       = $_POST['lama_sewa'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $harga_per_hari  = $_POST['harga_per_hari'];
    $status          = $_POST['status'];

    // Rumus Total Harga
    $total_harga = $lama_sewa * $harga_per_hari;

    mysqli_query($koneksi, "
    UPDATE sewa_mainan SET
    nama_penyewa='$nama_penyewa',
    nama_mainan='$nama_mainan',
    tanggal_sewa='$tanggal_sewa',
    lama_sewa='$lama_sewa',
    tanggal_kembali='$tanggal_kembali',
    harga_per_hari='$harga_per_hari',
    total_harga='$total_harga',
    status='$status'
    WHERE id_transaksi='$id'
    ");

    header("Location: transaksi.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
</head>
<body>

<h2>Edit Data Transaksi</h2>

<form method="POST">

<label>Nama Penyewa</label><br>
<input type="text" name="nama_penyewa" value="<?php echo $d['nama_penyewa']; ?>"><br><br>

<label>Nama Mainan</label><br>
<input type="text" name="nama_mainan" value="<?php echo $d['nama_mainan']; ?>"><br><br>

<label>Tanggal Sewa</label><br>
<input type="date" name="tanggal_sewa" value="<?php echo $d['tanggal_sewa']; ?>"><br><br>

<label>Lama Sewa</label><br>
<input type="number" id="lama_sewa" name="lama_sewa" value="<?php echo $d['lama_sewa']; ?>" onkeyup="hitungTotal()" onchange="hitungTotal()"><br><br>

<label>Tanggal Kembali</label><br>
<input type="date" name="tanggal_kembali" value="<?php echo $d['tanggal_kembali']; ?>"><br><br>

<label>Harga Per Hari</label><br>
<input type="number" id="harga_per_hari" name="harga_per_hari" value="<?php echo $d['harga_per_hari']; ?>" onkeyup="hitungTotal()" onchange="hitungTotal()"><br><br>

<label>Total Harga</label><br>
<input type="number" id="total_harga" name="total_harga" value="<?php echo $d['total_harga']; ?>" readonly><br><br>

<label>Status</label><br>
<input type="text" name="status" value="<?php echo $d['status']; ?>"><br><br>

<button type="submit" name="update">Update</button>

</form>

<script>
function hitungTotal() {
    var lama = document.getElementById("lama_sewa").value;
    var harga = document.getElementById("harga_per_hari").value;

    if(lama == "") lama = 0;
    if(harga == "") harga = 0;

    document.getElementById("total_harga").value = lama * harga;
}
</script>

</body>
</html>