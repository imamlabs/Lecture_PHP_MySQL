<?php // Tag pembuka PHP
// Pertemuan 11 - Dashboard dengan role
require_once __DIR__.'/guard.php'; // Import guard
require_login(); // Wajib login
echo '<h1>Dashboard</h1>'; // Judul
echo '<p>Halo, '.htmlspecialchars($_SESSION['uname']).' ('.htmlspecialchars($_SESSION['role']).')</p>'; // Info user
echo '<p><a href="admin_only.php">Halaman Admin</a> | <a href="logout.php">Logout</a></p>'; // Link
