<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['cashier', 'superadmin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['products']) || empty($_POST['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status, created_at) VALUES (?, 0, 'pending', NOW())");
    $stmt->execute([$user['id']]);
    $order_id = $pdo->lastInsertId();
    $total = 0;

    foreach ($_POST['products'] as $pid) {
        $qty = isset($_POST['quantity'][$pid]) ? (int) $_POST['quantity'][$pid] : 1;
        $product_stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
        $product_stmt->execute([$pid]);
        $price = $product_stmt->fetchColumn();

        if ($price !== false) {
            $subtotal = $price * $qty;
            $total += $subtotal;

            $insert_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $insert_item->execute([$order_id, $pid, $qty, $price]);
        }
    }

    $update_total = $pdo->prepare("UPDATE orders SET total = ? WHERE id = ?");
    $update_total->execute([$total, $order_id]);

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Order created successfully', 'order_id' => $order_id]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Order creation failed: ' . $e->getMessage()]);
}
?>
