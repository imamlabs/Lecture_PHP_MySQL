<?php // Tag pembuka PHP
// UAS - Hapus mahasiswa
require_once __DIR__.'/../guard.php'; require_login(); // Guard login
require_once __DIR__.'/../config.php'; // Koneksi
$id=(int)($_GET['id']??0); if($id>0){ $st=$pdo->prepare('DELETE FROM students WHERE id=?'); $st->execute([$id]); } // Hapus
header('Location: index.php'); exit; // Redirect
