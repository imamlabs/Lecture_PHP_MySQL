<?php // Tag pembuka PHP
// Simpan entri buku tamu
require_once __DIR__.'/../../config/config.php'; // Koneksi
$nama=trim($_POST['nama']??''); $pesan=trim($_POST['pesan']??''); if($nama===''||$pesan===''){ die('Nama & pesan wajib diisi'); } $st=$pdo->prepare('INSERT INTO guestbook (nama,pesan) VALUES (?,?)'); $st->execute([$nama,$pesan]); header('Location: index.php'); exit;
