<?php
require_once __DIR__ . '/../configs/connect.php';

// Ambil data user / penumpang
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id_penumpang ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Users - Admin KAI</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="../assets/dashboard/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">Admin Dashboard KAI</div>

<div class="wrap">

    <!-- SIDEBAR -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- CONTENT -->
    <div class="content">
        <h2>Data Users</h2>
        <p>Daftar seluruh penumpang / pengguna sistem.</p>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Penumpang</th>
                        <th>Nama</th>
                        <th>No HP</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($u = mysqli_fetch_assoc($users)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $u['id_penumpang'] ?></td>
                        <td><?= $u['nama'] ?></td>
                        <td><?= $u['no_hp'] ?></td>
                        <td><?= $u['role'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
