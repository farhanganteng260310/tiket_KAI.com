<?php
require_once __DIR__ . '/../configs/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = $_POST['nama_stasiun'];
    $kota = $_POST['kota'];

    mysqli_query($conn, "INSERT INTO stasiun (nama_stasiun, kota) VALUES ('$nama', '$kota')");

    header("Location: stasiun.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Stasiun</title>
<link rel="stylesheet" href="../assets/dashboard/style.css">
</head>
<body>

<div class="wrap">

    <?php include '../includes/sidebar.php'; ?>

    <div class="content">
        <h2>Tambah Stasiun</h2>

        <form method="POST">

            <label>Nama Stasiun</label>
            <input type="text" name="nama_stasiun" required>

            <label>Kota</label>
            <input type="text" name="kota" required>

            <button type="submit" class="btn btn-add">Simpan</button>

        </form>
    </div>
</div>

</body>
</html>
