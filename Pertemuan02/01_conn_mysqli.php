<?php // Tag pembuka PHP
// Koneksi menggunakan mysqli
$host='127.0.0.1'; $user='root'; $pass=''; $db='praktikum_db'; // Konfigurasi dasar
$mysqli=@new mysqli($host,$user,$pass,$db); // Coba konek
if($mysqli->connect_errno){ die('Gagal konek (mysqli): '.$mysqli->connect_error);} // Gagal?
echo 'Koneksi mysqli OK'; // Sukses
$mysqli->close(); // Tutup koneksi
