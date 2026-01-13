<?php
session_start();
require_once __DIR__ . '/configs/connect.php';
include 'navbar.php';

// Query stasiun untuk form
$stasiun = mysqli_query($conn, "SELECT * FROM stasiun ORDER BY nama_stasiun ASC");

// Query kereta untuk tabel daftar kereta
$kereta  = mysqli_query($conn, "SELECT * FROM kereta ORDER BY nama_kereta ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesan Tiket Kereta API</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
table {
    width: 100%;
    border-collapse: collapse;
    background: #1e293b;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 14px 18px;
    border-bottom: 1px solid #334155;
    text-align: left;
}

th {
    background: #475569;
    font-weight: bold;
}

/* Kolom lebih rapi dan seimbang */
th:nth-child(1), td:nth-child(1) {
    width: 80px;
    text-align: center;
}

th:nth-child(2), td:nth-child(2) {
    width: 35%;
}

th:nth-child(3), td:nth-child(3) {
    width: 25%;
}

th:nth-child(4), td:nth-child(4) {
    width: 20%;
}

/* Row hover */
tr:hover {
    background: #334155;
}


    body{
        font-family: Arial, sans-serif;
        background: #0f172a;
        color: #fff;
        margin: 0;
        padding: 0;
    }

    /* NAVBAR */
    .navbar{
        background: #002b5c;
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #ff7a00;
        position: sticky;
        top: 0;
        z-index: 50;
    }
    .navbar .logo{
        font-size: 20px;
        font-weight: bold;
        letter-spacing: .5px;
    }
    .navbar a{
        color: #fff;
        text-decoration: none;
        margin-left: 20px;
        font-size: 15px;
        font-weight: 500;
    }
    .navbar a:hover{
        color: #ffba66;
    }

    /* HERO */
    .hero{
        background: linear-gradient(120deg,#002b5c,#004c85);
        padding: 40px 20px;
        text-align: center;
    }
    .hero h1{
        margin: 0;
        font-size: 28px;
        font-weight: bold;
    }
    .hero p{
        margin: 6px 0 0;
        color: #d9e3f0;
    }

    /* CONTAINER */
    .container{
        max-width: 900px;
        margin: auto;
        padding: 20px;
    }

    /* FORM */
    .form-box{
        background: #1e293b;
        padding: 20px;
        border-radius: 12px;
        margin-top: -40px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.4);
    }
    label{
        font-size: 14px;
        color: #cbd5e1;
    }
    select, input[type=date], input[type=number]{
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: none;
        margin-top: 4px;
        margin-bottom: 12px;
        background: #334155;
        color: #fff;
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

    /* TABLE */
    table{
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        background: #1e293b;
        border-radius: 8px;
        overflow: hidden;
    }
    th, td{
        padding: 12px;
        border-bottom: 1px solid #334155;
    }
    th{
        background: #475569;
    }
    tr:hover{
        background: #334155;
    }
</style>
</head>
<body>

<!-- HERO -->
<div class="hero">
    <h1>Pesan Tiket Kereta Api</h1>
    <p>Temukan perjalanan terbaik untuk kamu</p>
</div>

<div class="container">

    <!-- FORM PENCARIAN -->
    <div class="form-box">
        <form action="hasil.php" method="GET">
            <label>Stasiun Asal</label>
            <select name="asal" required>
                <option value="">-- Pilih Stasiun --</option>
                <?php while($s = mysqli_fetch_assoc($stasiun)): ?>
                    <option value="<?= $s['id_stasiun'] ?>"><?= $s['nama_stasiun'] ?></option>
                <?php endwhile; ?>
            </select>

            <label>Stasiun Tujuan</label>
            <select name="tujuan" required>
                <option value="">-- Pilih Stasiun --</option>
                <?php
                $st2 = mysqli_query($conn, "SELECT * FROM stasiun ORDER BY nama_stasiun ASC");
                while($t = mysqli_fetch_assoc($st2)): ?>
                    <option value="<?= $t['id_stasiun'] ?>"><?= $t['nama_stasiun'] ?></option>
                <?php endwhile; ?>
            </select>

            <label>Tanggal Berangkat</label>
            <input type="date" name="tanggal" required>

            <label>Jumlah Tiket</label>
            <input type="number" name="jumlah" min="1" value="1" required>

            <button type="submit">Cari Kereta</button>
        </form>
    </div>

    <h2 style="margin-top:40px;">Daftar Kereta</h2>

    <!-- TABEL KERETA -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kereta</th>
                <th>Kelas</th>
                <th>Harga Tiket</th>
            </tr>
        </thead>
        <tbody>
            <?php while($k = mysqli_fetch_assoc($kereta)): ?>
            <tr>
                <td><?= $k['id_kereta'] ?></td>
                <td><?= $k['nama_kereta'] ?></td>
                <td><?= $k['kelas'] ?></td>
                <td>Rp <?= number_format($k['harga_tiket'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
