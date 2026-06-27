<?php
include 'koneksi.php';

$data = mysqli_query($koneksi,"SELECT * FROM data_mainan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mainan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Data Mainan</h2>

    <a href="tambah_mainan.php" class="btn btn-primary mb-3">
        Tambah Mainan
    </a>

    <a href="dashboard.php" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <table class="table table-bordered table-striped">

        <thead class="table-primary">

        <tr>
            <th>ID</th>
            <th>Nama Mainan</th>
            <th>Kategori Mainan</th>
            <th>Jumlah Mainan</th>
            <th>Aksi</th>
        </tr>

        </thead>

        <tbody>

        <?php while($d=mysqli_fetch_array($data)){ ?>

        <tr>

            <td><?php echo $d['id_mainan']; ?></td>

            <td><?php echo $d['nama_mainan']; ?></td>

            <td><?php echo $d['kategori_mainan']; ?></td>

            <td><?php echo $d['jumlah_mainan']; ?></td>


            <td>

                <a href="edit_mainan.php?id=<?php echo $d['id_mainan']; ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="hapus_mainan.php?id=<?php echo $d['id_mainan']; ?>" class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus data?')">
                    Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>