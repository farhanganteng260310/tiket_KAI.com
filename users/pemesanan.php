<?php
session_start();
require_once __DIR__ . '/../configs/connect.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// AUTO DELETE TIKET LAMA
$today = date("Y-m-d");

$delete = mysqli_prepare($conn, "
    DELETE FROM pemesanan 
    WHERE id_penumpang = ? AND tanggal < ?
");
mysqli_stmt_bind_param($delete, "is", $id_user, $today);
mysqli_stmt_execute($delete);
mysqli_stmt_close($delete);

// QUERY PEMESANAN USER
$sql = "
    SELECT 
        p.id_pemesanan,
        p.tanggal,
        p.harga,
        k.nama_kereta,
        k.kelas,
        st_asal.nama_stasiun AS asal,
        st_tujuan.nama_stasiun AS tujuan,
        k.jam_keberangkatan,
        k.jam_perkiraan_tiba
    FROM pemesanan p
    JOIN kereta k ON k.id_kereta = p.id_kereta
    JOIN stasiun st_asal ON st_asal.id_stasiun = k.id_stasiun_asal
    JOIN stasiun st_tujuan ON st_tujuan.id_stasiun = k.id_stasiun_tujuan
    WHERE p.id_penumpang = ?
    ORDER BY p.id_pemesanan DESC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pemesanan</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body{
        margin: 0;
        padding: 0;
        background: #0f172a;
        font-family: Arial, sans-serif;
        color: #fff;
    }

    /* Navbar */
    .navbar {
        background-color: #002b59;
        padding: 18px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 4px solid #f59e0b;
    }
    .navbar a {
        color: #fff;
        margin-left: 20px;
        text-decoration: none;
        font-size: 18px;
    }

    /* Container */
    .container {
        width: 90%;
        margin: 40px auto;
    }

    h1 {
        font-size: 32px;
        margin-bottom: 20px;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        background: #1e293b;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #334155;
    }

    th {
        background: #475569;
        text-align: left;
    }

    .no-data {
        padding: 20px;
        background: #1e293b;
        border-radius: 10px;
        text-align: center;
    }
</style>
</head>

<body>

<div class="navbar">
    <div style="font-size: 24px; font-weight: bold;">KAI Ticketing</div>
    <div>
        <a href="../index.php">Beranda</a>
        <a href="pemesanan.php">Tiket</a>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Riwayat Pemesanan Tiket</h1>

<?php if (mysqli_num_rows($result) === 0): ?>

    <div class="no-data">
        Anda tidak memiliki jadwal.
    </div>

<?php else: ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Kereta</th>
            <th>Asal</th>
            <th>Tujuan</th>
            <th>Tanggal</th>
            <th>Berangkat</th>
            <th>Tiba</th>
            <th>Total Harga</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id_pemesanan'] ?></td>
            <td><?= htmlspecialchars($row['nama_kereta']) ?> (<?= $row['kelas'] ?>)</td>
            <td><?= htmlspecialchars($row['asal']) ?></td>
            <td><?= htmlspecialchars($row['tujuan']) ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= substr($row['jam_keberangkatan'], 0, 5) ?></td>
            <td><?= substr($row['jam_perkiraan_tiba'], 0, 5) ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php endif; ?>

</div>

</body>
</html>
