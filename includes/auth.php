<?php
require_once __DIR__ . '/session.php';
if (empty($_SESSION['user_id'])) {
    $loginPath = str_contains($_SERVER['SCRIPT_NAME'], '/barang/') ? '../login.php' : 'login.php';
    header('Location: ' . $loginPath);
    exit;
}
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
