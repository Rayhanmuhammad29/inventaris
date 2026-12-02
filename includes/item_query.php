<?php
function item_filter_clause(string $query, string $condition, array &$params): string {
    $filters = [];
    if ($query !== '') {
        $filters[] = '(kode_barang LIKE ? OR nama LIKE ? OR kategori LIKE ? OR lokasi LIKE ?)';
        $like = '%' . $query . '%';
        array_push($params, $like, $like, $like, $like);
    }

    $allowedConditions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
    if (in_array($condition, $allowedConditions, true)) {
        $filters[] = 'kondisi = ?';
        $params[] = $condition;
    }

    return $filters ? ' WHERE ' . implode(' AND ', $filters) : '';
}
