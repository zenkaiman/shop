<?php
session_start();
require_once __DIR__ . '/../model/config.php';
require_once __DIR__ . '/../model/Database.php';
require_once __DIR__ . '/../model/Category.php';
require_once __DIR__ . '/../model/Product.php';
require_once __DIR__ . '/../model/User.php';

// ----- Thông báo flash -----
function flash(string $type, string $msg): void { $_SESSION['flash'] = [$type, $msg]; }

function showFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        [$type, $msg] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="container mt-3"><div class="alert alert-' . htmlspecialchars($type) . ' mb-0">' . htmlspecialchars($msg) . '</div></div>';
    }
}
