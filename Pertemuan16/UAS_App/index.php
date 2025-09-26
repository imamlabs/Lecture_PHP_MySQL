<?php // Tag pembuka PHP
// UAS - Redirect ke login atau dashboard
session_start(); // Mulai session
if (!empty($_SESSION['uid'])) { header('Location: dashboard.php'); } else { header('Location: login.php'); } // Arahkan
exit; // Selesai
