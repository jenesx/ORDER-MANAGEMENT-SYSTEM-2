<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $u = $stmt->fetch();

    if ($u && $u['is_active'] && password_verify($password, $u['password'])) {
        $_SESSION['user'] = $u;
        if ($u['role'] === 'superadmin') {
            header("Location: superadmin_home.php");
            exit;
        } elseif ($u['role'] === 'cashier') {
            header("Location: admin_home.php");
            exit;
        } else {
            $error = "Invalid role.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nejx Dessert House | Login</title>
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
  <div class="flex items-center justify-center">
    <a href="#" class="flex items-center space-x-4">
      <img src="https://img.icons8.com/?size=100&id=rKu2K7cx9rG8&format=png&color=FFFFFF" class="h-10 w-10">
      <span class="text-2xl text-white font-kingsman">Nejx Dessert House</span>
    </a>
  </div>
</nav>
<section class="flex-grow flex items-center justify-center" data-aos="zoom-in">
  <div class="bg-[#e4c6ff] border-2 border-[#510495] rounded-3xl bg-gradient-to-r from-[#510495] via-[#e4c6ff] to-[#510495] shadow-2xl shadow-[#8707f9] p-8 w-full max-w-md text-center">
    <h2 class="text-4xl text-white font-kingsman mb-6">Login</h2>
    <?php if(!empty($error)): ?>
      <div class="text-red-600 font-kingsman mb-4"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" class="space-y-4">
      <input name="username" placeholder="Username" required class="w-full px-4 py-2 text-xl font-kingsman border border-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#510495]">
      <input name="password" type="password" placeholder="Password" required class="w-full px-4 py-2 text-xl font-kingsman border border-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#510495]">
      <button type="submit" class="mt-4 px-4 py-2 bg-black text-white text-xl font-kingsman rounded-2xl hover:bg-[#e4c6ff] w-full">Login</button>
    </form>
  </div>
</section>
<script>AOS.init();</script>
</body>
</html>
