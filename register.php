<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

$success = "";
$error = "";

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "users";

    // Cek email sudah terpakai atau belum
    $cek = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $cek->bind_param("s", $email);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        $error = "Email sudah digunakan!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (nama, no_hp, role, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $no_hp, $role, $email, $password);

        if ($stmt->execute()) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Gagal menyimpan data!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register Akun</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
    body{
        font-family: Arial, sans-serif;
        background: #0f172a;
        color: #fff;
        margin: 0;
        padding: 0;
    }

    .navbar{
        background: #002b5c;
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #ff7a00;
    }
    .navbar .logo{
        font-size: 20px;
        font-weight: bold;
    }
    .navbar a{
        color: #fff;
        text-decoration: none;
        margin-left: 20px;
        font-weight: 500;
    }
    .navbar a:hover{
        color: #ffba66;
    }

    .container{
        max-width: 450px;
        margin: 40px auto;
        background: #1e293b;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.4);
    }

    input{
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: none;
        margin: 8px 0;
        background: #334155;
        color: #fff;
    }

    button{
        width: 100%;
        padding: 12px;
        background: #ff7a00;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        color: #000;
    }
    button:hover{
        background: #ff9b38;
    }

    .alert{
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 10px;
        font-size: 14px;
    }
    .error{ background:#b91c1c; }
    .success{ background:#15803d; }
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">KAI Ticketing</div>
    <div>
        <a href="index.php">Beranda</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>

<div class="container">
    <h2 style="text-align:center;">Register Akun</h2>

    <?php if($error != ""): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>

    <?php if($success != ""): ?>
        <div class="alert success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>No HP</label>
        <input type="text" name="no_hp" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Daftar Sekarang</button>
    </form>
</div>

</body>
</html>
