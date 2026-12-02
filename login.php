<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/database.php';
$styleVersion = filemtime(__DIR__ . '/assets/style.css');
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: index.php'); exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | InventarisKu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css?v=<?= $styleVersion ?>" rel="stylesheet">
</head>
<body class="login-page">
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
  <div class="card login-card border-0 shadow-lg">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <img class="brand-mark mx-auto mb-3" src="assets/images/logo.png" alt="">
        <h1 class="h3 fw-bold">InventarisKu</h1>
        <p class="text-secondary mb-0">Masuk untuk melihat ringkasan dan mengelola catatan aset.</p>
      </div>
      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="username">Username</label><input id="username" class="form-control form-control-lg" name="username" maxlength="50" autocomplete="username" required autofocus></div>
        <div class="mb-4"><label class="form-label" for="password">Password</label><input id="password" type="password" class="form-control form-control-lg" name="password" autocomplete="current-password" required></div>
        <button class="btn btn-primary btn-lg w-100">Masuk</button>
      </form>
      <p class="text-secondary small text-center mt-4 mb-0">Gunakan akun administrator yang dibuat saat instalasi.</p>
    </div>
  </div>
</div>
</body></html>
