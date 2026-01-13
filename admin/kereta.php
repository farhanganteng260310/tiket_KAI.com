<?php
require_once __DIR__ . '/../configs/connect.php';

// Ambil data kereta
$kereta = mysqli_query($conn, "SELECT * FROM kereta ORDER BY nama_kereta ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Kereta - Admin KAI</title>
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
        <h2>Data Kereta</h2>
        <p>Daftar seluruh kereta yang tersedia di sistem.</p>

        <a href="kereta_tambah.php" class="btn btn-add">+ Tambah Kereta</a>
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kereta</th>
                        <th>Kelas</th>
                        <th>Harga Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($k = mysqli_fetch_assoc($kereta)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $k['nama_kereta'] ?></td>
                        <td><?= $k['kelas'] ?></td>
                        <td>Rp <?= number_format($k['harga_tiket'], 0, ',', '.') ?></td>
                        <td>
                            <a href="kereta_edit.php?id=<?= $k['id_kereta'] ?>" class="btn btn-edit">Edit</a>
                            <a href="kereta_hapus.php?id=<?= $k['id_kereta'] ?>" class="btn btn-delete" onclick="return confirm('Hapus kereta ini?')">Delete</a>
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
