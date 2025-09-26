<?php // Tag pembuka PHP
// Pertemuan 11 - Registrasi user (hash password)
require_once __DIR__ . '/../config/config.php'; // Koneksi PDO
$MSG=''; // Pesan status
if($_SERVER['REQUEST_METHOD']==='POST'){ // Jika submit
  $u=trim($_POST['u']??''); // Username
  $p=trim($_POST['p']??''); // Password
  if($u===''||$p===''){ $MSG='Semua field wajib diisi'; } // Validasi
  else{ $hash=password_hash($p, PASSWORD_DEFAULT); // Buat hash
        $st=$pdo->prepare('INSERT INTO users (username,password_hash,role) VALUES (?,?,?)'); // Siapkan insert
        $st->execute([$u,$hash,'user']); // Eksekusi (default user)
        $MSG='Registrasi berhasil'; } // Pesan sukses
} // Tutup if
?><!doctype html><html><head><meta charset="utf-8"><title>Register</title></head><body> <!-- HTML -->
<h1>Register</h1> <!-- Judul -->
<?php if($MSG): ?><p><?= htmlspecialchars($MSG) ?></p><?php endif; ?> <!-- Pesan -->
<form method="post"> <!-- Form -->
<label>User: <input name="u"></label><br> <!-- Username -->
<label>Pass: <input name="p" type="password"></label><br> <!-- Password -->
<button type="submit">Daftar</button> <!-- Tombol -->
</form> <!-- Tutup form -->
</body></html> <!-- Tutup dok -->
