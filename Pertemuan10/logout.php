<?php // Tag pembuka PHP
// Pertemuan 10 - Logout
session_start(); // Mulai session
session_unset(); // Hapus semua data session
session_destroy(); // Hancurkan session
setcookie('remember', '', time()-3600, '/'); // Hapus cookie remember
header('Location: login.php'); // Kembali ke login
exit; // Selesai
