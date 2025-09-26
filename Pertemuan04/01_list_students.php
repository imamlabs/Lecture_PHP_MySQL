<?php // Tag pembuka PHP
// List semua mahasiswa
require_once __DIR__.'/../config/config.php'; // Koneksi
$rows=$pdo->query('SELECT id,nim,nama,jurusan,created_at FROM students ORDER BY id DESC')->fetchAll(); // Query & ambil semua
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Daftar Mahasiswa</title></head>
<body>
<h1>Daftar Mahasiswa</h1>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Created</th></tr>
<?php foreach($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['id']) ?></td>
<td><?= htmlspecialchars($r['nim']) ?></td>
<td><?= htmlspecialchars($r['nama']) ?></td>
<td><?= htmlspecialchars($r['jurusan']) ?></td>
<td><?= htmlspecialchars($r['created_at']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
