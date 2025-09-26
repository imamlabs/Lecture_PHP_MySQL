<?php // Tag pembuka PHP
// UAS - Form tambah mahasiswa
require_once __DIR__.'/../guard.php'; require_login(); // Guard login
echo '<h1>Tambah Mahasiswa</h1>'; // Judul
echo '<form method="post" action="store.php">'; // Form
echo '<label>NIM: <input name="nim"></label><br>'; // NIM
echo '<label>Nama: <input name="nama"></label><br>'; // Nama
echo '<label>Jurusan: <input name="jurusan"></label><br>'; // Jurusan
echo '<button type="submit">Simpan</button>'; // Tombol
echo '</form>'; // Tutup form
echo '<p><a href="index.php">Kembali</a></p>'; // Link kembali
