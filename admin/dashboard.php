
<?php


require_once __DIR__ . '/../includes/config.php';     // harus pertama
require_once __DIR__ . '/../includes/auth.php';       // kedua
require_once __DIR__ . '/../includes/functions.php';  // ketiga

require_admin(); // baru dipanggil di sini

// quick stats
$menuCount = $pdo->query('SELECT COUNT(*) FROM menus')->fetchColumn();
$orderCount = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard — Toko Kopi Padma</title>
<link rel="stylesheet" href="<?= BASE_URL ?>style.css"> 
</head>
<body>

<header class="site-header">
<nav class="nav container">
    <img src="../assets/logo/logo-icon.png" alt="padma icon" class="icon">
    <ul class="nav-links">
        <li><a href="<?= BASE_URL ?>">Lihat Website</a></li>
        <li><a href="menus.php">Menu Management</a></li>
        <li><a href="orders.php">List Pembayaran</a></li>
        <li><a href="<?= BASE_URL ?>public/logout.php">Logout</a></li>
    </ul>
</nav>
</header>

<main class="container">
<section style="padding:40px 0;">
<h2>Halo, <?php echo e($_SESSION['admin_name']) ?></h2>
<p>Ringkasan singkat:</p>

<div style="display:flex; gap:20px; margin-top:16px;">
    <div style="background:#fff; padding:18px; border-radius:8px;">
        Menus: <strong><?php echo $menuCount ?></strong>
    </div>
    <div style="background:#fff; padding:18px; border-radius:8px;">
        Orders: <strong><?php echo $orderCount ?></strong>
    </div>
</div>

</section>
</main>

</body>
</html>
