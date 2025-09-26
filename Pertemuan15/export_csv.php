<?php // Tag pembuka PHP
// Pertemuan 15 - Export CSV
require_once __DIR__ . '/../config/config.php'; // Koneksi
header('Content-Type: text/csv'); // Set header CSV
header('Content-Disposition: attachment; filename="students.csv"'); // Nama file download
$out = fopen('php://output', 'w'); // Buka output stream
fputcsv(out: $out, fields: ['ID','NIM','Nama','Jurusan']); // Tulis header kolom
$st = $pdo->query('SELECT id,nim,nama,jurusan FROM students ORDER BY id'); // Query data
while ($r = $st->fetch()) { fputcsv($out, [$r['id'],$r['nim'],$r['nama'],$r['jurusan']]); } // Tulis setiap baris
fclose($out); // Tutup stream
exit; // Selesai
