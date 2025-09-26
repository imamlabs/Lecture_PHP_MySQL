<?php // Tag pembuka PHP
// Pertemuan 11 - Guard helper
session_start(); // Mulai session
function require_login(){ // Fungsi cek login
  if(empty($_SESSION['uid'])){ header('Location: login.php'); exit; } // Jika belum login, redirect
} // Tutup fungsi
function require_admin(){ // Fungsi cek admin
  if(($_SESSION['role'] ?? '')!=='admin'){ http_response_code(403); die('Forbidden'); } // Tolak jika bukan admin
} // Tutup fungsi
