<?php
session_start();

require __DIR__ . '/../core/Database.php';
require __DIR__ . '/../core/Controller.php';
require __DIR__ . '/../models/Product.php';
require __DIR__ . '/../models/Order.php';

$c = strtolower($_GET['c'] ?? 'product');
$a = $_GET['a'] ?? 'index';

$allowed = ['product' => 'ProductController', 'cart' => 'CartController'];
if (!isset($allowed[$c])) {
    http_response_code(404);
    exit('404 - Không tìm thấy trang');
}

require __DIR__ . "/../controllers/{$allowed[$c]}.php";
$controller = new $allowed[$c]();

if (!method_exists($controller, $a) || str_starts_with($a, '_')) {
    http_response_code(404);
    exit('404 - Không tìm thấy hành động');
}

try {
    $controller->$a();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Lỗi cơ sở dữ liệu: ' . htmlspecialchars($e->getMessage()));
}
