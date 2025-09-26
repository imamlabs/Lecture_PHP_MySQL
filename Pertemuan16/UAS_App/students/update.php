<?php // Tag pembuka PHP
// UAS - Update mahasiswa
require_once __DIR__.'/../guard.php'; require_login(); // Guard login
require_once __DIR__.'/../config.php'; // Koneksi
$id=(int)($_POST['id']??0); $nim=trim($_POST['nim']??''); $nama=trim($_POST['nama']??''); $jurusan=trim($_POST['jurusan']??''); // Input
if($id<=0||$nim===''||$nama===''||$jurusan===''){ die('Input tidak valid'); } // Validasi
$st=$pdo->prepare('UPDATE students SET nim=?,nama=?,jurusan=? WHERE id=?'); $st->execute([$nim,$nama,$jurusan,$id]); // Update
header('Location: index.php'); exit; // Redirect
