<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// Jika tombol login ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Ambil user berdasarkan email (MySQLi)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id_penumpang'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;
    }

    $error = "Email atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Akun</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
    body{
        font-family: Arial, sans-serif;
        background: #0f172a;
        color: #fff;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-container{
        max-width: 420px;
        width: 100%;
        background: #1e293b;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.4);
        text-align: center;
    }

    .login-container img{
        margin-top: 5px;
        margin-bottom: 10px;
    }

    input{
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        margin: 8px 0 15px;
        background: #334155;
        color: #fff;
        font-size: 15px;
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
        background: #b91c1c;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    a{
        color: #ffba66;
        text-decoration: none;
        font-size: 14px;
    }
    a:hover{
        text-decoration: underline;
    }
</style>
</head>

<body>

<div class="login-container">

    <!-- Logo KAI -->
    <img src="configs/logo.png" alt="Logo KAI" width="140">

    <h2 style="margin-bottom: 10px;">Login Akun</h2>

    <?php if (!empty($error)): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">

        <input name="email" type="email" placeholder="Email" required>

        <input name="password" type="password" placeholder="Password" required>

        <button type="submit">Masuk</button>
    </form>

    <p style="margin-top: 15px;">
        Belum punya akun?  
        <a href="register.php">Daftar di sini</a>
    </p>

</div>

</body>
</html>
