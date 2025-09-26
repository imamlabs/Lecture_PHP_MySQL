<?php // Tag pembuka PHP
// Pertemuan 12 - List KRS (JOIN students-courses)
require_once __DIR__ . '/../config/config.php'; // Koneksi
$sql = 'SELECT e.id, s.nim, s.nama AS mhs, c.kode, c.nama AS mk, e.created_at
        FROM enrollments e
        JOIN students s ON s.id = e.student_id
        JOIN courses c ON c.id = e.course_id
        ORDER BY e.id DESC'; // Query JOIN
$rows = $pdo->query($sql)->fetchAll(); // Ambil hasil
?><!doctype html><html><head><meta charset="utf-8"><title>Daftar KRS</title></head><body> <!-- HTML -->
<h1>Daftar KRS</h1> <!-- Judul -->
<p><a href="enroll_new.php">+ Ambil Mata Kuliah</a></p> <!-- Link tambah -->
<table border="1" cellpadding="6"> <!-- Tabel -->
<tr><th>ID</th><th>NIM</th><th>Mahasiswa</th><th>Kode</th><th>Mata Kuliah</th><th>Waktu</th></tr> <!-- Header -->
<?php foreach ($rows as $r): ?> <!-- Loop -->
<tr> <!-- Baris -->
<td><?= htmlspecialchars($r['id']) ?></td> <!-- ID -->
<td><?= htmlspecialchars($r['nim']) ?></td> <!-- NIM -->
<td><?= htmlspecialchars($r['mhs']) ?></td> <!-- Nama -->
<td><?= htmlspecialchars($r['kode']) ?></td> <!-- Kode MK -->
<td><?= htmlspecialchars($r['mk']) ?></td> <!-- Nama MK -->
<td><?= htmlspecialchars($r['created_at']) ?></td> <!-- Waktu -->
</tr> <!-- Tutup baris -->
<?php endforeach; ?> <!-- Tutup loop -->
</table> <!-- Tutup tabel -->
</body></html> <!-- Tutup HTML -->
