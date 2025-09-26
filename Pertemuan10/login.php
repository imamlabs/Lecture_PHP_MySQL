<?php // Tag pembuka PHP
// Pertemuan 10 - Login sederhana (session)
session_start(); // Mulai session
require_once __DIR__ . '/../config/config.php'; // Koneksi PDO (opsional, contoh tanpa DB)
$ERROR = ''; // Inisialisasi pesan error
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Jika form disubmit
  $user = trim($_POST['user'] ?? ''); // Ambil user
  $pass = trim($_POST['pass'] ?? ''); // Ambil pass
  if ($user === 'admin' && $pass === 'admin') { // Autentikasi hardcoded demo
    $_SESSION['user'] = $user; // Simpan user ke session
    setcookie('remember', $user, time()+3600, '/'); // Simpan cookie remember 1 jam
    header('Location: dashboard.php'); // Arahkan ke dashboard
    exit; // Hentikan eksekusi
  } else { // Jika gagal
    $ERROR = 'Login salah'; // Set pesan error
  } // Tutup else
} // Tutup if POST
?><!doctype html> <!-- HTML -->
<html><head><meta charset="utf-8"><title>Login</title></head> <!-- Head -->
<body> <!-- Body -->
<h1>Login</h1> <!-- Judul -->
<?php if ($ERROR): ?><p style="color:red"><?= htmlspecialchars($ERROR) ?></p><?php endif; ?> <!-- Tampilkan error bila ada -->
<form method="post"> <!-- Form POST -->
  <label>User: <input name="user"></label><br> <!-- Input user -->
  <label>Pass: <input name="pass" type="password"></label><br> <!-- Input pass -->
  <button type="submit">Masuk</button> <!-- Tombol -->
</form> <!-- Tutup form -->
</body></html> <!-- Tutup HTML -->
