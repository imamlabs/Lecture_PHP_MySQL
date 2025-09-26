<?php // Tag pembuka PHP
// Pencarian LIKE aman
require_once __DIR__.'/../config/config.php'; // Koneksi
$q=trim($_GET['q']??''); // Kata kunci
$st=$pdo->prepare('SELECT id,nim,nama,jurusan FROM students WHERE nama LIKE :q OR nim LIKE :q ORDER BY id DESC'); // Statement
$st->execute([':q'=>"%{$q}%"]); // Bind wildcard
$rows=$st->fetchAll(); // Hasil
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Pencarian Mahasiswa</title></head>
<body>
<h1>Cari Mahasiswa</h1>
<form method="get">
<input name="q" value="<?= htmlspecialchars($q) ?>">
<button type="submit">Cari</button>
</form>
<hr>
<?php if($q!==''): ?><p>Hasil untuk: <b><?= htmlspecialchars($q) ?></b></p><?php endif; ?>
<ul>
<?php foreach($rows as $r): ?>
<li><?= htmlspecialchars($r['nim']) ?> - <?= htmlspecialchars($r['nama']) ?> (<?= htmlspecialchars($r['jurusan']) ?>)</li>
<?php endforeach; ?>
</ul>
</body>
</html>
