<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/config.php';


// ambil orders dan items
$stmt = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC');
$orders = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>List Pembayaran — Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>style.css">
</head>
<body>
<header class="site-header">
<nav class="nav container">
<img src="<?= BASE_URL ?>assets/logo/logo-icon.png" alt="padma icon" class="icon">
<ul class="nav-links">
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="menus.php">Menu Management</a></li>
<li><a href="orders.php">List Pembayaran</a></li>
<li><a href="<?= BASE_URL ?>public/logout.php">Logout</a></li>
</ul>
</nav>
</header>


<main class="container">
<section class="section">
<h2>Daftar Pesanan (Nomor Antrean)</h2>
<?php foreach ($orders as $o): ?>
<div style="background:#fff; padding:14px; border-radius:8px; margin-bottom:12px;">
<strong>Nomor Antrean: <?= e($o['queue_no']) ?></strong>
<div>Type: <?= e($o['type']) ?> | Waktu: <?= e($o['created_at']) ?></div>


<?php
$stmt = $pdo->prepare('SELECT oi.*, m.name FROM order_items oi JOIN menus m ON oi.menu_id = m.id WHERE oi.order_id = ?');
$stmt->execute([$o['id']]);
$items = $stmt->fetchAll();
?>
<ul>
<?php foreach ($items as $it): ?>
<li><?= e($it['name']) ?> — qty: <?= e($it['quantity']) ?> — Rp<?= number_format($it['price']) ?></li>
<?php endforeach; ?>
</ul>
<div><strong>Total: Rp<?= number_format($o['total_price']) ?></strong></div>
</div>
<?php endforeach; ?>
</section>
</main>
</body>
</html>