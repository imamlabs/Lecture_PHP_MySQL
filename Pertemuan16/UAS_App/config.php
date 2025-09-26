<?php // Tag pembuka PHP
// UAS - Koneksi DB (gunakan setting sama dgn praktikum)
$DB_HOST='127.0.0.1'; $DB_PORT='3306'; $DB_NAME='praktikum_db'; $DB_USER='root'; $DB_PASS=''; // Parameter koneksi
$dsn="mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4"; // DSN
$options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]; // Opsi
$pdo=new PDO($dsn,$DB_USER,$DB_PASS,$options); // Buat PDO
