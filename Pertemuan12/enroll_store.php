<?php // Tag pembuka PHP
// Pertemuan 12 - Simpan KRS
require_once __DIR__ . '/../config/config.php'; // Koneksi
$student_id = (int)($_POST['student_id'] ?? 0); // Ambil student_id
$course_id  = (int)($_POST['course_id'] ?? 0); // Ambil course_id
if ($student_id>0 && $course_id>0) { // Validasi
  $st = $pdo->prepare('INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)'); // Siapkan insert
  $st->execute([$student_id, $course_id]); // Eksekusi
} // Tutup if
header('Location: enroll_list.php'); // Kembali ke list
exit; // Selesai
