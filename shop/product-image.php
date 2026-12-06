<?php
require_once __DIR__ . '/model/Product.php';

$id = (int)($_GET['id'] ?? 0);
$image = $id > 0 ? (new Product())->getImageData($id) : null;
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

if (!$image || $image['image_data'] === null || !in_array($image['image_mime'], $allowedTypes, true)) {
    http_response_code(404);
    exit('Không tìm thấy ảnh.');
}

header('Content-Type: ' . $image['image_mime']);
header('Content-Length: ' . strlen($image['image_data']));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache');
echo $image['image_data'];
