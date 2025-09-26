<?php // Tag pembuka PHP
// UAS - Login
session_start(); // Mulai session
require_once __DIR__.'/config.php'; // Koneksi
$ERR=''; // Pesan error
if($_SERVER['REQUEST_METHOD']==='POST'){ // Jika submit
  $u=trim($_POST['u']??''); $p=trim($_POST['p']??''); // Ambil kredensial
  $st=$pdo->prepare('SELECT * FROM users WHERE username=?'); $st->execute([$u]); $row=$st->fetch(); // Ambil user
  if($row && password_verify($p,$row['password_hash'])){ $_SESSION['uid']=$row['id']; $_SESSION['uname']=$row['username']; $_SESSION['role']=$row['role']; header('Location: dashboard.php'); exit; } // Sukses
  else { $ERR='Login gagal'; } // Gagal
} // Tutup if
?><!doctype html><html><head><meta charset="utf-8"><title>Login</title></head><body> <!-- HTML -->
<h1>Login</h1> <!-- Judul -->
<?php if($ERR): ?><p style="color:red"><?= htmlspecialchars($ERR) ?></p><?php endif; ?> <!-- Error -->
<form method="post"> <!-- Form -->
<label>User: <input name="u"></label><br> <!-- User -->
<label>Pass: <input type="password" name="p"></label><br> <!-- Pass -->
<button type="submit">Masuk</button> <!-- Tombol -->
</form> <!-- Tutup form -->
</body></html> <!-- Tutup HTML -->
