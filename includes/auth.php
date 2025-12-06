<?php
require_once __DIR__ . '/config.php';

function is_admin_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function require_admin() {
    if (!is_admin_logged_in()) {
        header('Location: ' . BASE_URL . 'public/login.php'); 
        exit;
    }
}

function login_admin($admin) {
    $_SESSION['admin_id']    = $admin['id'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_name']  = $admin['name'];
}

function logout_admin() {
    unset($_SESSION['admin_id'], $_SESSION['admin_email'], $_SESSION['admin_name']);
}
?>
