<?php // Tag pembuka PHP
// Form entri baru
echo '<h1>Tulis Entri Buku Tamu</h1>'; echo '<form method="post" action="store.php">'; echo '<label>Nama: <input name="nama"></label><br>'; echo '<label>Pesan:<br><textarea name="pesan" rows="4" cols="40"></textarea></label><br>'; echo '<button type="submit">Simpan</button>'; echo '</form>'; echo '<p><a href="index.php">Kembali</a></p>';
