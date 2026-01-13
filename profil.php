<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user berdasarkan id_penumpang
$stmt = mysqli_prepare($conn, "SELECT id_penumpang, nama, email, no_hp, role FROM users WHERE id_penumpang = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    echo "User tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Saya</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body{
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: #0f172a;
        color: #fff;
    }

    .navbar {
        background-color: #002b59;
        padding: 18px 30px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 4px solid #f59e0b;
    }
    .navbar a {
        color: white;
        margin-left: 20px;
        text-decoration: none;
        font-size: 18px;
    }

    .container {
        max-width: 700px;
        margin: 40px auto;
        padding: 25px;
        background: #1e293b;
        border-radius: 10px;
    }

    h1 {
        margin-top: 0;
    }

    .info-box {
        margin-top: 20px;
        background: #334155;
        padding: 20px;
        border-radius: 10px;
    }

    .info-box p {
        margin: 10px 0;
        font-size: 17px;
    }

    .btn-edit {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 20px;
        background: #f59e0b;
        color: black;
        font-weight: bold;
        text-decoration: none;
        border-radius: 8px;
        font-size: 16px;
    }

    .btn-edit:hover {
        background: #ffb647;
    }

</style>
</head>
<body>

<div class="navbar">
    <div style="font-size: 24px; font-weight: bold;">KAI Ticketing</div>
    <div>
        <a href="dashboard.php">Beranda</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Profil Saya</h1>

    <div class="info-box">
        <p><strong>Nama:</strong> <?= htmlspecialchars($user['nama']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>No HP:</strong> <?= htmlspecialchars($user['no_hp']) ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
    </div>

    <a href="profil_edit.php" class="btn-edit">Edit Profil</a>
</div>

</body>
</html>
