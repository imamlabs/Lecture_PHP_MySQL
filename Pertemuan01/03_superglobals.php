<?php // Tag pembuka PHP
// Membaca parameter query string
$nama=$_GET['nama']??'Tamu'; // Ambil 'nama' atau default 'Tamu'
echo 'Hai, '.htmlspecialchars($nama).'!'; // Tampilkan aman (escape HTML)
