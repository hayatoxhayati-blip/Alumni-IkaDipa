<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function is_admin() { return !empty($_SESSION['admin_id']); }
function require_admin() {
    if (!is_admin()) { header('Location: ../login.php'); exit; }
}
function flash($message, $type='success') {
    $_SESSION['flash'] = ['message'=>$message, 'type'=>$type];
}
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
    }
}
