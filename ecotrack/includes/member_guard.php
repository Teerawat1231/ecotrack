<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/db.php';

if (empty($_SESSION['auth_user'])) {
    header('Location: login.php');
    exit;
}
$current_user = auth_current_user();

// พื้นที่สมาชิกนี้สำหรับ role "user" เท่านั้น — Admin ใช้ dashboard.php แยกต่างหาก
if ($current_user['role'] !== 'user') {
    header('Location: dashboard.php');
    exit;
}

$flash = "";
