<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/item_query.php';

$rawQuery = $_GET['q'] ?? '';
$query = is_string($rawQuery) ? trim($rawQuery) : '';
$rawCondition = $_GET['kondisi'] ?? '';
$condition = is_string($rawCondition) ? $rawCondition : '';
$params = [];
$where = item_filter_clause($query, $condition, $params);
$stmt = $pdo->prepare(
    'SELECT kode_barang, nama, kategori, lokasi, kondisi, tanggal_pengadaan FROM items' . $where . ' ORDER BY updated_at DESC, id DESC'
);
$stmt->execute($params);

$output = fopen('php://output', 'wb');
if ($output === false) {
    throw new RuntimeException('Tidak dapat membuka output ekspor CSV.');
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="inventaris-' . date('Y-m-d') . '.csv"');
header('X-Content-Type-Options: nosniff');
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, ['Kode Barang', 'Nama Barang', 'Kategori', 'Lokasi', 'Kondisi', 'Tanggal Pengadaan']);

while ($item = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $row = [];
    foreach ($item as $value) {
        $value = (string)$value;
        if (preg_match('/^[\x00-\x20]*[=+\-@]/', $value)) {
            $value = "'" . $value;
        }
        $row[] = $value;
    }
    fputcsv($output, $row);
}
fclose($output);
