<?php
require_once __DIR__ . '/config.php';


function upload_image($file) {
if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;


$allowed = ['image/jpeg','image/png','image/webp'];
if (!in_array($file['type'], $allowed)) return null;


if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);


$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$name = uniqid('menu_') . '.' . $ext;
$target = UPLOAD_DIR . $name;


if (move_uploaded_file($file['tmp_name'], $target)) {
return $name;
}
return null;
}


function delete_image_file($filename) {
$path = UPLOAD_DIR . $filename;
if ($filename && file_exists($path)) unlink($path);
}


function e($str) {
return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
?>