<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gogo Toys Rental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <!-- Logo + Nama -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="logogogotoys.png"
                 alt="Logo Gogo Toys"
                 width="45"
                 height="45"
                 class="me-2 rounded-circle">
            <strong>GOGOTOYS RENTAL</strong>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="data_mainan.php">Data Mainan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="data_penyewa.php">Data Penyewa</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="transaksi.php">Transaksi</a>
                </li>

                <li class="nav-item ms-3">
                    <a href="logout.php" class="btn btn-danger">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<div class="container mt-4">

    <div class="alert alert-success">
        <h4>Selamat Datang Admin <b><?php echo $_SESSION['username']; ?></b></h4>
        <p>Sistem Informasi Penyewaan Mainan GOGOTOYS RENTAL</p>
    </div>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h1>🧸</h1>
                    <h5>Data Mainan</h5>
                    <a href="data_mainan.php" class="btn btn-primary">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h1>👨‍👩‍👧</h1>
                    <h5>Data Penyewa</h5>
                    <a href="data_penyewa.php" class="btn btn-success">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h1>📋</h1>
                    <h5>Transaksi</h5>
                    <a href="transaksi.php" class="btn btn-warning">Masuk</a>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>