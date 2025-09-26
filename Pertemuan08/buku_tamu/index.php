<?php // Tag pembuka PHP
// Daftar buku tamu
require_once __DIR__.'/../../config/config.php'; // Koneksi
$rows=$pdo->query('SELECT * FROM guestbook ORDER BY id DESC')->fetchAll(); // Ambil semua entri
echo '<h1>Buku Tamu</h1>'; echo '<p><a href="create.php">+ Tulis Entri</a></p>'; echo '<ul>'; foreach($rows as $r){ echo '<li><b>'.htmlspecialchars($r['nama']).'</b>: '.htmlspecialchars($r['pesan']).' <i>('.htmlspecialchars($r['created_at']).')</i> <a href="delete.php?id='.$r['id'].'">Hapus</a></li>'; } echo '</ul>';
