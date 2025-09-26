<?php // Tag pembuka PHP
// Hapus via GET (latihan)
require_once __DIR__.'/../config/config.php'; // Koneksi
$id=(int)($_GET['id']??0); // Ambil id
if($id>0){ $st=$pdo->prepare('DELETE FROM students WHERE id=?'); $st->execute([$id]); echo 'Terhapus. <a href="../Pertemuan04/01_list_students.php">Kembali</a>'; } else { echo 'ID tidak valid'; } // Hapus atau error
