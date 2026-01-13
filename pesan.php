<?php
session_start();
require_once __DIR__ . '/configs/connect.php';

// Ambil data dari GET
$id = $_GET['id'] ?? 0;
$asal = $_GET['asal'] ?? '';
$tujuan = $_GET['tujuan'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';
$jumlah = $_GET['jumlah'] ?? 1;

// Ambil data kereta
$kereta = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kereta WHERE id_kereta = '$id'"));
$harga_satuan = (int)$kereta['harga_tiket'];
$total_harga  = $harga_satuan * (int)$jumlah;
$asalNama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_stasiun FROM stasiun WHERE id_stasiun = '$asal'"))['nama_stasiun'] ?? '';
$tujuanNama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_stasiun FROM stasiun WHERE id_stasiun = '$tujuan'"))['nama_stasiun'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Form Pemesanan</title>
<style>
    body{
        font-family: Arial, sans-serif;
        background: #0f172a; /* sama seperti halaman sebelumnya */
        color: #fff; /* teks putih */
        margin: 0;
        padding: 20px;
    }

    .container{
        max-width: 900px;
        margin: auto;
    }

    h1{
        margin-bottom: 20px;
    }

    .card{
        background: #1e293b; /* warna card sama */
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    label{
        display: block;
        margin-top: 10px;
        margin-bottom: 4px;
        color: #cbd5e1; /* abu-abu terang */
    }

    input{
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        margin-bottom: 12px;
        background: #334155; /* warna input sama */
        color: #fff;
    }

    .btn{
        background: #ff7a00; /* oranye sama */
        padding: 14px;
        border: none;
        border-radius: 8px;
        color: #000;
        font-weight: bold;
        width: 100%;
        font-size: 16px;
        cursor: pointer;
        margin-top: 10px;
    }

    .btn:hover{
        background: #ff9b38; /* sedikit lebih terang */
    }
</style>
</head>
<body>

<div class="container">
    <h1>Pemesanan Tiket</h1>

        <div class="card">
            <h3>Detail Perjalanan</h3>
            <div style="margin-top:15px; padding:12px; background:#334155; border-radius:8px;">
        <strong>Pembayaran:</strong><br>
        Pembayaran dilakukan <b>di tempat saat keberangkatan</b> sebelum naik kereta.
        Silakan datang minimal <b>30 menit sebelum jadwal</b>.
        </div>
        <p><strong>Kereta:</strong> <?= $kereta['nama_kereta'] ?></p>
        <p><strong>Kelas:</strong> <?= $kereta['kelas'] ?></p>
        <p><strong>Asal:</strong> <?= $asalNama ?></p>
        <p><strong>Tujuan:</strong> <?= $tujuanNama ?></p>
        <p><strong>Tanggal:</strong> <?= $tanggal ?></p>
        <p><strong>Jumlah Tiket:</strong> <?= $jumlah ?></p>
        <p><strong>Harga per Tiket:</strong> Rp <?= number_format($harga_satuan, 0, ',', '.') ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format($total_harga, 0, ',', '.') ?></p>

    </div>

    <div class="card">
        <h3>Data Penumpang</h3>
        <form action="proses_pesan.php" method="POST">
            <input type="hidden" name="id_kereta" value="<?= $id ?>">
            <input type="hidden" name="asal" value="<?= $asal ?>">
            <input type="hidden" name="tujuan" value="<?= $tujuan ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
            <input type="hidden" name="jumlah" value="<?= $jumlah ?>">
            <input type="hidden" name="total_harga" value="<?= $total_harga ?>">


            <label>Nama Penumpang</label>
            <input type="text" name="nama" required>

            <label>No HP</label>
            <input type="number" name="no_hp" required>

            <button type="submit" class="btn">Konfirmasi Pemesanan</button>
        </form>
    </div>
</div>

</body>
</html>
