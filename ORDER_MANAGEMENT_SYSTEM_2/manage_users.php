<?php
require_once 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header('Location: login.php');
    exit;
}

if (isset($_GET['toggle'])) {
    $user_id = intval($_GET['toggle']);
    $stmt = $pdo->prepare("UPDATE users SET is_active = 1 - is_active WHERE id = ?");
    $stmt->execute([$user_id]);
    header('Location: manage_users.php');
    exit;
}

$users = $pdo->query("SELECT id, username, firstname, lastname, role, is_active, created_at FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - Nejx Dessert House</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@font-face {
  font-family: 'Kingsman Demo';
  src: url('font/KingsmanDemo.ttf') format('truetype');
}
.font-kingsman { font-family: 'Kingsman Demo', sans-serif; }
</style>
</head>

<body class="bg-[#e4c6ff] min-h-screen flex flex-col">
<nav class="bg-[#510495] py-5 shadow-md">
  <div class="mx-auto flex max-w-screen-xl items-center justify-between px-4">
    <span class="text-2xl text-white font-kingsman">Nejx Dessert House - Manage Users</span>
    <div class="text-white font-kingsman">
      <a href="superadmin_home.php" class="ml-4 hover:text-yellow-400">Dashboard</a>
      <a href="logout.php" class="ml-4 hover:text-yellow-400">Logout</a>
    </div>
  </div>
</nav>

<section class="px-6 py-10 mx-auto max-w-screen-xl">
  <h2 class="text-5xl text-center text-[#510495] font-kingsman mb-10">User Accounts</h2>

  <table class="min-w-full border border-[#510495] bg-white rounded-2xl overflow-hidden">
    <thead class="bg-[#510495] text-white font-kingsman">
      <tr>
        <th class="py-3 px-4">Username</th>
        <th class="py-3 px-4">Name</th>
        <th class="py-3 px-4">Role</th>
        <th class="py-3 px-4">Status</th>
        <th class="py-3 px-4">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr class="text-center border-b border-[#510495]">
          <td class="py-3 px-4 font-kingsman"><?php echo htmlspecialchars($u['username']); ?></td>
          <td class="py-3 px-4 font-kingsman"><?php echo htmlspecialchars($u['firstname'].' '.$u['lastname']); ?></td>
          <td class="py-3 px-4 font-kingsman"><?php echo htmlspecialchars(ucfirst($u['role'])); ?></td>
          <td class="py-3 px-4 font-kingsman">
            <?php if ($u['is_active']): ?>
              <span class="text-green-600">Active</span>
            <?php else: ?>
              <span class="text-red-600">Suspended</span>
            <?php endif; ?>
          </td>
          <td class="py-3 px-4">
            <a href="?toggle=<?php echo $u['id']; ?>" class="bg-black text-white px-4 py-2 rounded-2xl font-kingsman hover:bg-[#8707f9]">
              <?php echo $u['is_active'] ? 'Suspend' : 'Activate'; ?>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
</body>
</html>
