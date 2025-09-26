<?php // Tag pembuka PHP
// UAS - Logout
session_start(); // Mulai session
session_unset(); session_destroy(); // Hapus session
header('Location: login.php'); // Kembali ke login
exit; // Selesai
