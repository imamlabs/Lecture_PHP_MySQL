<?php // Tag pembuka PHP
// Hapus via POST + CSRF sederhana
session_start(); // Mulai session
require_once __DIR__.'/../config/config.php'; // Koneksi
if($_SERVER['REQUEST_METHOD']==='GET'){ $id=(int)($_GET['id']??0); if($id<=0){ die('ID tidak valid'); } $_SESSION['csrf']=bin2hex(random_bytes(16)); echo '<h3>Konfirmasi Hapus</h3>'; echo '<form method="post">'; echo '<input type="hidden" name="id" value="'.htmlspecialchars($id).'">'; echo '<input type="hidden" name="csrf" value="'.htmlspecialchars($_SESSION['csrf']).'">'; echo '<button type="submit">Hapus</button>'; echo '</form>'; exit; } if($_SERVER['REQUEST_METHOD']==='POST'){ $id=(int)($_POST['id']??0); $csrf=$_POST['csrf']??''; if(!isset($_SESSION['csrf'])||!hash_equals($_SESSION['csrf'],$csrf)){ die('CSRF token tidak valid'); } $st=$pdo->prepare('DELETE FROM students WHERE id=?'); $st->execute([$id]); unset($_SESSION['csrf']); echo 'Data terhapus. <a href="../Pertemuan04/01_list_students.php">Kembali</a>'; }
