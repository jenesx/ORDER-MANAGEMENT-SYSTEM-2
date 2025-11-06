<?php
require_once __DIR__ . '/functions.php';
require_login();
$date_start = $_GET['date_start'] ?? null;
$date_end = $_GET['date_end'] ?? null;
$params = [];
$sql = "SELECT o.*, u.username, COALESCE(SUM(oi.price * oi.quantity),0) AS order_sum 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        LEFT JOIN order_items oi ON oi.order_id = o.id";
$where = "";
if ($date_start) {
    $where .= ($where ? " AND " : " WHERE ") . "o.created_at >= ?";
    $params[] = $date_start . " 00:00:00";
}
if ($date_end) {
    $where .= ($where ? " AND " : " WHERE ") . "o.created_at <= ?";
    $params[] = $date_end . " 23:59:59";
}
$group = " GROUP BY o.id ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql . $where . $group);
$stmt->execute($params);
$orders = $stmt->fetchAll();
$totalSum = 0;
foreach ($orders as $o) $totalSum += $o['order_sum'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports | Nejx Dessert House</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<style>
@font-face {
  font-family: 'Kingsman Demo';
  src: url('font/KingsmanDemo.ttf') format('truetype');
}
.font-kingsman { font-family: 'Kingsman Demo', sans-serif; }
</style>
</head>

<body class="bg-[#e4c6ff] min-h-screen flex flex-col">
<nav class="bg-[#510495] py-5 shadow-md" data-aos="fade-down">
  <div class="mx-auto flex max-w-screen-xl items-center justify-between px-4">
    <a href="pos.php" class="flex items-center space-x-4">
      <img src="https://img.icons8.com/?size=100&id=rKu2K7cx9rG8&format=png&color=FFFFFF" class="h-10 w-10">
      <span class="text-2xl text-white font-kingsman">Nejx Dessert House</span>
    </a>
  </div>
</nav>

<section class="flex-grow py-10 px-4 max-w-screen-xl mx-auto" data-aos="zoom-in">
  <div class="bg-[#e4c6ff] border-2 border-[#510495] rounded-3xl bg-gradient-to-r from-[#510495] via-[#e4c6ff] to-[#510495] shadow-2xl shadow-[#8707f9] p-8 text-center">
    <h2 class="text-5xl text-white font-kingsman mb-6">Transaction Reports</h2>

    <form method="get" class="flex flex-col md:flex-row justify-center gap-4 mb-6 font-kingsman">
      <input type="date" name="date_start" value="<?php echo htmlspecialchars($date_start); ?>" class="px-3 py-2 border border-white rounded-2xl text-xl text-center focus:ring-2 focus:ring-[#510495]">
      <input type="date" name="date_end" value="<?php echo htmlspecialchars($date_end); ?>" class="px-3 py-2 border border-white rounded-2xl text-xl text-center focus:ring-2 focus:ring-[#510495]">
      <button class="bg-black text-white px-6 py-2 rounded-2xl hover:bg-[#e4c6ff]">Filter</button>
      <a href="generate_pdf.php?<?php echo http_build_query(['date_start'=>$date_start,'date_end'=>$date_end]); ?>" target="_blank" class="bg-[#510495] text-white px-6 py-2 rounded-2xl hover:bg-[#8707f9]">Print PDF</a>
    </form>

    <table class="w-full border-collapse border border-[#510495] text-white font-kingsman">
      <thead class="bg-[#510495]">
        <tr>
          <th class="p-3 border border-[#e4c6ff]">ID</th>
          <th class="p-3 border border-[#e4c6ff]">Cashier</th>
          <th class="p-3 border border-[#e4c6ff]">Total (₱)</th>
          <th class="p-3 border border-[#e4c6ff]">Date</th>
        </tr>
      </thead>
      <tbody class="bg-[#7c42b0]">
        <?php foreach($orders as $o): ?>
        <tr>
          <td class="p-3 border border-[#e4c6ff]"><?php echo $o['id']; ?></td>
          <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($o['username']); ?></td>
          <td class="p-3 border border-[#e4c6ff]">₱<?php echo number_format($o['order_sum'], 2); ?></td>
          <td class="p-3 border border-[#e4c6ff]"><?php echo $o['created_at']; ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="bg-[#510495] font-bold text-yellow-300">
          <td colspan="2" class="p-3 text-right border border-[#e4c6ff]">Total</td>
          <td colspan="2" class="p-3 border border-[#e4c6ff]">₱<?php echo number_format($totalSum, 2); ?></td>
        </tr>
      </tbody>
    </table>
  </div>
</section>
<script>AOS.init();</script>
</body>
</html>
