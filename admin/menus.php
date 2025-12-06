<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

// Ambil semua menu dari database
$stmt = $pdo->query("SELECT * FROM menus ORDER BY id DESC");
$menus = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Menu Management — Admin</title>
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
<h2>Menu Management</h2>
<?php if ($m = flash('success')): ?><div style="color:green"><?php echo e($m) ?></div><?php endif; ?>
<a class="btn" href="menu-form.php">Tambah Menu</a>


<div class="menu-grid" style="margin-top:20px;">
<?php foreach ($menus as $menu): ?>
<article class="menu-item">
<?php if ($menu['image']): ?>
<img src="<?= UPLOAD_URL . e($menu['image']) ?>" style="width:100%; height:140px; object-fit:cover; border-radius:6px;">
<?php endif; ?>
<h3><?php echo e($menu['name']) ?></h3>
<p class="price">Rp<?php echo number_format($menu['price']) ?></p>
<p class="desc"><?php echo e($menu['description']) ?></p>
<p>
<a href="menu-form.php?id=<?php echo $menu['id'] ?>">Edit</a> |
<a href="menus.php?delete=<?php echo $menu['id'] ?>" onclick="return confirm('Hapus menu ini?')">Hapus</a>
</p>
</article>
<?php endforeach; ?>
</div>
</section>
</main>
</body>
</html>