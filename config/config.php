<?php // Tag pembuka PHP
// Konfigurasi koneksi database (PDO)
$DB_HOST='127.0.0.1'; // Host MySQL
$DB_PORT='3306'; // Port MySQL
$DB_NAME='praktikum_db'; // Nama database
$DB_USER='root'; // Username DB
$DB_PASS=''; // Password DB
$dsn="mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4"; // Susun DSN
$options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]; // Opsi PDO
try{ $pdo=new PDO($dsn,$DB_USER,$DB_PASS,$options); }catch(Throwable $e){ die('Koneksi DB gagal: '.$e->getMessage()); } // Buat koneksi atau gagal
