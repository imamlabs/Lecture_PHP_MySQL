<?php // Tag pembuka PHP
// Pertemuan 15 - Pagination sederhana
require_once __DIR__ . '/../config/config.php'; // Koneksi
$per = 5; // Item per halaman
$page = max(1, (int)($_GET['page'] ?? 1)); // Ambil halaman minimal 1
$offset = ($page - 1) * $per; // Hitung offset
$total = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(); // Hitung total data
$st = $pdo->prepare('SELECT id,nim,nama,jurusan FROM students ORDER BY id DESC LIMIT :per OFFSET :off'); // Query data
$st->bindValue(':per', $per, PDO::PARAM_INT); // Bind limit int
$st->bindValue(':off', $offset, PDO::PARAM_INT); // Bind offset int
$st->execute(); // Eksekusi
$rows = $st->fetchAll(); // Ambil hasil
$pages = max(1, (int)ceil($total / $per)); // Total halaman
?><!doctype html><html><head><meta charset="utf-8"><title>Pagination</title></head><body> <!-- HTML -->
<h1>Pagination Mahasiswa</h1> <!-- Judul -->
<ul> <!-- List data -->
<?php foreach ($rows as $r): ?> <!-- Loop -->
<li><?= htmlspecialchars($r['nim']) ?> - <?= htmlspecialchars($r['nama']) ?> (<?= htmlspecialchars($r['jurusan']) ?>)</li> <!-- Item -->
<?php endforeach; ?> <!-- Tutup loop -->
</ul> <!-- Tutup list -->
<p>Halaman:
<?php for ($i=1; $i<=$pages; $i++): ?> <!-- Loop halaman -->
  <a href="?page=<?= $i ?>"><?= $i ?></a> <!-- Link halaman -->
<?php endfor; ?> <!-- Tutup loop -->
</p> <!-- Tutup paragraf -->
</body></html> <!-- Tutup HTML -->
