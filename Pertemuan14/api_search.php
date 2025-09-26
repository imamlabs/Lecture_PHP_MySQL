<?php // Tag pembuka PHP
// Pertemuan 14 - API pencarian JSON
require_once __DIR__ . '/../config/config.php'; // Koneksi
header('Content-Type: application/json'); // Set header JSON
$q = trim($_GET['q'] ?? ''); // Ambil q
$st = $pdo->prepare('SELECT id,nim,nama,jurusan FROM students WHERE nama LIKE :q OR nim LIKE :q ORDER BY id DESC'); // Query
$st->execute([':q' => "%{$q}%"]); // Eksekusi
$rows = $st->fetchAll(); // Hasil
echo json_encode(['query'=>$q,'count'=>count($rows),'data'=>$rows], JSON_UNESCAPED_UNICODE); // Keluarkan JSON
