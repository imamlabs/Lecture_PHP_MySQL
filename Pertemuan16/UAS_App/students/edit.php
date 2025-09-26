<?php // Tag pembuka PHP
// UAS - Form edit mahasiswa
require_once __DIR__.'/../guard.php'; require_login(); // Guard login
require_once __DIR__.'/../config.php'; // Koneksi
$id=(int)($_GET['id']??0); $st=$pdo->prepare('SELECT * FROM students WHERE id=?'); $st->execute([$id]); $d=$st->fetch(); // Ambil data
if(!$d){ die('Data tidak ditemukan'); } // Validasi
echo '<h1>Edit Mahasiswa</h1>'; // Judul
echo '<form method="post" action="update.php">'; // Form
echo '<input type="hidden" name="id" value="'.htmlspecialchars($d['id']).'">'; // Hidden id
echo '<label>NIM: <input name="nim" value="'.htmlspecialchars($d['nim']).'"></label><br>'; // NIM
echo '<label>Nama: <input name="nama" value="'.htmlspecialchars($d['nama']).'"></label><br>'; // Nama
echo '<label>Jurusan: <input name="jurusan" value="'.htmlspecialchars($d['jurusan']).'"></label><br>'; // Jurusan
echo '<button type="submit">Update</button>'; // Tombol
echo '</form>'; // Tutup form
echo '<p><a href="index.php">Kembali</a></p>'; // Link kembali
