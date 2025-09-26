<?php // Tag pembuka PHP
// Pertemuan 11 - Logout
session_start(); // Mulai session
session_unset(); // Bersihkan session
session_destroy(); // Hancurkan session
header('Location: login.php'); // Kembali ke login
exit; // Selesai
