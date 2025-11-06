<?php
require_once __DIR__ . '/functions.php';
require_login();

$user = current_user();
if (!in_array($user['role'], ['cashier', 'superadmin'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("
    SELECT o.*, u.username
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Received Orders | Nejx Dessert House</title>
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
    <span class="text-3xl text-white font-kingsman">Nejx Dessert House - Orders</span>
    <div class="flex space-x-4 items-center">
      <?php if ($user['role'] === 'superadmin'): ?>
      <a href="products_manage.php" class="bg-black text-white px-4 py-2 rounded-2xl hover:bg-[#8707f9] font-kingsman">Manage Products</a>
      <?php endif; ?>
      <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-2xl hover:bg-[#8707f9] font-kingsman">Logout</a>
    </div>
  </div>
</nav>

<section class="max-w-screen-xl mx-auto py-10 px-6">
  <h2 class="text-4xl text-[#510495] font-kingsman mb-6 text-center">Received Orders</h2>

  <div class="overflow-x-auto rounded-2xl border border-[#510495] shadow-lg">
    <table class="min-w-full border-collapse text-white font-kingsman">
      <thead class="bg-[#510495]">
        <tr>
          <th class="p-3 border border-[#e4c6ff]">Order ID</th>
          <th class="p-3 border border-[#e4c6ff]">Customer</th>
          <th class="p-3 border border-[#e4c6ff]">Total</th>
          <th class="p-3 border border-[#e4c6ff]">Status</th>
          <th class="p-3 border border-[#e4c6ff]">Created At</th>
          <th class="p-3 border border-[#e4c6ff]">Action</th>
        </tr>
      </thead>
      <tbody class="bg-[#7c42b0]">
        <?php if (count($orders) > 0): ?>
          <?php foreach ($orders as $o): ?>
          <tr class="hover:bg-[#a96cf1] transition-colors">
            <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($o['id']); ?></td>
            <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($o['username']); ?></td>
            <td class="p-3 border border-[#e4c6ff]">₱<?php echo number_format($o['total'], 2); ?></td>
            <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars(ucfirst($o['status'] ?? 'pending')); ?></td>
            <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($o['created_at']); ?></td>
            <td class="p-3 border border-[#e4c6ff] text-center">
              <a href="view_order.php?id=<?php echo urlencode($o['id']); ?>" class="text-yellow-300 hover:text-green-400">View</a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center p-4 text-[#510495] bg-[#f8e8ff] font-semibold">No orders received yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
</body>
</html>
