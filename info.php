<?php
session_start();
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Info Kelas Kereta</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{
    font-family: Arial, sans-serif;
    background: #0f172a;
    color: #fff;
    margin: 0;
    padding: 0;
}

.info-container{
    max-width: 900px;
    margin: auto;
    padding: 20px;
}

h1{
    text-align: center;
    margin-bottom: 20px;
}

.card{
    background: #1e293b;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 20px;
    display: flex;
    gap: 15px;
    align-items: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.35);
}

.card img{
    width: 180px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #475569;
}

.card h2{
    margin: 0;
    margin-bottom: 6px;
    color: #ffd28a;
}

.card p{
    font-size: 14px;
    line-height: 1.5;
    color: #d1d5db;
}

</style>
</head>
<body>

<div class="info-container">
    <h1>Informasi Kelas Kereta Api</h1>

    <div class="card">
        <img src="assets/img/eksekutif.jpg" alt="Kelas Eksekutif">
        <div>
            <h2>Kelas Eksekutif</h2>
            <p>
                Kenyamanan terbaik dengan kursi yang dapat direbahkan, AC, colokan listrik,
                serta jarak antar kursi yang lebih luas. Biasanya menggunakan rangkaian
                kereta seri Argo atau KA jarak jauh lainnya.
            </p>
        </div>
    </div>

    <div class="card">
        <img src="assets/img/luxury.jpg" alt="Kelas Bisnis">
        <div>
            <h2>Kelas Luxury</h2>
            <p>
                Kursi dapat diatur posisinya, ruang duduk cukup nyaman dengan AC dan fasilitas
                standar perjalanan jarak menengah hingga jauh. Harga lebih terjangkau dibanding eksekutif.
            </p>
        </div>
    </div>

    <div class="card">
        <img src="assets/img/ekonomi.jpg" alt="Kelas Ekonomi">
        <div>
            <h2>Kelas Ekonomi</h2>
            <p>
                Paling populer dan terjangkau. Fasilitas AC, kursi 2-3 atau 3-3, serta akses
                pelayanan standar yang cocok untuk perjalanan jarak jauh.
            </p>
        </div>
    </div>

</div>

</body>
</html>
