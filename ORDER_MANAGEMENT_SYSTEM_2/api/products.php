<?php
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

$stmt = $pdo->query("SELECT id, name, price, image FROM products ORDER BY date_added DESC");
$products = $stmt->fetchAll();

echo json_encode(['success' => true, 'products' => $products]);
?>
