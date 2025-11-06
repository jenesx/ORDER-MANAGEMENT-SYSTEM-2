<?php
require_once 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Super Admin Dashboard - Nejx Dessert House</title>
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
    <span class="text-3xl text-white font-kingsman">Nejx Dessert House - Super Admin</span>
    <div class="flex items-center space-x-4">
      <a href="manage_users.php" class="bg-[#510495] text-white px-4 py-2 rounded-2xl hover:bg-[#8707f9] font-kingsman">Manage Users</a>
      <a href="receive_orders.php" class="bg-[#510495] text-white px-4 py-2 rounded-2xl hover:bg-[#8707f9] font-kingsman">Received Orders</a>
      <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-2xl hover:bg-[#8707f9] font-kingsman">Logout</a>
    </div>
  </div>
</nav>


<section class="max-w-screen-xl mx-auto py-20 px-6">
  <h2 class="text-5xl text-center text-[#510495] font-kingsman mb-10">Dashboard Overview</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 text-center">
    <a href="products_manage.php" class="bg-[#510495] text-white py-10 rounded-3xl shadow-2xl hover:bg-[#8707f9] font-kingsman">Manage Products</a>
    <a href="reports.php" class="bg-[#510495] text-white py-10 rounded-3xl shadow-2xl hover:bg-[#8707f9] font-kingsman">View Reports</a>
    <a href="register_admin.php" class="bg-[#510495] text-white py-10 rounded-3xl shadow-2xl hover:bg-[#8707f9] font-kingsman">Add Admin/Cashier</a>
  </div>

</section>
</body>
</html>
