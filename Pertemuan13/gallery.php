<?php // Tag pembuka PHP
// Pertemuan 13 - Galeri file
require_once __DIR__ . '/../config/config.php'; // Koneksi
$rows = $pdo->query('SELECT * FROM files ORDER BY id DESC')->fetchAll(); // Ambil data
?><!doctype html><html><head><meta charset="utf-8"><title>Galeri</title></head><body> <!-- HTML -->
<h1>Galeri</h1> <!-- Judul -->
<p><a href="upload_form.php">Upload Baru</a></p> <!-- Link upload -->
<ul> <!-- List -->
<?php foreach ($rows as $f): ?> <!-- Loop -->
  <li> <!-- Item -->
    <?= htmlspecialchars($f['name']) ?> <!-- Nama asli -->
    (<?= htmlspecialchars($f['mime']) ?>, <?= (int)$f['size'] ?> bytes) <!-- Info -->
    <?php if (strpos($f['mime'], 'image/') === 0): ?> <!-- Jika gambar -->
      <br><img src="<?= htmlspecialchars($f['path']) ?>" alt="" width="180"> <!-- Tampilkan thumbnail -->
    <?php endif; ?> <!-- Tutup if -->
  </li> <!-- Tutup item -->
<?php endforeach; ?> <!-- Tutup loop -->
</ul> <!-- Tutup list -->
</body></html> <!-- Tutup HTML -->
