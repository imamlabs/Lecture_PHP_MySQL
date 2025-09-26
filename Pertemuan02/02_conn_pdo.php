<?php // Tag pembuka PHP
// Koneksi menggunakan PDO
$dsn='mysql:host=127.0.0.1;port=3306;dbname=praktikum_db;charset=utf8mb4'; // DSN
$user='root'; $pass=''; // Kredensial
try{ $pdo=new PDO($dsn,$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); echo 'Koneksi PDO OK'; }catch(Throwable $e){ die('Gagal konek PDO: '.$e->getMessage()); } // Coba koneksi
