<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/item_query.php';

$pageTitle = 'Data Barang';
$rawQuery = $_GET['q'] ?? '';
$q = is_string($rawQuery) ? trim($rawQuery) : '';
$rawCondition = $_GET['kondisi'] ?? '';
$kondisi = is_string($rawCondition) ? $rawCondition : '';
$filters = [];
$where = item_filter_clause($q, $kondisi, $filters);

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM items' . $where);
$countStmt->execute($filters);
$totalRows = (int)$countStmt->fetchColumn();
$perPage = 10;
$totalPages = max(1, (int)ceil($totalRows / $perPage));
$rawPage = $_GET['page'] ?? 1;
$requestedPage = is_scalar($rawPage) ? filter_var($rawPage, FILTER_VALIDATE_INT) : false;
$page = min($totalPages, max(1, $requestedPage === false ? 1 : (int)$requestedPage));
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    'SELECT * FROM items' . $where . ' ORDER BY updated_at DESC, id DESC LIMIT ' . $perPage . ' OFFSET ' . $offset
);
$stmt->execute($filters);
$items = $stmt->fetchAll();

$statusMessages = [
    'simpan' => 'Data barang berhasil disimpan.',
    'hapus' => 'Data barang berhasil dihapus.',
    'tidak_ditemukan' => 'Data barang sudah tidak tersedia.',
];
$rawStatus = $_GET['status'] ?? '';
$status = is_string($rawStatus) ? $rawStatus : '';
$statusMessage = $statusMessages[$status] ?? '';
$statusClass = $status === 'tidak_ditemukan' ? 'alert-warning' : 'alert-success';
$exportParams = [];
if ($q !== '') {
    $exportParams['q'] = $q;
}
if (in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat'], true)) {
    $exportParams['kondisi'] = $kondisi;
}
$exportQuery = http_build_query($exportParams);
$exportUrl = 'export.php' . ($exportQuery !== '' ? '?' . $exportQuery : '');
$pageUrl = static function (int $targetPage) use ($q, $kondisi): string {
    $query = ['page' => $targetPage];
    if ($q !== '') {
        $query['q'] = $q;
    }
    if ($kondisi !== '') {
        $query['kondisi'] = $kondisi;
    }
    return 'index.php?' . http_build_query($query);
};
$firstRow = $totalRows > 0 ? $offset + 1 : 0;
$lastRow = min($offset + count($items), $totalRows);
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading mb-4">
  <div class="page-heading-copy">
    <p class="eyebrow mb-2">REGISTER INVENTARIS</p>
    <h1 class="page-title mb-2">Data barang</h1>
    <p class="text-secondary mb-0">Cari, periksa, dan perbarui catatan aset.</p>
  </div>
  <div class="page-heading-actions list-actions">
    <a class="btn btn-outline-primary px-3 py-2" href="<?= e($exportUrl) ?>">Unduh CSV</a>
    <a href="tambah.php" class="btn btn-primary px-3 py-2"><span aria-hidden="true">+</span> Catat barang</a>
  </div>
</section>

<?php if ($statusMessage): ?><div class="alert <?= e($statusClass) ?>" role="status"><?= e($statusMessage) ?></div><?php endif; ?>

<section class="content-card inventory-card">
  <div class="inventory-toolbar">
    <form class="row g-2 align-items-center" method="get">
      <div class="col-lg-6">
        <label class="visually-hidden" for="search-items">Cari barang</label>
        <input id="search-items" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Kode, nama barang, kategori, atau lokasi" autocomplete="off">
      </div>
      <div class="col-sm-7 col-lg-3">
        <label class="visually-hidden" for="filter-condition">Pilih kondisi</label>
        <select id="filter-condition" class="form-select" name="kondisi">
          <option value="">Semua kondisi</option>
          <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $option): ?>
            <option value="<?= e($option) ?>" <?= $kondisi === $option ? 'selected' : '' ?>><?= e($option) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-5 col-lg-3 d-flex gap-2">
        <button type="submit" class="btn btn-filter flex-grow-1">Terapkan</button>
        <a class="btn btn-reset" href="index.php">Reset</a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table inventory-table align-middle mb-0">
      <thead>
        <tr><th scope="col">Kode</th><th scope="col">Nama barang</th><th scope="col">Kategori</th><th scope="col">Lokasi</th><th scope="col">Kondisi</th><th scope="col">Pengadaan</th><th scope="col">Aksi</th></tr>
      </thead>
      <tbody>
      <?php if (!$items): ?>
        <tr><td colspan="7" class="empty-state"><strong>Tidak ada catatan yang cocok.</strong><br><span>Coba kata kunci atau kondisi yang berbeda.</span></td></tr>
      <?php endif; ?>
      <?php foreach ($items as $item): ?>
        <tr>
          <td class="item-code"><?= e($item['kode_barang']) ?></td>
          <td class="fw-semibold"><?= e($item['nama']) ?></td>
          <td><?= e($item['kategori']) ?></td>
          <td><?= e($item['lokasi']) ?></td>
          <td><span class="condition-badge condition-<?= $item['kondisi'] === 'Baik' ? 'baik' : ($item['kondisi'] === 'Rusak Ringan' ? 'ringan' : 'berat') ?>"><?= e($item['kondisi']) ?></span></td>
          <td class="text-nowrap"><?= e(date('d/m/Y', strtotime($item['tanggal_pengadaan']))) ?></td>
          <td>
            <div class="d-flex gap-1">
              <a class="btn btn-sm btn-row-edit" href="edit.php?id=<?= (int)$item['id'] ?>" aria-label="Edit <?= e($item['nama']) ?>">Edit</a>
              <form method="post" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                <button type="submit" class="btn btn-sm btn-row-delete" aria-label="Hapus <?= e($item['nama']) ?>">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="inventory-footer">
    <span class="result-count">Menampilkan <strong><?= $firstRow ?>–<?= $lastRow ?></strong> dari <strong><?= $totalRows ?></strong> barang</span>
    <?php if ($totalPages > 1): ?>
      <nav aria-label="Navigasi halaman data barang">
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= $page > 1 ? e($pageUrl($page - 1)) : '#' ?>" aria-label="Halaman sebelumnya">‹</a></li>
          <?php
          $startPage = max(1, $page - 2);
          $endPage = min($totalPages, $page + 2);
          for ($pageNumber = $startPage; $pageNumber <= $endPage; $pageNumber++):
          ?>
            <li class="page-item <?= $pageNumber === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e($pageUrl($pageNumber)) ?>"<?= $pageNumber === $page ? ' aria-current="page"' : '' ?>><?= $pageNumber ?></a></li>
          <?php endfor; ?>
          <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>"><a class="page-link" href="<?= $page < $totalPages ? e($pageUrl($page + 1)) : '#' ?>" aria-label="Halaman berikutnya">›</a></li>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
