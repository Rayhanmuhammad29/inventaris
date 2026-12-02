<?php
$pageTitle = $pageTitle ?? 'InventarisKu';
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isItemsPage = str_contains($scriptPath, '/barang/');
$isReportPage = basename($scriptPath) === 'laporan.php';
$basePath = $isItemsPage ? '../' : '';
$assetPath = $basePath . 'assets/style.css?v=' . filemtime(__DIR__ . '/../assets/style.css');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | InventarisKu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e($assetPath) ?>" rel="stylesheet">
</head>
<body class="app-body">
<header class="app-topbar">
  <div class="topbar-inner">
    <div class="topbar-brand-group">
      <button class="sidebar-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <a class="navbar-brand" href="<?= $basePath ?>index.php">
        <img class="nav-brand-mark" src="<?= $basePath ?>assets/images/logo.png" alt="">
        <span class="brand-copy"><strong>InventarisKu</strong><small>Pengelolaan aset</small></span>
      </a>
    </div>
    <div class="topbar-user">
      <span class="user-chip">
        <span class="user-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3.5"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span>
        <span class="user-name"><?= e($_SESSION['username'] ?? 'Admin') ?></span>
      </span>
      <form method="post" action="<?= $basePath ?>logout.php" class="m-0">
        <?= csrf_field() ?>
        <button class="btn btn-logout" type="submit">Keluar</button>
      </form>
    </div>
  </div>
</header>

<div class="app-layout">
  <aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appSidebar" aria-labelledby="sidebarTitle">
    <div class="offcanvas-header sidebar-mobile-header">
      <h2 class="offcanvas-title" id="sidebarTitle">Menu navigasi</h2>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Tutup menu"></button>
    </div>
    <div class="offcanvas-body sidebar-body">
      <div class="sidebar-section-label">MENU UTAMA</div>
      <nav class="sidebar-nav" aria-label="Navigasi utama">
        <a class="sidebar-link <?= (!$isItemsPage && !$isReportPage) ? 'active' : '' ?>" href="<?= $basePath ?>index.php"<?= (!$isItemsPage && !$isReportPage) ? ' aria-current="page"' : '' ?>>
          <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="5" rx="1"/><rect x="13" y="10" width="8" height="11" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/></svg></span>
          <span class="sidebar-link-copy"><strong>Dashboard</strong><small>Ringkasan inventaris</small></span>
        </a>
        <a class="sidebar-link <?= $isItemsPage ? 'active' : '' ?>" href="<?= $basePath ?>barang/index.php"<?= $isItemsPage ? ' aria-current="page"' : '' ?>>
          <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5.5h16M4 12h16M4 18.5h16"/><circle cx="7" cy="5.5" r="1"/><circle cx="7" cy="12" r="1"/><circle cx="7" cy="18.5" r="1"/></svg></span>
          <span class="sidebar-link-copy"><strong>Data barang</strong><small>Kelola register aset</small></span>
        </a>
        <a class="sidebar-link <?= $isReportPage ? 'active' : '' ?>" href="<?= $basePath ?>laporan.php"<?= $isReportPage ? ' aria-current="page"' : '' ?>>
          <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 20V10m8 10V4m8 16v-7"/><path d="M2 20h20"/></svg></span>
          <span class="sidebar-link-copy"><strong>Laporan</strong><small>Komposisi & sebaran</small></span>
        </a>
      </nav>

      <div class="sidebar-section-label sidebar-section-spaced">AKSI CEPAT</div>
      <a class="sidebar-quick-link" href="<?= $basePath ?>barang/tambah.php">
        <span class="quick-link-plus" aria-hidden="true">+</span>
        <span>Catat barang baru</span>
      </a>

      <div class="sidebar-bottom">
        <span><strong>InventarisKu</strong><small>Panel pencatatan aset</small></span>
      </div>
    </div>
  </aside>

  <div class="app-main">
    <main class="app-shell container-fluid px-3 px-md-4 px-xxl-5 py-4 py-xl-5">
