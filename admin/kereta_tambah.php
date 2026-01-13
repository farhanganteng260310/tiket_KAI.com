<?php
require_once __DIR__ . '/../configs/connect.php';

// Ambil data stasiun untuk dropdown
$stasiun = mysqli_query($conn, "SELECT * FROM stasiun ORDER BY nama_stasiun ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama   = $_POST['nama_kereta'];
    $kelas  = $_POST['kelas'];
    $harga  = $_POST['harga_tiket'];
    $asal   = $_POST['id_stasiun_asal'];
    $tujuan = $_POST['id_stasiun_tujuan'];
    $jam_keberangkatan = $_POST['jam_keberangkatan'];
    $jam_perkiraan_tiba = $_POST['jam_perkiraan_tiba'];

    // Query insert pakai prepared statement
    $query = "INSERT INTO kereta 
                (nama_kereta, kelas, harga_tiket, id_stasiun_asal, id_stasiun_tujuan, jam_keberangkatan, jam_perkiraan_tiba)
              VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssdiiss",
        $nama,
        $kelas,
        $harga,
        $asal,
        $tujuan,
        $jam_keberangkatan,
        $jam_perkiraan_tiba
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: kereta.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Kereta</title>
<link rel="stylesheet" href="../assets/dashboard/style.css">
</head>
<body>

<div class="wrap">
    
    <?php include '../includes/sidebar.php'; ?>

    <div class="content">
        <h2>Tambah Kereta</h2>

        <form method="POST">

            <label>Nama Kereta</label>
            <input type="text" name="nama_kereta" required>

            <label>Kelas</label>
            <input type="text" name="kelas" required>

            <label>Harga Tiket</label>
            <input type="number" name="harga_tiket" required>

            <label>Stasiun Asal</label>
            <select name="id_stasiun_asal" required>
                <option value="">-- Pilih Stasiun Asal --</option>
                <?php while($s = mysqli_fetch_assoc($stasiun)): ?>
                    <option value="<?= $s['id_stasiun'] ?>">
                        <?= $s['nama_stasiun'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <?php 
            // ambil ulang data karena result sebelumnya sudah habis
            $stasiun2 = mysqli_query($conn, "SELECT * FROM stasiun ORDER BY nama_stasiun ASC");
            ?>

            <label>Stasiun Tujuan</label>
            <select name="id_stasiun_tujuan" required>
                <option value="">-- Pilih Stasiun Tujuan --</option>
                <?php while($s2 = mysqli_fetch_assoc($stasiun2)): ?>
                    <option value="<?= $s2['id_stasiun'] ?>">
                        <?= $s2['nama_stasiun'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Jam Keberangkatan</label>
            <input type="time" name="jam_keberangkatan" required>

            <label>Jam Perkiraan Tiba</label>
            <input type="time" name="jam_perkiraan_tiba" required>

            <button type="submit" class="btn btn-add">Simpan</button>

        </form>

    </div>
</div>

</body>
</html>
