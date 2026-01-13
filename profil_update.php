<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// Pastikan login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$nama  = trim($_POST['nama']);
$email = trim($_POST['email']);
$no_hp = trim($_POST['no_hp']);
$password = trim($_POST['password']);

// Pastikan field utama terisi
if ($nama === "" || $email === "" || $no_hp === "") {
    die("Semua field wajib diisi (kecuali password).");
}

if (!empty($password)) {
    // Update password juga
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "
        UPDATE users SET 
            nama = ?, 
            email = ?, 
            no_hp = ?, 
            password = ?
        WHERE id_penumpang = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi",
        $nama, $email, $no_hp, $password_hash, $user_id
    );

} else {
    // Tanpa password
    $sql = "
        UPDATE users SET 
            nama = ?, 
            email = ?, 
            no_hp = ?
        WHERE id_penumpang = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi",
        $nama, $email, $no_hp, $user_id
    );
}

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Redirect ke profil
header("Location: profil.php");
exit;
?>