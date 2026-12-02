<?php
// Jalankan sekali setelah database.sql diimpor, lalu hapus file ini.
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/database.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$message = '';
$created = false;
if ($count > 0) {
    $message = 'Akun pengguna sudah tersedia. Demi keamanan, hapus file buat_admin.php dari folder aplikasi.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) $message = 'Username 3-50 karakter: huruf, angka, titik, garis bawah, atau strip.';
    elseif (strlen($password) < 8) $message = 'Password minimal 8 karakter.';
    else {
        $stmt = $pdo->prepare('INSERT INTO users (username,password) VALUES (?,?)');
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Admin berhasil dibuat. Sekarang hapus file buat_admin.php, lalu login.';
        $created = true;
    }
}
$messageClass = $created ? 'alert-success' : ($count > 0 ? 'alert-info' : 'alert-danger');
$styleVersion = filemtime(__DIR__ . '/assets/style.css');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buat Admin | InventarisKu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css?v=<?= $styleVersion ?>" rel="stylesheet">
</head>
<body class="login-page">
<main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
  <section class="card login-card">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <img class="brand-mark mx-auto mb-3" src="assets/images/logo.png" alt="">
        <h1 class="h4 fw-bold mb-1">Siapkan akses administrator</h1>
        <p class="text-secondary mb-0">Buat akun untuk mengelola inventaris ini.</p>
      </div>
      <?php if ($message): ?><div class="alert <?= htmlspecialchars($messageClass, ENT_QUOTES, 'UTF-8') ?>" role="<?= $created || $count > 0 ? 'status' : 'alert' ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
      <?php if ($count === 0 && !$created): ?>
        <form method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input id="username" class="form-control" name="username" minlength="3" maxlength="50" pattern="[a-zA-Z0-9_.-]+" autocomplete="username" required>
            <div class="form-text">3–50 karakter: huruf, angka, titik, garis bawah, atau strip.</div>
          </div>
          <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" class="form-control" name="password" minlength="8" autocomplete="new-password" required>
            <div class="form-text">Gunakan minimal 8 karakter.</div>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2">Buat akun</button>
        </form>
      <?php endif; ?>
      <?php if ($created || $count > 0): ?><a href="login.php" class="btn btn-outline-primary w-100 mt-3">Ke halaman masuk</a><?php endif; ?>
    </div>
  </section>
</main>
</body>
</html>
