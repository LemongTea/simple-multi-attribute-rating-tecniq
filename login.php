<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
if (!empty($_SESSION['user'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'username'=>$user['username'], 'role'=>$user['role']];
        redirect('dashboard.php');
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login SMART</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
  <div class="w-full max-w-md bg-white rounded-2xl shadow p-8">
    <h1 class="text-2xl font-bold text-blue-700 mb-1">Login Admin</h1>
    <p class="text-sm text-slate-500 mb-6">Sistem Rekomendasi Laptop Metode SMART</p>
    <?php if($error): ?><div class="mb-4 rounded-lg bg-red-50 text-red-700 p-3 text-sm"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="space-y-4">
      <div><label class="block text-sm mb-1">Username</label><input name="username" class="w-full border rounded-lg px-3 py-2" value="admin" required></div>
      <div><label class="block text-sm mb-1">Password</label><input type="password" name="password" class="w-full border rounded-lg px-3 py-2" value="admin123" required></div>
      <button class="w-full bg-blue-600 text-white rounded-lg py-2 font-medium hover:bg-blue-700">Masuk</button>
    </form>
    <p class="text-xs text-slate-500 mt-4">Default: admin / admin123</p>
  </div>
</body></html>
