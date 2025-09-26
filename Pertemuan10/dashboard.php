<?php // Tag pembuka PHP
// Pertemuan 10 - Dashboard (butuh session login)
session_start(); // Mulai session
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; } // Guard jika belum login
echo '<h1>Dashboard</h1>'; // Judul
echo '<p>Halo, '.htmlspecialchars($_SESSION['user']).'</p>'; // Sapa user
echo '<p><a href="logout.php">Logout</a></p>'; // Link logout
