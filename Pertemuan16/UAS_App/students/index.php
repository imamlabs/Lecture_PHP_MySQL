<?php // Tag pembuka PHP
// UAS - List mahasiswa
require_once __DIR__.'/../guard.php'; require_login(); // Guard login
require_once __DIR__.'/../config.php'; // Koneksi
$rows=$pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll(); // Ambil data
echo '<h1>Mahasiswa</h1>'; // Judul
echo '<p><a href="create.php">+ Tambah</a> | <a href="../dashboard.php">Kembali</a></p>'; // Link
echo '<table border=1 cellpadding=6><tr><th>ID</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th></tr>'; // Tabel
foreach($rows as $r){ // Loop data
  echo '<tr>'; // Baris
  echo '<td>'.htmlspecialchars($r['id']).'</td>'; // ID
  echo '<td>'.htmlspecialchars($r['nim']).'</td>'; // NIM
  echo '<td>'.htmlspecialchars($r['nama']).'</td>'; // Nama
  echo '<td>'.htmlspecialchars($r['jurusan']).'</td>'; // Jurusan
  echo '<td><a href="edit.php?id='.$r['id'].'">Edit</a> | <a href="delete.php?id='.$r['id'].'">Hapus</a></td>'; // Aksi
  echo '</tr>'; // Tutup baris
} // Tutup loop
echo '</table>'; // Tutup tabel
