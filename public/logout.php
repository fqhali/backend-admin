<?php
require_once __DIR__ . '/../includes/auth.php';
logout_admin();
header('Location: ' . BASE_URL . 'login.php');
exit;
?>