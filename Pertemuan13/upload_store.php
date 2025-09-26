<?php // Tag pembuka PHP
// Pertemuan 13 - Proses upload
require_once __DIR__ . '/../config/config.php'; // Koneksi
if (!is_dir(__DIR__.'/uploads')) { mkdir(__DIR__.'/uploads', 0777, true); } // Pastikan folder uploads ada
if (!isset($_FILES['f']) || $_FILES['f']['error'] !== UPLOAD_ERR_OK) { die('Upload gagal'); } // Cek upload
$allow = ['image/jpeg','image/png','image/gif']; // MIME yang diizinkan
$mime = mime_content_type($_FILES['f']['tmp_name']); // Deteksi MIME
$size = (int)$_FILES['f']['size']; // Ambil ukuran
if (!in_array($mime, $allow, true)) { die('Tipe file tidak diizinkan'); } // Validasi MIME
if ($size > 2*1024*1024) { die('Ukuran maksimal 2MB'); } // Batas ukuran 2MB
$ext = pathinfo($_FILES['f']['name'], PATHINFO_EXTENSION); // Ekstensi file
$fname = bin2hex(random_bytes(8)) . '.' . $ext; // Nama file unik
$dest = __DIR__ . '/uploads/' . $fname; // Path tujuan
move_uploaded_file($_FILES['f']['tmp_name'], $dest); // Pindahkan file
$st = $pdo->prepare('INSERT INTO files (name, path, mime, size) VALUES (?, ?, ?, ?)'); // Siapkan insert
$st->execute([$_FILES['f']['name'], 'uploads/'.$fname, $mime, $size]); // Simpan metadata
echo 'Upload sukses. <a href="gallery.php">Lihat galeri</a>'; // Pesan sukses
