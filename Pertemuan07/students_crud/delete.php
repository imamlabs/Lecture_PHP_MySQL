<?php // Tag pembuka PHP
// Hapus
require_once __DIR__.'/../../config/config.php'; // Koneksi
$id=(int)($_GET['id']??0); if($id>0){ $st=$pdo->prepare('DELETE FROM students WHERE id=?'); $st->execute([$id]); } header('Location: index.php'); exit;
