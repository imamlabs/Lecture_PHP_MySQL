<?php // Tag pembuka PHP
// Pertemuan 11 - Halaman khusus admin
require_once __DIR__.'/guard.php'; // Import guard
require_login(); // Cek login
require_admin(); // Cek role admin
echo '<h2>Admin Area</h2>'; // Judul
echo '<p>Hanya admin yang bisa melihat ini.</p>'; // Isi
