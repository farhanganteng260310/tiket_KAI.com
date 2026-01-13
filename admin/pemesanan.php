<?php
require_once __DIR__ . '/../configs/connect.php';

// Query ambil data pemesanan + join tabel lain
$q = "
    SELECT 
        p.id_pemesanan,
        u.nama AS nama_penumpang,
        u.no_hp,
        k.nama_kereta,
        k.kelas,
        k.harga_tiket,
        st_asal.nama_stasiun AS asal,
        st_tujuan.nama_stasiun AS tujuan,
        p.tanggal,
        p.harga AS total_harga
    FROM pemesanan p
    JOIN users u ON u.id_penumpang = p.id_penumpang
    JOIN kereta k ON k.id_kereta = p.id_kereta
    JOIN stasiun st_asal ON st_asal.id_stasiun = k.id_stasiun_asal
    JOIN stasiun st_tujuan ON st_tujuan.id_stasiun = k.id_stasiun_tujuan
    ORDER BY p.id_pemesanan DESC
";

$pemesanan = mysqli_query($conn, $q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pemesanan - Admin KAI</title>
<link rel="stylesheet" href="../assets/dashboard/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<div class="navbar">Admin Dashboard KAI</div>

<div class="wrap">

    <?php include '../includes/sidebar.php'; ?>

    <div class="content">
        <h2>Data Pemesanan</h2>
        <p>Daftar seluruh pemesanan tiket kereta</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Penumpang</th>
                    <th>Kereta</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>No HP</th>
                    <th>Total Harga</th>
                </tr>
            </thead>

            <tbody>
                <?php while($p = mysqli_fetch_assoc($pemesanan)): ?>

                <?php 
                    // Hitung jumlah tiket
                    $jumlah_tiket = 0;
                    if ($p['harga_tiket'] > 0) {
                        $jumlah_tiket = $p['total_harga'] / $p['harga_tiket'];
                    }
                ?>

                <tr>
                    <td><?= $p['id_pemesanan'] ?></td>
                    <td><?= $p['nama_penumpang'] ?></td>
                    <td><?= $p['nama_kereta'] ?> (<?= $p['kelas'] ?>)</td>
                    <td><?= $p['asal'] ?></td>
                    <td><?= $p['tujuan'] ?></td>
                    <td><?= $p['tanggal'] ?></td>
                    <td><?= $jumlah_tiket ?></td>
                    <td><?= $p['no_hp'] ?></td>
                    <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>

        </table>

    </div>
</div>

</body>
</html>
