<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Ringkasan';

$summary = $pdo->query(
    "SELECT COUNT(*) AS total,
        COALESCE(SUM(CASE WHEN kondisi = 'Baik' THEN 1 ELSE 0 END), 0) AS baik,
        COALESCE(SUM(CASE WHEN kondisi = 'Rusak Ringan' THEN 1 ELSE 0 END), 0) AS rusak_ringan,
        COALESCE(SUM(CASE WHEN kondisi = 'Rusak Berat' THEN 1 ELSE 0 END), 0) AS rusak_berat
     FROM items"
)->fetch();
$total = (int)$summary['total'];
$baik = (int)$summary['baik'];
$rusakRingan = (int)$summary['rusak_ringan'];
$rusakBerat = (int)$summary['rusak_berat'];
$perluPerhatian = $rusakRingan + $rusakBerat;
$terbaru = $pdo->query('SELECT * FROM items ORDER BY updated_at DESC, id DESC LIMIT 5')->fetchAll();
$kategoriTeratas = $pdo->query(
    'SELECT kategori, COUNT(*) AS jumlah FROM items GROUP BY kategori ORDER BY jumlah DESC, kategori ASC LIMIT 4'
)->fetchAll();
$maxKategori = $kategoriTeratas ? max(array_map('intval', array_column($kategoriTeratas, 'jumlah'))) : 1;
$tanggalHariIni = (new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta')))->format('d/m/Y');
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading mb-4">
  <div class="page-heading-copy">
    <p class="eyebrow mb-2">PANEL PENGELOLAAN ASET</p>
    <h1 class="page-title mb-2">Inventaris dalam satu pandangan.</h1>
    <p class="text-secondary mb-0">Ringkasan kondisi barang dan pembaruan data terbaru.</p>
  </div>
  <div class="page-heading-actions intro-actions">
    <span class="date-stamp"><span class="date-label">TANGGAL</span><strong><?= e($tanggalHariIni) ?></strong></span>
    <a href="barang/tambah.php" class="btn btn-primary px-3 py-2"><span aria-hidden="true">+</span> Catat barang</a>
  </div>
</section>

<section aria-label="Angka ringkasan inventaris">
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <article class="stat-card stat-card-blue">
        <div><div class="stat-label">Total barang</div><div class="stat-number"><?= $total ?></div><div class="stat-caption">Seluruh item yang tercatat</div></div>
      </article>
    </div>
    <div class="col-md-4">
      <article class="stat-card stat-card-green">
        <div><div class="stat-label">Siap digunakan</div><div class="stat-number"><?= $baik ?></div><div class="stat-caption"><?= $total > 0 ? (int)round($baik / $total * 100) : 0 ?>% dari seluruh barang</div></div>
      </article>
    </div>
    <div class="col-md-4">
      <article class="stat-card stat-card-amber">
        <div><div class="stat-label">Perlu ditindaklanjuti</div><div class="stat-number"><?= $perluPerhatian ?></div><div class="stat-caption"><?= $rusakRingan ?> ringan · <?= $rusakBerat ?> berat</div></div>
      </article>
    </div>
  </div>
</section>

<?php if ($total === 0): ?>
  <section class="inventory-insight insight-empty mb-4" role="status">
    <div><strong>Belum ada catatan inventaris.</strong><span> Tambahkan aset pertama untuk mulai membangun register yang rapi.</span></div>
    <a href="barang/tambah.php" class="insight-link">Catat aset <span aria-hidden="true">→</span></a>
  </section>
<?php elseif ($perluPerhatian > 0): ?>
  <section class="inventory-insight insight-attention mb-4" role="status">
    <div><strong><?= $perluPerhatian ?> barang perlu ditinjau.</strong><span> Periksa kondisi rusak ringan dan rusak berat pada daftar aset.</span></div>
    <a href="barang/index.php" class="insight-link">Tinjau daftar <span aria-hidden="true">→</span></a>
  </section>
<?php else: ?>
  <section class="inventory-insight insight-good mb-4" role="status">
    <div><strong>Semua barang tercatat dalam kondisi baik.</strong><span> Perbarui data jika ada perubahan kondisi atau lokasi.</span></div>
    <a href="barang/index.php" class="insight-link">Kelola data <span aria-hidden="true">→</span></a>
  </section>
<?php endif; ?>

<div class="row g-4 align-items-start">
  <section class="col-lg-8" aria-labelledby="latest-heading">
    <div class="panel-card h-100">
      <div class="panel-heading">
        <div><p class="panel-kicker mb-1">PEMUTAKHIRAN</p><h2 id="latest-heading" class="h5 mb-0">Terakhir diperbarui</h2></div>
        <a href="barang/index.php" class="subtle-link">Buka daftar <span aria-hidden="true">→</span></a>
      </div>
      <div class="table-responsive">
        <table class="table dashboard-table align-middle mb-0">
          <thead><tr><th scope="col">Barang</th><th scope="col">Kategori</th><th scope="col">Lokasi</th><th scope="col">Kondisi</th></tr></thead>
          <tbody>
          <?php if (!$terbaru): ?>
            <tr><td colspan="4" class="empty-state"><strong>Belum ada barang tercatat.</strong><br><span>Mulai dengan menambahkan item inventaris pertama.</span><br><a href="barang/tambah.php" class="btn btn-sm btn-primary mt-3">Tambah barang</a></td></tr>
          <?php endif; ?>
          <?php foreach ($terbaru as $item): ?>
            <tr>
              <td><span class="item-code"><?= e($item['kode_barang']) ?></span><span class="item-name"><?= e($item['nama']) ?></span></td>
              <td><?= e($item['kategori']) ?></td>
              <td><?= e($item['lokasi']) ?></td>
              <td><span class="condition-badge condition-<?= $item['kondisi'] === 'Baik' ? 'baik' : ($item['kondisi'] === 'Rusak Ringan' ? 'ringan' : 'berat') ?>"><?= e($item['kondisi']) ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="panel-footnote">Menampilkan <?= count($terbaru) ?> pembaruan terakhir.</div>
    </div>
  </section>

  <aside class="col-lg-4">
    <section class="panel-card mb-4" aria-labelledby="condition-heading">
      <div class="panel-heading panel-heading-compact">
        <div><p class="panel-kicker mb-1">KONDISI</p><h2 id="condition-heading" class="h6 mb-0">Kesehatan inventaris</h2></div>
        <span class="panel-total"><?= $total ?> <small>item</small></span>
      </div>
      <?php
      $conditionRows = [
          ['label' => 'Baik', 'count' => $baik, 'class' => 'bar-baik'],
          ['label' => 'Rusak ringan', 'count' => $rusakRingan, 'class' => 'bar-ringan'],
          ['label' => 'Rusak berat', 'count' => $rusakBerat, 'class' => 'bar-berat'],
      ];
      ?>
      <div class="condition-list">
        <?php foreach ($conditionRows as $row): ?>
          <?php $width = $total > 0 ? round($row['count'] / $total * 100, 1) : 0; ?>
          <div class="condition-row">
            <div class="d-flex justify-content-between align-items-center mb-2"><span><?= e($row['label']) ?></span><strong><?= (int)$row['count'] ?> <small><?= (int)$width ?>%</small></strong></div>
            <div class="progress condition-progress" role="progressbar" aria-label="Kondisi <?= e($row['label']) ?>" aria-valuenow="<?= (int)$width ?>" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar <?= e($row['class']) ?>" style="width: <?= e((string)$width) ?>%"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="panel-card" aria-labelledby="category-heading">
      <div class="panel-heading panel-heading-compact">
        <div><p class="panel-kicker mb-1">SEBARAN</p><h2 id="category-heading" class="h6 mb-0">Kategori terbanyak</h2></div>
      </div>
      <?php if (!$kategoriTeratas): ?>
        <p class="small text-secondary mb-0">Belum ada kategori untuk diringkas.</p>
      <?php else: ?>
        <div class="category-list">
          <?php foreach ($kategoriTeratas as $kategori): ?>
            <?php $categoryWidth = round((int)$kategori['jumlah'] / $maxKategori * 100); ?>
            <div class="category-row">
              <div class="d-flex justify-content-between gap-3"><span class="category-name"><?= e($kategori['kategori']) ?></span><strong><?= (int)$kategori['jumlah'] ?></strong></div>
              <div class="category-track"><span style="width: <?= $categoryWidth ?>%"></span></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
