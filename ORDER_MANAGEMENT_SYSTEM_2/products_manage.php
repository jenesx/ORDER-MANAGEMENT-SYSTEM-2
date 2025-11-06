<?php
require_once __DIR__ . '/functions.php';
require_login();

$user = current_user();
if (!in_array($user['role'], ['cashier', 'superadmin'])) {
    header('Location: pos.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $image = null;

    if ($name && $price > 0) {
        if (!empty($_FILES['image']['name'])) {
            $targetDir = __DIR__ . '/uploads/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $filename = sanitize_filename(basename($_FILES['image']['name']));
            $targetFile = $targetDir . $filename;
            $dbPath = 'uploads/' . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $image = $dbPath;
            }
        }

        $stmt = $pdo->prepare('INSERT INTO products (name, price, image, added_by, date_added) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$name, $price, $image, $user['id']]);
        header('Location: products_manage.php');
        exit;
    } else {
        $error = 'Please provide a valid name and price.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: products_manage.php');
    exit;
}

$products = $pdo->query("
    SELECT p.*, u.username AS added_by_user
    FROM products p
    LEFT JOIN users u ON p.added_by = u.id
    ORDER BY p.date_added DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products | Nejx Dessert House</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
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
    <div class="flex items-center space-x-4">
      <img src="https://img.icons8.com/?size=100&id=rKu2K7cx9rG8&format=png&color=FFFFFF" class="h-10 w-10">
      <span class="text-2xl text-white font-kingsman">Nejx Dessert House</span>
    </div>
    <div class="text-white font-kingsman space-x-4">
      <a href="pos.php" class="hover:text-yellow-400">POS</a>
      <a href="logout.php" class="bg-black px-4 py-2 rounded-2xl hover:bg-[#8707f9]">Logout</a>
    </div>
  </div>
</nav>

<section class="flex-grow py-10 px-4 max-w-screen-xl mx-auto" data-aos="zoom-in">
  <div class="bg-[#e4c6ff] border-2 border-[#510495] rounded-3xl bg-gradient-to-r from-[#510495] via-[#e4c6ff] to-[#510495] shadow-2xl shadow-[#8707f9] p-8 text-center">
    <h2 class="text-5xl text-white font-kingsman mb-6">Manage Products</h2>

<?php if (!empty($error)): ?>
  <p class="text-red-600 font-semibold mb-4"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="space-y-4 max-w-md mx-auto">
  <input type="hidden" name="action" value="add">
  <input name="name" placeholder="Product Name" required class="w-full px-4 py-2 text-xl font-kingsman border border-white rounded-2xl focus:ring-2 focus:ring-[#510495]">
  <input name="price" type="number" step="0.01" placeholder="Price" required class="w-full px-4 py-2 text-xl font-kingsman border border-white rounded-2xl focus:ring-2 focus:ring-[#510495]">
  <input name="image" type="file" accept="image/*" class="w-full text-sm font-kingsman text-white">
  <button type="submit" class="mt-4 px-4 py-2 bg-black text-white text-xl font-kingsman rounded-2xl hover:bg-[#e4c6ff] w-full">Add Product</button>
</form>

<table class="mt-10 w-full border-collapse border border-[#510495] text-white font-kingsman">
  <thead class="bg-[#510495]">
    <tr>
      <th class="p-3 border border-[#e4c6ff]">Name</th>
      <th class="p-3 border border-[#e4c6ff]">Price</th>
      <th class="p-3 border border-[#e4c6ff]">Image</th>
      <th class="p-3 border border-[#e4c6ff]">Added By</th>
      <th class="p-3 border border-[#e4c6ff]">Action</th>
    </tr>
  </thead>
  <tbody class="bg-[#7c42b0]">
    <?php foreach ($products as $p): ?>
    <tr>
      <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($p['name']); ?></td>
      <td class="p-3 border border-[#e4c6ff]">₱<?php echo number_format($p['price'], 2); ?></td>
      <td class="p-3 border border-[#e4c6ff]">
        <?php if ($p['image']): ?>
          <img src="<?php echo htmlspecialchars($p['image']); ?>" class="h-12 mx-auto">
        <?php endif; ?>
      </td>
      <td class="p-3 border border-[#e4c6ff]"><?php echo htmlspecialchars($p['added_by_user']); ?></td>
      <td class="p-3 border border-[#e4c6ff]">
        <form method="post" onsubmit="return confirm('Are you sure you want to delete this product?');">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
          <button type="submit" class="text-yellow-300 hover:text-red-400">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

  </div>
</section>
<script>AOS.init();</script>
</body>
</html>
