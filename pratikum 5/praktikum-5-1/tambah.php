<?php
// Menggunakan fwrite() dengan mode 'a' (append) untuk menambahkan isi
$file = fopen("catatan.txt", "a");
$dataTambahan = "Ini adalah data tambahan yang di-append menggunakan fwrite.\n";
if ($file) {
    fwrite($file, $dataTambahan);
    fclose($file);
    echo "Data berhasil ditambahkan ke catatan.txt!";
} else {
    echo "Gagal membuka file untuk ditambahkan.";
}
?>