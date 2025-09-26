<?php // Tag pembuka PHP
// Pertemuan 12 - Form ambil mata kuliah
require_once __DIR__ . '/../config/config.php'; // Koneksi
$students = $pdo->query('SELECT id, nim, nama FROM students ORDER BY nama')->fetchAll(); // Daftar mhs
$courses  = $pdo->query('SELECT id, kode, nama FROM courses ORDER BY kode')->fetchAll(); // Daftar mk
?><!doctype html><html><head><meta charset="utf-8"><title>Ambil Matakuliah</title></head><body> <!-- HTML -->
<h1>Ambil Mata Kuliah</h1> <!-- Judul -->
<form method="post" action="enroll_store.php"> <!-- Form -->
<label>Mahasiswa:
  <select name="student_id"> <!-- Pilihan mhs -->
    <?php foreach ($students as $s): ?> <!-- Loop mhs -->
      <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['nim'].' - '.$s['nama']) ?></option> <!-- Opsi -->
    <?php endforeach; ?> <!-- Tutup loop -->
  </select>
</label><br> <!-- Break -->
<label>Mata Kuliah:
  <select name="course_id"> <!-- Pilihan MK -->
    <?php foreach ($courses as $c): ?> <!-- Loop mk -->
      <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['kode'].' - '.$c['nama']) ?></option> <!-- Opsi -->
    <?php endforeach; ?> <!-- Tutup loop -->
  </select>
</label><br> <!-- Break -->
<button type="submit">Simpan</button> <!-- Tombol -->
</form> <!-- Tutup form -->
<p><a href="enroll_list.php">Kembali</a></p> <!-- Link kembali -->
</body></html> <!-- Tutup HTML -->
