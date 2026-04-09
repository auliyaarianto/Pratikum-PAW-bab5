<?php
// Menggunakan file_put_contents() untuk membuat dan menulis file baru
$file = "catatan.txt";
$data = "Ini adalah data baru yang ditulis menggunakan file_put_contents.\n";
file_put_contents($file, $data);
echo "File catatan.txt berhasil dibuat dan ditulis!";
?>