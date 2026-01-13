<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// Ambil data dari GET (sanitize)
$asal    = (int)($_GET['asal'] ?? 0);
$tujuan  = (int)($_GET['tujuan'] ?? 0);
$tanggal = $_GET['tanggal'] ?? '';
$jumlah  = max(1, (int)($_GET['jumlah'] ?? 1));

// Ambil nama stasiun
$asalNama = '';
$tujuanNama = '';

if ($asal > 0) {
    $stmt = mysqli_prepare($conn, "SELECT nama_stasiun FROM stasiun WHERE id_stasiun = ?");
    mysqli_stmt_bind_param($stmt, 'i', $asal);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $asalNama);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

if ($tujuan > 0) {
    $stmt = mysqli_prepare($conn, "SELECT nama_stasiun FROM stasiun WHERE id_stasiun = ?");
    mysqli_stmt_bind_param($stmt, 'i', $tujuan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $tujuanNama);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

// Query kereta (jam dari tabel kereta, bukan stasiun)
$kereta = false;

if ($asal > 0 && $tujuan > 0) {
    $sql = "
        SELECT 
            kereta.*,
            st_asal.nama_stasiun AS asal_nama,
            st_tujuan.nama_stasiun AS tujuan_nama
        FROM kereta
        JOIN stasiun AS st_asal ON st_asal.id_stasiun = kereta.id_stasiun_asal
        JOIN stasiun AS st_tujuan ON st_tujuan.id_stasiun = kereta.id_stasiun_tujuan
        WHERE kereta.id_stasiun_asal = ? 
          AND kereta.id_stasiun_tujuan = ?
        ORDER BY kereta.nama_kereta ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $asal, $tujuan);
    mysqli_stmt_execute($stmt);
    $kereta = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

} else {
    // Jika asal & tujuan tidak dipilih
    $kereta = mysqli_query($conn, "
        SELECT kereta.* 
        FROM kereta 
        ORDER BY nama_kereta ASC
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Pencarian Kereta</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>

.navbar {
    background-color: #002b59;
    padding: 18px 30px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 4px solid #f59e0b;
}
.navbar .logo {
    font-size: 26px;
    font-weight: bold;
}
.navbar ul {
    list-style: none;
    display: flex;
    gap: 25px;
}
.navbar ul li a {
    color: white;
    text-decoration: none;
    font-size: 18px;
}
.navbar ul li a:hover {
    text-decoration: underline;
}

body {
    font-family: Arial;
    background: #0f172a;
    color: #fff;
    margin: 0;
    padding: 0;
}
.container {
    padding: 30px;
}
h1 {
    font-size: 36px;
    margin-bottom: 20px;
}
.card {
    background: #1e293b;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
}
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
a.btn {
    background: #f59e0b;
    padding: 8px 15px;
    border-radius: 6px;
    color: black;
    text-decoration: none;
    font-weight: bold;
}
a.btn:hover {
    background: #e48a06;
}

</style>
</head>
<body>

<div class="navbar">
    <div class="logo">KAI Ticketing</div>
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="jadwal.php">Jadwal</a></li>
        <li><a href="pemesanan.php">Pemesanan</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="container">

<h1>Hasil Pencarian Kereta</h1>

<div class="card">
    <p><strong>Asal:</strong> <?= htmlspecialchars($asalNama) ?></p>
    <p><strong>Tujuan:</strong> <?= htmlspecialchars($tujuanNama) ?></p>
    <p><strong>Tanggal:</strong> <?= htmlspecialchars($tanggal) ?></p>
    <p><strong>Jumlah Tiket:</strong> <?= $jumlah ?></p>
</div>

<h2>Kereta Tersedia</h2>

<div class="card">
<table>
    <thead>
        <tr>
            <th>Nama Kereta</th>
            <th>Kelas</th>
            <th>Harga</th>
            <th>Berangkat</th>
            <th>Tiba</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

        <?php if ($kereta && mysqli_num_rows($kereta) > 0): ?>
            <?php while($k = mysqli_fetch_assoc($kereta)): ?>
            <tr>
                <td><?= htmlspecialchars($k['nama_kereta']) ?></td>
                <td><?= htmlspecialchars($k['kelas']) ?></td>
                <td>Rp <?= number_format((int)$k['harga_tiket'], 0, ',', '.') ?></td>

                <td><?= substr($k['jam_keberangkatan'], 0, 5) ?></td>
                <td><?= substr($k['jam_perkiraan_tiba'], 0, 5) ?></td>

                <td>
                    <a class="btn" href="pesan.php?
                        id=<?= urlencode($k['id_kereta']) ?>&
                        asal=<?= urlencode($asal) ?>&
                        tujuan=<?= urlencode($tujuan) ?>&
                        tanggal=<?= urlencode($tanggal) ?>&
                        jumlah=<?= urlencode($jumlah) ?>">
                        Pesan
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

        <?php else: ?>
            <tr><td colspan="6">Tidak ada kereta ditemukan.</td></tr>
        <?php endif; ?>

    </tbody>
</table>
</div>

</div>

</body>
</html>
