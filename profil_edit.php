<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT id_penumpang, nama, email, no_hp FROM users WHERE id_penumpang = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    echo "User tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Profil</title>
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

    label {
        display: block;
        margin-top: 15px;
        font-size: 16px;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border-radius: 8px;
        border: none;
        background: #334155;
        color: #fff;
    }

    .btn-save {
        margin-top: 25px;
        padding: 12px 20px;
        background: #f59e0b;
        color: black;
        font-weight: bold;
        border-radius: 8px;
        font-size: 16px;
        border: none;
        cursor: pointer;
    }

    .btn-save:hover {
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

    <h2>Edit Profil</h2>

    <form method="POST" action="profil_update.php">

        <label>Nama</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>No HP</label>
        <input type="text" name="no_hp" value="<?= htmlspecialchars($user['no_hp']) ?>" required>

        <label>Password Baru (opsional)</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">

        <button type="submit" class="btn-save">Simpan Perubahan</button>

    </form>

</div>

</body>
</html>
