<?php
require_once __DIR__ . '/../configs/connect.php';

// Hitung jumlah data
// Hitung jumlah data
$jmlKereta    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kereta"))['total'];
$jmlStasiun   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM stasiun"))['total'];
$jmlPesanan   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemesanan"))['total'];
?>
<!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - KAI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/dashboard/style.css">
</head>

<body>
<!-- NAVBAR -->
<div class="navbar">Admin Dashboard KAI</div>

<div class="wrap">
    <!-- Sidebar -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- CONTENT -->
    <div class="content">
        <h2>Selamat Datang, Admin</h2>
        <p>Kelola data aplikasi tiket kereta melalui panel admin ini.</p>

        <div class="grid">
            <div class="card">
                <h3>Total Kereta</h3>
                <div class="angka"><?= $jmlKereta ?></div>
            </div>

            <div class="card">
                <h3>Total Stasiun</h3>
                <div class="angka"><?= $jmlStasiun ?></div>
            </div>

            <div class="card">
                <h3>Total Pemesanan</h3>
                <div class="angka"><?= $jmlPesanan ?></div>
            </div>
        </div>

        <div class="card">
            <h3>Info Sistem</h3>
            <p>Versi aplikasi: 1.0.0</p>
            <p>Diperbarui: <?= date("d M Y") ?></p>
        </div>

    </div>
</div>

</body>
</html>
