<?php
require_once __DIR__ . '/functions.php';
require_login();

$user = current_user();
if (!in_array($user['role'], ['cashier', 'superadmin'])) {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($order_id <= 0) {
    header('Location: receive_orders.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT o.*, u.username 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: receive_orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status = $_POST['status'];
    $update = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update->execute([$status, $order_id]);
    header("Location: view_order.php?id=" . urlencode($order_id));
    exit;
}

$item_stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.price
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$item_stmt->execute([$order_id]);
$items = $item_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order #<?php echo htmlspecialchars($order['id']); ?> | Nejx Dessert House</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@font-face {
  font-family: 'Kingsman Demo';
  src: url('font/KingsmanDemo.ttf') format('truetype');
}
.font-kingsman { font-family: 'Kingsman Demo', sans-serif; }
</style>
</head>
<body class="bg-[#e4c6ff] min-h-screen">
<nav class="bg-[#510495] py-5 shadow-md">
  <div class="max-w-screen-xl mx-auto flex justify-between items-center px-6">
    <span class="text-3xl text-white font-kingsman">Order Details</span>
    <div class="flex space-x-4 items-center">
      <a href="receive_orders.php" class="bg-black text-white px-4 py-2 rounded-2xl hover:bg-[#8707f9] font-kingsman">Back to Orders</a>
      <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-2xl hover:bg-[#8707f9] font-kingsman">Logout</a>
    </div>
  </div>
</nav>

<section class="max-w-screen-md mx-auto py-10 px-6">
  <div class="bg-[#7c42b0] text-white rounded-3xl shadow-2xl p-8 font-kingsman">
    <h2 class="text-4xl mb-6 text-center">Order #<?php echo htmlspecialchars($order['id']); ?></h2>
    <p class="mb-2 text-lg"><strong>Customer:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
    <p class="mb-2 text-lg"><strong>Total:</strong> ₱<?php echo number_format($order['total'], 2); ?></p>
    <p class="mb-2 text-lg"><strong>Status:</strong> <?php echo ucfirst(htmlspecialchars($order['status'] ?? 'pending')); ?></p>
    <p class="mb-6 text-lg"><strong>Created At:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>

    <form method="post" class="mb-6 text-center">
      <label for="status" class="block text-xl mb-2">Update Status</label>
      <select name="status" id="status" class="px-4 py-2 text-black rounded-2xl">
        <option value="pending" <?php echo ($order['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
        <option value="preparing" <?php echo ($order['status'] === 'preparing') ? 'selected' : ''; ?>>Preparing</option>
        <option value="completed" <?php echo ($order['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
        <option value="cancelled" <?php echo ($order['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
      </select>
      <button type="submit" class="ml-4 bg-black px-4 py-2 rounded-2xl hover:bg-[#e4c6ff] text-white">Update</button>
    </form>

    <h3 class="text-2xl mb-3 text-center">Items Ordered</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse border border-[#e4c6ff] text-center">
        <thead class="bg-[#510495]">
          <tr>
            <th class="p-3 border border-[#e4c6ff]">Product</th>
            <th class="p-3 border border-[#e4c6ff]">Price</th>
            <th class="p-3 border border-[#e4c6ff]">Quantity</th>
            <th class="p-3 border border-[#e4c6ff]">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
          <tr>
            <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($item['name']); ?></td>
            <td class="p-3 border border-[#e4c6ff]">₱<?php echo number_format($item['price'], 2); ?></td>
            <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($item['quantity']); ?></td>
            <td class="p-3 border border-[#e4c6ff]">₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
</body>
</html>
