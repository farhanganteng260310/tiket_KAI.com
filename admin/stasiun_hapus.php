<?php
require_once __DIR__ . '/../configs/connect.php';

$id = $_GET['id'];

// Hapus stasiun
mysqli_query($conn, "DELETE FROM stasiun WHERE id_stasiun = $id");

header("Location: stasiun.php");
exit;
