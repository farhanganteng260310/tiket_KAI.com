<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// Pastikan user login
$nama_user = $_SESSION['nama'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | KAI Ticketing</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #0d1724;
        color: white;
    }
    .navbar {
        background-color: #073763;
        padding: 15px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #ff8c00;
    }
    .navbar h1 {
        margin: 0;
        font-size: 22px;
    }
    .nav-right a {
        color: white;
        margin-left: 25px;
        font-size: 17px;
        text-decoration: none;
    }
    .dashboard-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 10px;
    }
    .welcome-box {
        background-color: #162233;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 12px rgba(0,0,0,0.3);
        margin-bottom: 40px;
        border-left: 6px solid #ff8c00;
    }
    .welcome-box h2 {
        margin: 0;
        font-size: 28px;
    }
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }
    .card {
        background-color: #1b2a3d;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.25);
        text-align: center;
        transition: 0.2s;
        border-top: 4px solid #ff8c00;
    }
    .card:hover {
        transform: translateY(-5px);
        background-color: #223449;
    }
    .card h3 {
        margin-top: 0;
        font-size: 22px;
        color: #ffb84d;
    }
    .card p {
        margin: 10px 0 20px;
        color: #dcdcdc;
    }
    .btn {
        background-color: #ff8c00;
        border: none;
        padding: 10px 22px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        color: black;
        font-weight: bold;
        text-decoration: none;
        display: inline-block;
    }
    .btn:hover {
        background-color: #ff9f33;
    }
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>KAI Ticketing</h1>
    <div class="nav-right">
        <a href="index.php">Beranda</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="dashboard-container">
    
    <div class="welcome-box">
        <h2>Halo, <?php echo htmlspecialchars($nama_user); ?>!</h2>
        <p>Selamat datang di dashboard kamu. Silakan pilih menu untuk mulai.</p>
    </div>

    <div class="card-grid">

        <div class="card">
            <h3>Cari Tiket Kereta</h3>
            <p>Mulai perjalananmu dengan mencari tiket kereta.</p>
            <a class="btn" href="index.php">Cari Tiket</a>
        </div>

        <div class="card">
            <h3>Profil</h3>
            <p>Lihat dan perbarui informasi akun kamu.</p>
            <a class="btn" href="profil.php">Edit Profil</a>
        </div>

    </div>

</div>

</body>
</html>
