<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$data = mysqli_query($koneksi,"SELECT * FROM sewa_mainan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Transaksi Sewa Mainan</h2>

        <div>
            <a href="dashboard.php" class="btn btn-secondary">
                Dashboard
            </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>
    </div>

    <a href="tambah_transaksi.php" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nama Penyewa</th>
                <th>Nama Mainan</th>
                <th>Tanggal Sewa</th>
                <th>Lama Sewa</th>
                <th>Tanggal Kembali</th>
                <th>Harga Per Hari</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php while($d=mysqli_fetch_array($data)){ ?>

        <tr>
            <td><?php echo $d['id_transaksi']; ?></td>
            <td><?php echo $d['nama_penyewa']; ?></td>
            <td><?php echo $d['nama_mainan']; ?></td>
            <td><?php echo $d['tanggal_sewa']; ?></td>
            <td><?php echo $d['lama_sewa']; ?></td>
            <td><?php echo $d['tanggal_kembali']; ?></td>
            <td><?php echo $d['harga_per_hari']; ?></td>
            <td><?php echo $d['total_harga']; ?></td>
            <td><?php echo $d['status']; ?></td>

            <td>
                <a href="edit_transaksi.php?id=<?php echo $d['id_transaksi']; ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="hapus_transaksi.php?id=<?php echo $d['id_transaksi']; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus data?')">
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