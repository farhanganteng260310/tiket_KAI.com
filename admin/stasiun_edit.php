<?php
require_once __DIR__ . '/../configs/connect.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM stasiun WHERE id_stasiun = $id");
$s = mysqli_fetch_assoc($data);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = $_POST['nama_stasiun'];
    $kota = $_POST['kota'];

    mysqli_query($conn, "UPDATE stasiun 
                         SET nama_stasiun = '$nama', kota = '$kota'
                         WHERE id_stasiun = $id");

    header("Location: stasiun.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Stasiun</title>
<link rel="stylesheet" href="../assets/dashboard/style.css">
</head>
<body>

<div class="wrap">

    <?php include '../includes/sidebar.php'; ?>

    <div class="content">
        <h2>Edit Stasiun</h2>

        <form method="POST">

            <label>Nama Stasiun</label>
            <input type="text" name="nama_stasiun" value="<?= $s['nama_stasiun'] ?>" required>

            <label>Kota</label>
            <input type="text" name="kota" value="<?= $s['kota'] ?>" required>

            <button type="submit" class="btn btn-edit">Update</button>

        </form>

    </div>
</div>

</body>
</html>
