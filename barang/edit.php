<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('ID barang tidak valid.'); }
$stmt=$pdo->prepare('SELECT * FROM items WHERE id=?'); $stmt->execute([$id]); $item=$stmt->fetch();
if (!$item) { http_response_code(404); exit('Data barang tidak ditemukan.'); }
$pageTitle='Edit Barang';
$values = array_intersect_key($item, array_flip(['kode_barang','nama','kategori','lokasi','kondisi','tanggal_pengadaan']));
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    foreach ($values as $key=>$v) $values[$key]=trim($_POST[$key]??'');
    if ($values['kode_barang']==='' || strlen($values['kode_barang'])>30) $errors[]='Kode barang wajib diisi (maksimal 30 karakter).';
    if ($values['nama']==='' || strlen($values['nama'])>120) $errors[]='Nama barang wajib diisi (maksimal 120 karakter).';
    if ($values['kategori']==='' || strlen($values['kategori'])>80) $errors[]='Kategori wajib diisi (maksimal 80 karakter).';
    if ($values['lokasi']==='' || strlen($values['lokasi'])>100) $errors[]='Lokasi wajib diisi (maksimal 100 karakter).';
    if (!in_array($values['kondisi'], ['Baik','Rusak Ringan','Rusak Berat'], true)) $errors[]='Kondisi tidak valid.';
    $d=DateTime::createFromFormat('Y-m-d',$values['tanggal_pengadaan']);
    if (!$d || $d->format('Y-m-d')!==$values['tanggal_pengadaan'] || $values['tanggal_pengadaan']>date('Y-m-d')) $errors[]='Tanggal pengadaan tidak valid.';
    if (!$errors) {
        try {
            $stmt=$pdo->prepare('UPDATE items SET kode_barang=?,nama=?,kategori=?,lokasi=?,kondisi=?,tanggal_pengadaan=? WHERE id=?');
            $stmt->execute([...array_values($values),$id]);
            header('Location: index.php?status=simpan'); exit;
        } catch(PDOException $e) { $errors[]=$e->getCode()==='23000'?'Kode barang sudah digunakan.':'Gagal memperbarui data.'; }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading mb-4"><div class="page-heading-copy"><p class="eyebrow mb-2">FORMULIR INVENTARIS</p><h1 class="page-title mb-2">Edit Barang</h1><p class="text-secondary mb-0">Perbarui informasi barang inventaris.</p></div></section>
<?php require __DIR__ . '/form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
