<?php // Tag pembuka PHP
// Proses update
require_once __DIR__.'/../config/config.php'; // Koneksi
$id=(int)($_POST['id']??0); $nim=trim($_POST['nim']??''); $nama=trim($_POST['nama']??''); $jurusan=trim($_POST['jurusan']??''); // Ambil input
if($id<=0||$nim===''||$nama===''||$jurusan===''){ die('Input tidak valid'); } // Validasi
$st=$pdo->prepare('UPDATE students SET nim=?,nama=?,jurusan=? WHERE id=?'); // Siapkan query
$st->execute([$nim,$nama,$jurusan,$id]); // Eksekusi
echo "Update berhasil. <a href='../Pertemuan04/01_list_students.php'>Kembali</a>"; // Info
