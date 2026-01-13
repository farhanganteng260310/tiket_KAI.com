<?php
require_once __DIR__ . '/../configs/connect.php';

// Cek apakah ID ada
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: kereta.php");
    exit;
}

$id = (int)$_GET['id'];

// Prepared statement untuk hapus
$query = "DELETE FROM kereta WHERE id_kereta = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: kereta.php");
exit;
?>