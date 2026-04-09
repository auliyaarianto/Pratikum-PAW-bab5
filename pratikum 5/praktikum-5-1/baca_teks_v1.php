<?php
// Menggunakan file_get_contents() untuk membaca keseluruhan file
$file = "data.txt";
echo "<b>Hasil baca_teks_v1.php:</b><br>";
echo nl2br(file_get_contents($file));
?>