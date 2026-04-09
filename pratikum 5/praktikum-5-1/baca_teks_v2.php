<?php
// Menggunakan fgets() untuk membaca file baris per baris
$file = fopen("data.txt", "r");
echo "<b>Hasil baca_teks_v2.php:</b><br>";
if ($file) {
    while (($line = fgets($file)) !== false) {
        echo $line . "<br>";
    }
    fclose($file);
} else {
    echo "Gagal membuka file.";
}
?>