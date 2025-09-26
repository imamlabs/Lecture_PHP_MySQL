<?php // Tag pembuka PHP
// UAS - Dashboard
require_once __DIR__.'/guard.php'; // Guard
require_login(); // Wajib login
echo '<h1>Dashboard</h1>'; // Judul
echo '<p>Halo, '.htmlspecialchars($_SESSION['uname']).' ('.htmlspecialchars($_SESSION['role']).')</p>'; // Sapa
echo '<p><a href="students/index.php">Kelola Mahasiswa</a> | <a href="logout.php">Logout</a></p>'; // Link
