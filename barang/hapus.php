<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Metode tidak diizinkan.'); }
verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('ID barang tidak valid.'); }
$stmt=$pdo->prepare('DELETE FROM items WHERE id=?'); $stmt->execute([$id]);
header('Location: index.php?status=' . ($stmt->rowCount() > 0 ? 'hapus' : 'tidak_ditemukan')); exit;
