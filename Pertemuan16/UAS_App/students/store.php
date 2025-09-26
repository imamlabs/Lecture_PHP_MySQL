<?php // Tag pembuka PHP
// UAS - Simpan mahasiswa
require_once __DIR__.'/../guard.php'; require_login(); // Guard login
require_once __DIR__.'/../config.php'; // Koneksi
$nim=trim($_POST['nim']??''); $nama=trim($_POST['nama']??''); $jurusan=trim($_POST['jurusan']??''); // Ambil input
if($nim===''||$nama===''||$jurusan===''){ die('Semua field wajib diisi'); } // Validasi
$st=$pdo->prepare('INSERT INTO students (nim,nama,jurusan) VALUES (?,?,?)'); $st->execute([$nim,$nama,$jurusan]); // Insert
header('Location: index.php'); exit; // Redirect
