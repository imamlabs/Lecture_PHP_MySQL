<?php // Tag pembuka PHP
// Pertemuan 13 - Form upload
?><!doctype html><html><head><meta charset="utf-8"><title>Upload File</title></head><body> <!-- HTML -->
<h1>Upload File</h1> <!-- Judul -->
<form method="post" action="upload_store.php" enctype="multipart/form-data"> <!-- Form multipart -->
  <input type="file" name="f"> <!-- Input file -->
  <button type="submit">Upload</button> <!-- Tombol -->
</form> <!-- Tutup form -->
<p><a href="gallery.php">Lihat Galeri</a></p> <!-- Link galeri -->
</body></html> <!-- Tutup HTML -->
