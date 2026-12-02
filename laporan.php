<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Laporan';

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
$categories = $pdo->query(
    'SELECT kategori, COUNT(*) AS jumlah FROM items GROUP BY kategori ORDER BY jumlah DESC, kategori ASC LIMIT 6'
)->fetchAll();
$locations = $pdo->query(
    'SELECT lokasi, COUNT(*) AS jumlah FROM items GROUP BY lokasi ORDER BY jumlah DESC, lokasi ASC LIMIT 6'
)->fetchAll();
$reportDate = (new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta')))->format('d/m/Y');
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading mb-4">
  <div class="page-heading-copy">
    <p class="eyebrow mb-2">REKAPITULASI DATA</p>
    <h1 class="page-title mb-2">Laporan inventaris</h1>
    <p class="text-secondary mb-2">Ringkasan kondisi dan sebaran aset yang tercatat.</p>
    <div class="report-meta-row">
      <span class="report-date">Diperbarui <?= e($reportDate) ?></span>
      <span class="report-source">Sumber: register inventaris</span>
    </div>
  </div>
  <div class="page-heading-actions report-actions no-print">
    <a class="btn btn-report-outline" href="barang/export.php">Unduh CSV</a>
    <button class="btn btn-report-light" type="button" onclick="window.print()">Cetak laporan</button>
  </div>
</section>

<section class="row g-3 mb-4" aria-label="Angka utama laporan">
  <div class="col-md-4">
    <article class="report-card metric-card metric-total">
      <div class="report-metric-label">Total barang</div>
      <div class="report-metric-value"><?= $total ?></div>
      <div class="report-metric-note">Jumlah seluruh barang yang terdaftar</div>
    </article>
  </div>
  <div class="col-md-4">
    <article class="report-card metric-card metric-good">
      <div class="report-metric-label">Kondisi baik</div>
      <div class="report-metric-value"><?= $baik ?></div>
      <div class="report-metric-note"><?= $total > 0 ? (int)round($baik / $total * 100) : 0 ?>% dari total barang</div>
    </article>
  </div>
  <div class="col-md-4">
    <article class="report-card metric-card metric-attention">
      <div class="report-metric-label">Perlu ditindaklanjuti</div>
      <div class="report-metric-value"><?= $perluPerhatian ?></div>
      <div class="report-metric-note"><?= $rusakRingan ?> rusak ringan · <?= $rusakBerat ?> rusak berat</div>
    </article>
  </div>
</section>

<div class="row g-4">
  <section class="col-lg-5" aria-labelledby="report-condition-heading">
    <div class="report-card">
      <div class="panel-heading panel-heading-compact">
        <div><p class="panel-kicker mb-1">KONDISI BARANG</p><h2 id="report-condition-heading" class="h6 mb-0">Komposisi kondisi</h2></div>
      </div>
      <?php
      $conditionRows = [
          ['label' => 'Baik', 'count' => $baik, 'class' => 'bar-baik'],
          ['label' => 'Rusak ringan', 'count' => $rusakRingan, 'class' => 'bar-ringan'],
          ['label' => 'Rusak berat', 'count' => $rusakBerat, 'class' => 'bar-berat'],
      ];
      ?>
      <div class="report-list">
        <?php foreach ($conditionRows as $row): ?>
          <?php $percent = $total > 0 ? (int)round($row['count'] / $total * 100) : 0; ?>
          <div class="report-list-item">
            <div class="report-list-label"><span><?= e($row['label']) ?></span><strong><?= (int)$row['count'] ?> <span class="text-secondary fw-normal">(<?= $percent ?>%)</span></strong></div>
            <div class="report-bar-track" role="progressbar" aria-label="Kondisi <?= e($row['label']) ?>" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
              <span class="<?= e($row['class']) ?>" style="width: <?= $percent ?>%"></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="report-note mb-0 mt-3">Persentase dihitung dari seluruh barang yang tercatat.</p>
    </div>
  </section>

  <section class="col-lg-7" aria-labelledby="report-category-heading">
    <div class="report-card">
      <div class="panel-heading panel-heading-compact">
        <div><p class="panel-kicker mb-1">SEBARAN ASET</p><h2 id="report-category-heading" class="h6 mb-0">Kategori dan lokasi</h2></div>
      </div>
      <div class="row g-4">
        <div class="col-md-6">
          <h3 class="report-subheading">Kategori terbanyak</h3>
          <?php if (!$categories): ?>
            <p class="report-note">Belum ada kategori.</p>
          <?php else: ?>
            <div class="report-list">
              <?php foreach ($categories as $row): ?>
                <?php $percent = $total > 0 ? (int)round((int)$row['jumlah'] / $total * 100) : 0; ?>
                <div class="report-list-item">
                  <div class="report-list-label"><span><?= e($row['kategori']) ?></span><strong><?= (int)$row['jumlah'] ?></strong></div>
                  <div class="report-bar-track"><span style="width: <?= $percent ?>%"></span></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="col-md-6">
          <h3 class="report-subheading">Lokasi terbanyak</h3>
          <?php if (!$locations): ?>
            <p class="report-note">Belum ada lokasi.</p>
          <?php else: ?>
            <div class="report-list">
              <?php foreach ($locations as $row): ?>
                <?php $percent = $total > 0 ? (int)round((int)$row['jumlah'] / $total * 100) : 0; ?>
                <div class="report-list-item">
                  <div class="report-list-label"><span><?= e($row['lokasi']) ?></span><strong><?= (int)$row['jumlah'] ?></strong></div>
                  <div class="report-bar-track"><span class="report-bar-location" style="width: <?= $percent ?>%"></span></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <p class="report-note mb-0 mt-4">Menampilkan enam kategori dan lokasi dengan jumlah terbanyak.</p>
    </div>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
