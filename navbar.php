<?php
$role = $_SESSION['role'] ?? '';
$dashboardLink = ($role === 'admin') ? 'admin/index.php' : 'dashboard.php';
?>

<style>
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
</style>


<div class="navbar">
    <div class="logo">KAI Ticketing</div>
    <div>
        <a href="index.php">Beranda</a>
        <a href="info.php">Info</a>
       
        <a href="users/pemesanan.php">Tiket</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?php echo $dashboardLink ?>">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

