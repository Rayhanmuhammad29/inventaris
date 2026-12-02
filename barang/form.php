<?php
$kondisiOptions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
$values = $values ?? ['kode_barang'=>'','nama'=>'','kategori'=>'','lokasi'=>'','kondisi'=>'Baik','tanggal_pengadaan'=>date('Y-m-d')];
$errors = $errors ?? [];
?>
<?php if ($errors): ?><div class="alert alert-danger" role="alert"><strong>Periksa kembali:</strong><ul class="mb-0"><?php foreach($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<section class="card content-card form-card"><div class="card-body">
<div class="form-card-heading">
  <div><p class="panel-kicker mb-1">DATA INVENTARIS</p><h2 class="h6 mb-0">Informasi barang</h2></div>
  <span class="small text-secondary"><span class="text-danger">*</span> Wajib diisi</span>
</div>
<form method="post">
<?= csrf_field() ?>
<div class="row g-3">
 <div class="col-md-6"><label class="form-label fw-semibold" for="kode_barang">Kode Barang <span class="text-danger">*</span></label><input id="kode_barang" class="form-control" name="kode_barang" maxlength="30" required value="<?= e($values['kode_barang']) ?>" placeholder="Contoh: INV-001" autocomplete="off"></div>
 <div class="col-md-6"><label class="form-label fw-semibold" for="nama">Nama Barang <span class="text-danger">*</span></label><input id="nama" class="form-control" name="nama" maxlength="120" required value="<?= e($values['nama']) ?>" placeholder="Nama barang"></div>
 <div class="col-md-6"><label class="form-label fw-semibold" for="kategori">Kategori <span class="text-danger">*</span></label><input id="kategori" class="form-control" name="kategori" maxlength="80" required value="<?= e($values['kategori']) ?>" placeholder="Contoh: Elektronik"></div>
 <div class="col-md-6"><label class="form-label fw-semibold" for="lokasi">Lokasi <span class="text-danger">*</span></label><input id="lokasi" class="form-control" name="lokasi" maxlength="100" required value="<?= e($values['lokasi']) ?>" placeholder="Contoh: Ruang Laboratorium"></div>
 <div class="col-md-6"><label class="form-label fw-semibold" for="kondisi">Kondisi <span class="text-danger">*</span></label><select id="kondisi" class="form-select" name="kondisi" required><?php foreach($kondisiOptions as $k): ?><option value="<?= e($k) ?>" <?= $values['kondisi']===$k?'selected':'' ?>><?= e($k) ?></option><?php endforeach; ?></select></div>
 <div class="col-md-6"><label class="form-label fw-semibold" for="tanggal_pengadaan">Tanggal Pengadaan <span class="text-danger">*</span></label><input id="tanggal_pengadaan" type="date" class="form-control" name="tanggal_pengadaan" required value="<?= e($values['tanggal_pengadaan']) ?>" max="<?= date('Y-m-d') ?>"></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top"><button type="submit" class="btn btn-primary px-4">Simpan Data</button><a href="index.php" class="btn btn-outline-secondary px-4">Batal</a></div>
</form></div></section>
