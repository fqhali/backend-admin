<?php
require_once __DIR__ . '/../includes/config.php';    
require_once __DIR__ . '/../includes/auth.php';      
require_once __DIR__ . '/../includes/functions.php';


//---------------AKUN LOGIN--------------------
//email: admin@local
//pass:  admin123

// Jika sudah login, langsung masuk dashboard
if (is_admin_logged_in()) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // === LOGIN MENGGUNAKAN DATABASE ===
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        login_admin($admin);
        header('Location: ' . BASE_URL . 'admin/dashboard.php');
        exit;
    }

    flash('error', 'Email atau password salah.');
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — Toko Kopi Padma</title>
<link rel="stylesheet" href="<?= BASE_URL ?>style.css">
</head>
<body>

<main class="container" style="padding:60px 0;">
    <h1>Toko Kopi Padma — Admin Login</h1>

    <?php if ($msg = flash('error')): ?>
        <div style="color:#b00020;"><?php echo e($msg) ?></div>
    <?php endif; ?>

    <form method="post" style="max-width:420px; margin-top:20px;">
        <label>Email</label>
        <input type="email" name="email" required style="width:100%; padding:8px; margin:6px 0;">

        <label>Password</label>
        <input type="password" name="password" required style="width:100%; padding:8px; margin:6px 0;">

        <button class="btn" type="submit">Login</button>
    </form>
</main>

</body>
</html>
