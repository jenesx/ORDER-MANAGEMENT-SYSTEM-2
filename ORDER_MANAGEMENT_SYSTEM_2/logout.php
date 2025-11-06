<?php
require_once __DIR__ . '/config.php';
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout | Nejx Dessert House</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<style>
@font-face {
  font-family: 'Kingsman Demo';
  src: url('font/KingsmanDemo.ttf') format('truetype');
}
.font-kingsman {
  font-family: 'Kingsman Demo', sans-serif;
}
</style>
</head>

<body class="bg-[#e4c6ff] min-h-screen flex flex-col items-center justify-center">
<div class="bg-[#e4c6ff] border-2 border-[#510495] rounded-3xl bg-gradient-to-r from-[#510495] via-[#e4c6ff] to-[#510495] shadow-2xl shadow-[#8707f9] p-10 text-center" data-aos="zoom-in">
  <img src="https://img.icons8.com/?size=100&id=rKu2K7cx9rG8&format=png&color=FFFFFF" alt="logo" class="mx-auto mb-6 h-20">
  <h2 class="text-4xl text-white font-kingsman mb-4">You have been logged out</h2>
  <p class="text-xl text-white font-kingsman mb-6 italic">Thank you for visiting Nejx Dessert House</p>
  <a href="login.php" class="px-6 py-3 bg-black text-white text-xl font-kingsman rounded-2xl hover:bg-[#e4c6ff]">Back to Login</a>
</div>

<script>
AOS.init();
setTimeout(() => { window.location.href = 'login.php'; }, 3000);
</script>
</body>
</html>
