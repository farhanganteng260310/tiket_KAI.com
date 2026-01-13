<?php
require_once __DIR__ . '/../configs/connect.php';

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: kereta.php");
    exit;
}

$id = (int)$_GET['id'];

// Ambil data kereta
$stmt = mysqli_prepare($conn, "SELECT * FROM kereta WHERE id_kereta = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$k = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Jika data tidak ditemukan
if (!$k) {
    header("Location: kereta.php");
    exit;
}

// Ambil data stasiun
$stasiun1 = mysqli_query($conn, "SELECT * FROM stasiun ORDER BY nama_stasiun ASC");
$stasiun2 = mysqli_query($conn, "SELECT * FROM stasiun ORDER BY nama_stasiun ASC");

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama   = $_POST['nama_kereta'];
    $kelas  = $_POST['kelas'];
    $harga  = $_POST['harga_tiket'];
    $asal   = $_POST['id_stasiun_asal'];
    $tujuan = $_POST['id_stasiun_tujuan'];
    $jam_keberangkatan = $_POST['jam_keberangkatan'];
    $jam_perkiraan_tiba = $_POST['jam_perkiraan_tiba'];

    $update = "
        UPDATE kereta SET 
            nama_kereta = ?,
            kelas = ?,
            harga_tiket = ?,
            id_stasiun_asal = ?,
            id_stasiun_tujuan = ?,
            jam_keberangkatan = ?,
            jam_perkiraan_tiba = ?
        WHERE id_kereta = ?
    ";

    $stmt = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param(
        $stmt,
        "ssdiissi",
        $nama,
        $kelas,
        $harga,
        $asal,
        $tujuan,
        $jam_keberangkatan,
        $jam_perkiraan_tiba,
        $id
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
<title>Edit Kereta</title>
<link rel="stylesheet" href="../assets/dashboard/style.css">
</head>
<body>

<div class="wrap">
    <?php include '../includes/sidebar.php'; ?>

    <div class="content">
        <h2>Edit Kereta</h2>

        <form method="POST">

            <label>Nama Kereta</label>
            <input type="text" name="nama_kereta" value="<?= $k['nama_kereta'] ?>" required>

            <label>Kelas</label>
            <input type="text" name="kelas" value="<?= $k['kelas'] ?>" required>

            <label>Harga Tiket</label>
            <input type="number" name="harga_tiket" value="<?= $k['harga_tiket'] ?>" required>

            <label>Stasiun Asal</label>
            <select name="id_stasiun_asal" required>
                <option value="">-- Pilih Stasiun Asal --</option>
                <?php while($s = mysqli_fetch_assoc($stasiun1)): ?>
                    <option value="<?= $s['id_stasiun'] ?>" 
                        <?= ($s['id_stasiun'] == $k['id_stasiun_asal']) ? 'selected' : '' ?>>
                        <?= $s['nama_stasiun'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Stasiun Tujuan</label>
            <select name="id_stasiun_tujuan" required>
                <option value="">-- Pilih Stasiun Tujuan --</option>
                <?php while($s2 = mysqli_fetch_assoc($stasiun2)): ?>
                    <option value="<?= $s2['id_stasiun'] ?>"
                        <?= ($s2['id_stasiun'] == $k['id_stasiun_tujuan']) ? 'selected' : '' ?>>
                        <?= $s2['nama_stasiun'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Jam Keberangkatan</label>
            <input type="time" name="jam_keberangkatan" value="<?= $k['jam_keberangkatan'] ?>" required>

            <label>Jam Perkiraan Tiba</label>
            <input type="time" name="jam_perkiraan_tiba" value="<?= $k['jam_perkiraan_tiba'] ?>" required>

            <button type="submit" class="btn btn-edit">Update</button>
        </form>
    </div>
</div>

</body>
</html>
