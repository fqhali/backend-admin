<?php
// config.php
session_start();


define('DB_HOST', 'localhost'); // XAMPP default localhost
define('DB_NAME', 'toko_kopi_padma');
define('DB_USER', 'root'); // XAMPP default user
define('DB_PASS', ''); // XAMPP default password kosong


define('BASE_URL', '/toko/'); // sesuaikan folder project Anda dalam htdocs, contoh: htdocs/toko // sesuaikan jika berada di subfolder, contoh '/toko/'
define('UPLOAD_DIR', __DIR__ . '/../uploads/menu/');
define('UPLOAD_URL', BASE_URL . 'uploads/menu/');


// PDO connection
try {
$pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
} catch (Exception $e) {
die('Database connection failed: ' . $e->getMessage());
}


// helper flash messages
if (!isset($_SESSION['flash'])) $_SESSION['flash'] = [];
function flash($key, $msg = null) {
if ($msg === null) {
if (isset($_SESSION['flash'][$key])) {
$m = $_SESSION['flash'][$key];
unset($_SESSION['flash'][$key]);
return $m;
}
return null;
}
$_SESSION['flash'][$key] = $msg;
}


?>