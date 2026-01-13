<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// ==========================
// CEK LOGIN
// ==========================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_penumpang = (int) $_SESSION['user_id'];

// ==========================
// AMBIL DATA FORM
// ==========================
$id_kereta = (int) ($_POST['id_kereta'] ?? 0);
$tanggal   = $_POST['tanggal'] ?? '';
$jumlah    = max(1, (int) ($_POST['jumlah'] ?? 1));

// ==========================
// CEK KERETA
// ==========================
$qKereta = mysqli_query($conn, "SELECT harga_tiket FROM kereta WHERE id_kereta = '$id_kereta'");
$kereta  = mysqli_fetch_assoc($qKereta);

if (!$kereta) {
    die("Kereta tidak ditemukan!");
}

// ==========================
// HITUNG TOTAL HARGA (AMAN)
// ==========================
$harga_tiket = (int) $kereta['harga_tiket'];
$total_harga = $harga_tiket * $jumlah;

// ==========================
// INSERT PEMESANAN
// ==========================
$sql = "
    INSERT INTO pemesanan 
    (id_penumpang, id_kereta, tanggal, harga)
    VALUES
    ('$id_penumpang', '$id_kereta', '$tanggal', '$total_harga')
";

if (!mysqli_query($conn, $sql)) {
    die("Gagal menyimpan pemesanan: " . mysqli_error($conn));
}

// ==========================
// REDIRECT SUKSES
// ==========================
header("Location: sukses.php");
exit;
?>