<?php
require_once __DIR__ . '/../configs/connect.php';

// Ambil data stasiun
$stasiun = mysqli_query($conn, "SELECT * FROM stasiun ORDER BY nama_stasiun ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Stasiun - Admin KAI</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="../assets/dashboard/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">Admin Dashboard KAI</div>

<div class="wrap">

    <!-- Sidebar -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- CONTENT -->
    <div class="content">
        <h2>Data Stasiun</h2>
        <p>Daftar seluruh stasiun yang terdaftar di sistem.</p>

        <!-- TOMBOL TAMBAH -->
        <a href="stasiun_tambah.php" class="btn btn-add">+ Tambah Stasiun</a>
        <br><br>


        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Stasiun</th>
                        <th>Kota</th>
                        <th>aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($s = mysqli_fetch_assoc($stasiun)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $s['nama_stasiun'] ?></td>
                        <td><?= $s['kota'] ?></td>
                        <td>
                            <a href="stasiun_edit.php?id=<?= $s['id_stasiun'] ?>" class="btn btn-edit">Edit</a>
                            <a href="stasiun_hapus.php?id=<?= $s['id_stasiun'] ?>" class="btn btn-delete" onclick="return confirm('Hapus stasiun ini?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
