<?php
require_once __DIR__ . '/includes/config.php';

$pw = password_hash('admin123', PASSWORD_DEFAULT);

$pdo->prepare("
    INSERT INTO admins (name, email, password)
    VALUES (?, ?, ?)
")->execute([
    'Administrator',
    'admin@local',
    $pw
]);

echo "Admin berhasil dibuat.<br>";
echo "Email: admin@local<br>";
echo "Password: admin123<br>";
