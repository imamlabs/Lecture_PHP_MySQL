<?php // Tag pembuka PHP
// Form insert + proses
require_once __DIR__.'/../config/config.php'; // Koneksi PDO
if($_SERVER['REQUEST_METHOD']==='POST'){ // Jika submit
  $nim=trim($_POST['nim']??''); // Ambil NIM
  $nama=trim($_POST['nama']??''); // Ambil Nama
  $jurusan=trim($_POST['jurusan']??''); // Ambil Jurusan
  if($nim===''||$nama===''||$jurusan===''){ echo 'Semua field wajib diisi'; } // Validasi kosong
  else{ $st=$pdo->prepare('INSERT INTO students (nim,nama,jurusan) VALUES (?,?,?)'); $st->execute([$nim,$nama,$jurusan]); echo 'Data tersimpan!'; } // Insert data
} // Tutup if POST
?> 
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Insert Mahasiswa</title></head>
<body>
<h1>Tambah Mahasiswa</h1>
<form method="post">
<label>NIM: <input name="nim"></label><br>
<label>Nama: <input name="nama"></label><br>
<label>Jurusan: <input name="jurusan"></label><br>
<button type="submit">Simpan</button>
</form>
</body>
</html>
