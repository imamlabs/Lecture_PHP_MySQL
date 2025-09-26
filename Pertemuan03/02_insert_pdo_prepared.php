<?php // Tag pembuka PHP
// Insert langsung via prepared statement (contoh nilai)
require_once __DIR__.'/../config/config.php'; // Koneksi
$nim='2310009'; $nama='Dewi'; $jurusan='Informatika'; // Nilai contoh
$st=$pdo->prepare('INSERT INTO students (nim,nama,jurusan) VALUES (:nim,:nama,:jurusan)'); // Siapkan statement
$st->execute([':nim'=>$nim,':nama'=>$nama,':jurusan'=>$jurusan]); // Eksekusi binding
echo 'Insert via prepared statement sukses'; // Info sukses
