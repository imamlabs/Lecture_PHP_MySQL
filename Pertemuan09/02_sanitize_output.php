<?php // Tag pembuka PHP
// Pertemuan 9 - Output escaping untuk mencegah XSS
require_once __DIR__ . '/../config/config.php'; // Koneksi PDO
$q = trim($_GET['q'] ?? ''); // Ambil kata kunci
$st = $pdo->prepare('SELECT nim, nama FROM students WHERE nama LIKE :q ORDER BY id DESC'); // Siapkan query
$st->execute([':q' => "%{$q}%"]); // Eksekusi dengan wildcard
$rows = $st->fetchAll(); // Ambil semua hasil
?><!doctype html> <!-- HTML -->
<html><head><meta charset="utf-8"><title>Sanitasi Output</title></head> <!-- Head -->
<body> <!-- Body -->
<h1>Pencarian Aman</h1> <!-- Judul -->
<form method="get"> <!-- Form GET -->
<input name="q" value="<?= htmlspecialchars($q) ?>"> <!-- Escape nilai input -->
<button type="submit">Cari</button> <!-- Tombol cari -->
</form> <!-- Tutup form -->
<ul> <!-- List hasil -->
<?php foreach ($rows as $r): ?> <!-- Loop data -->
  <li><?= htmlspecialchars($r['nim']) ?> - <?= htmlspecialchars($r['nama']) ?></li> <!-- Escape output -->
<?php endforeach; ?> <!-- Tutup loop -->
</ul> <!-- Tutup ul -->
</body></html> <!-- Tutup dokumen -->
