<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_mainan = $_POST['nama_mainan'];
    $kategori_mainan = $_POST['kategori_mainan'];
    $jumlah_mainan = $_POST['jumlah_mainan'];

    mysqli_query($koneksi,"INSERT INTO data_mainan
    (nama_mainan,kategori_mainan,jumlah_mainan)
    VALUES
    ('$nama_mainan','$kategori_mainan','$jumlah_mainan')");

    echo "
    <script>
        alert('Data mainan berhasil ditambahkan');
        window.location='data_mainan.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mainan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>Tambah Data Mainan</h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Mainan</label>
                    <input type="text" name="nama_mainan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori Mainan</label>
                    <input type="text" name="kategori_mainan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Mainan</label>
                    <input type="number" name="jumlah_mainan" class="form-control" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan
                </button>

                <a href="data_mainan.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>