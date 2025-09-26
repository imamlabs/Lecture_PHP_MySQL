<?php // Tag pembuka PHP
// Pertemuan 9 - Validasi server-side dasar
require_once __DIR__ . '/../config/config.php'; // Memuat koneksi PDO bersama
$errors = []; // Array penampung pesan error
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Jika form disubmit
  $nim = trim($_POST['nim'] ?? ''); // Ambil NIM dari POST
  $nama = trim($_POST['nama'] ?? ''); // Ambil Nama dari POST
  $jurusan = trim($_POST['jurusan'] ?? ''); // Ambil Jurusan dari POST
  if ($nim === '' || !preg_match('/^[0-9A-Za-z-]{5,20}$/', $nim)) { $errors[] = 'NIM wajib 5-20 karakter alfanumerik'; } // Validasi NIM
  if ($nama === '' || mb_strlen($nama) < 2) { $errors[] = 'Nama minimal 2 karakter'; } // Validasi Nama
  if ($jurusan === '') { $errors[] = 'Jurusan wajib diisi'; } // Validasi Jurusan
  if (!$errors) { // Jika tidak ada error
    $st = $pdo->prepare('INSERT INTO students (nim, nama, jurusan) VALUES (?, ?, ?)'); // Siapkan query aman
    $st->execute([$nim, $nama, $jurusan]); // Jalankan query
    $ok = true; // Penanda sukses
  } // Tutup if tidak error
} // Tutup if POST
?> <!-- Tutup PHP agar menulis HTML -->
<!doctype html> <!-- HTML5 doctype -->
<html> <!-- Buka HTML -->
<head> <!-- Buka head -->
<meta charset="utf-8"> <!-- Charset -->
<title>Validasi Server-side</title> <!-- Judul halaman -->
</head> <!-- Tutup head -->
<body> <!-- Buka body -->
<h1>Tambah Mahasiswa (Validasi)</h1> <!-- Judul -->
<?php if (!empty($errors)): ?> <!-- Jika ada error -->
  <ul style="color:red"> <!-- Daftar error -->
    <?php foreach ($errors as $e): ?> <!-- Loop error -->
      <li><?= htmlspecialchars($e) ?></li> <!-- Cetak error aman -->
    <?php endforeach; ?> <!-- Tutup loop -->
  </ul> <!-- Tutup list -->
<?php elseif (!empty($ok)): ?> <!-- Jika sukses -->
  <p style="color:green">Data tersimpan!</p> <!-- Pesan sukses -->
<?php endif; ?> <!-- Tutup kondisi -->
<form method="post"> <!-- Form POST -->
  <label>NIM: <input name="nim" value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>"></label><br> <!-- Input NIM -->
  <label>Nama: <input name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"></label><br> <!-- Input Nama -->
  <label>Jurusan: <input name="jurusan" value="<?= htmlspecialchars($_POST['jurusan'] ?? '') ?>"></label><br> <!-- Input Jurusan -->
  <button type="submit">Simpan</button> <!-- Tombol -->
</form> <!-- Tutup form -->
</body> <!-- Tutup body -->
</html> <!-- Tutup HTML -->
