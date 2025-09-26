<?php // Tag pembuka PHP
// Pertemuan 9 - Proteksi SQL Injection dengan prepared statement
require_once __DIR__ . '/../config/config.php'; // Koneksi PDO
$username = $_POST['username'] ?? ''; // Ambil username (contoh)
$st = $pdo->prepare('SELECT * FROM students WHERE nim = ?'); // Query parameterized
$st->execute([$username]); // Binding aman mencegah injection
$row = $st->fetch(); // Ambil satu hasil
echo $row ? 'Ditemukan' : 'Tidak ditemukan'; // Tampilkan status
