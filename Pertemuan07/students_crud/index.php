<?php // Tag pembuka PHP
// Daftar mahasiswa + aksi
require_once __DIR__.'/../../config/config.php'; // Koneksi
$rows=$pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll(); // Ambil semua
echo '<h1>Mahasiswa</h1>'; echo '<p><a href="create.php">+ Tambah</a></p>'; echo '<table border=1 cellpadding=6>'; echo '<tr><th>ID</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th></tr>'; foreach($rows as $r){ echo '<tr>'; echo '<td>'.htmlspecialchars($r['id']).'</td>'; echo '<td>'.htmlspecialchars($r['nim']).'</td>'; echo '<td>'.htmlspecialchars($r['nama']).'</td>'; echo '<td>'.htmlspecialchars($r['jurusan']).'</td>'; echo '<td><a href="edit.php?id='.$r['id'].'">Edit</a> | <a href="delete.php?id='.$r['id'].'">Hapus</a></td>'; echo '</tr>'; } echo '</table>';
