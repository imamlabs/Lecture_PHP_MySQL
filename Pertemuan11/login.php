<?php // Tag pembuka PHP
// Pertemuan 11 - Login verifikasi hash
session_start(); // Mulai session
require_once __DIR__ . '/../config/config.php'; // Koneksi PDO
$ERR=''; // Pesan error
if($_SERVER['REQUEST_METHOD']==='POST'){ // Jika submit
  $u=trim($_POST['u']??''); // Ambil user
  $p=trim($_POST['p']??''); // Ambil pass
  $st=$pdo->prepare('SELECT * FROM users WHERE username=?'); // Query user
  $st->execute([$u]); // Eksekusi
  $row=$st->fetch(); // Ambil
  if($row && password_verify($p, $row['password_hash'])){ // Verifikasi hash
    $_SESSION['uid']=$row['id']; $_SESSION['uname']=$row['username']; $_SESSION['role']=$row['role']; // Set session
    header('Location: dashboard.php'); exit; // Redirect
  } else { $ERR='Login gagal'; } // Jika gagal
} // Tutup if
?><!doctype html><html><head><meta charset="utf-8"><title>Login</title></head><body> <!-- HTML -->
<h1>Login</h1> <!-- Judul -->
<?php if($ERR): ?><p style="color:red"><?= htmlspecialchars($ERR) ?></p><?php endif; ?> <!-- Error -->
<form method="post"> <!-- Form -->
<label>User: <input name="u"></label><br> <!-- User -->
<label>Pass: <input name="p" type="password"></label><br> <!-- Pass -->
<button type="submit">Masuk</button> <!-- Tombol -->
</form> <!-- Tutup form -->
</body></html> <!-- Tutup dok -->
