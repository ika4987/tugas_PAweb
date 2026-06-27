<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM data_mainan WHERE id_mainan='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama_mainan     = $_POST['nama_mainan'];
    $kategori_mainan = $_POST['kategori_mainan'];
    $jumlah_mainan   = $_POST['jumlah_mainan'];

    mysqli_query($koneksi,"
    UPDATE data_mainan SET
    nama_mainan='$nama_mainan',
    kategori_mainan='$kategori_mainan',
    jumlah_mainan='$jumlah_mainan'
    WHERE id_mainan='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='data_mainan.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mainan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h4>Edit Data Mainan</h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Nama Mainan</label>
                    <input type="text" name="nama_mainan" class="form-control"
                    value="<?php echo $d['nama_mainan']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <input type="text" name="kategori_mainan" class="form-control"
                    value="<?php echo $d['kategori_mainan']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="jumlah_mainan" class="form-control"
                    value="<?php echo $d['jumlah_mainan']; ?>" required>
                </div>

                <button type="submit" name="update" class="btn btn-success">
                    Update
                </button>

                <a href="data_mainan.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>