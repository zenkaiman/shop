<?php
require_once __DIR__ . '/includes/init.php';
$_SESSION = [];
session_destroy();
session_start();
flash('success', 'Bạn đã đăng xuất.');
header('Location: index.php'); exit;
