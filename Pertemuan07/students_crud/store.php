<?php // Tag pembuka PHP
// Simpan data
require_once __DIR__.'/../../config/config.php'; // Koneksi
$nim=trim($_POST['nim']??''); $nama=trim($_POST['nama']??''); $jurusan=trim($_POST['jurusan']??''); if($nim===''||$nama===''||$jurusan===''){ die('Semua field wajib diisi'); } $st=$pdo->prepare('INSERT INTO students (nim,nama,jurusan) VALUES (?,?,?)'); $st->execute([$nim,$nama,$jurusan]); header('Location: index.php'); exit;
