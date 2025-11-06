<?php
require_once 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->rowCount() > 0) {
        $message = "Username already exists.";
    } else {
        $insert = $pdo->prepare("INSERT INTO users (username, firstname, lastname, password, role) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$username, $firstname, $lastname, $password, $role]);
        $message = "User successfully registered as $role.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Admin - Nejx Dessert House</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@font-face {
  font-family: 'Kingsman Demo';
  src: url('font/KingsmanDemo.ttf') format('truetype');
}
.font-kingsman { font-family: 'Kingsman Demo', sans-serif; }
</style>
</head>
<body class="bg-[#e4c6ff] min-h-screen flex flex-col items-center justify-center">

<nav class="bg-[#510495] py-5 shadow-md w-full fixed top-0 z-10">
  <div class="max-w-screen-xl mx-auto flex justify-between items-center px-6">
    <span class="text-3xl text-white font-kingsman">Nejx Dessert House - Super Admin</span>
    <a href="superadmin_home.php" class="text-white bg-black px-4 py-2 rounded-2xl hover:bg-[#8707f9]">Back</a>
  </div>
</nav>

<section class="bg-[#510495] text-white p-10 rounded-3xl shadow-2xl mt-28 w-96 text-center">
  <h2 class="text-4xl font-kingsman mb-6">Register User</h2>

  <?php if ($message): ?>
    <div class="mb-4 bg-[#e4c6ff] text-black p-3 rounded-xl font-kingsman"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <input type="text" name="username" placeholder="Username" required class="w-full px-4 py-2 rounded-2xl text-black font-kingsman">
    <input type="text" name="firstname" placeholder="First Name" required class="w-full px-4 py-2 rounded-2xl text-black font-kingsman">
    <input type="text" name="lastname" placeholder="Last Name" required class="w-full px-4 py-2 rounded-2xl text-black font-kingsman">
    <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-2 rounded-2xl text-black font-kingsman">

    <select name="role" required class="w-full px-4 py-2 rounded-2xl text-black font-kingsman">
      <option value="admin">Admin / Cashier</option>
      <option value="superadmin">Super Admin</option>
    </select>

    <button type="submit" class="bg-black text-white font-kingsman px-6 py-2 rounded-2xl hover:bg-[#8707f9] w-full">Register</button>
  </form>
</section>

</body>
</html>
