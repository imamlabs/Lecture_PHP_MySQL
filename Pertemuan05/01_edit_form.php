<?php // Tag pembuka PHP
// Form edit mahasiswa
require_once __DIR__.'/../config/config.php'; // Koneksi
$id=(int)($_GET['id']??0); // Ambil id
$st=$pdo->prepare('SELECT * FROM students WHERE id=?'); // Siapkan query
$st->execute([$id]); // Eksekusi
$d=$st->fetch(); // Ambil data
if(!$d){ die('Data tidak ditemukan'); } // Validasi
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Mahasiswa</title></head>
<body>
<h1>Edit Mahasiswa</h1>
<form method="post" action="02_update_action.php">
<input type="hidden" name="id" value="<?= htmlspecialchars($d['id']) ?>">
<label>NIM: <input name="nim" value="<?= htmlspecialchars($d['nim']) ?>"></label><br>
<label>Nama: <input name="nama" value="<?= htmlspecialchars($d['nama']) ?>"></label><br>
<label>Jurusan: <input name="jurusan" value="<?= htmlspecialchars($d['jurusan']) ?>"></label><br>
<button type="submit">Update</button>
</form>
</body>
</html>
