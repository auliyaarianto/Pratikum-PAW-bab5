<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dan mencegah kerentanan XSS
    $nama = htmlspecialchars($_POST["nama"]);
    $nim = htmlspecialchars($_POST["nim"]);
    $email = htmlspecialchars($_POST["email"]);

    // Menyusun format data
    $data = "Nama: " . $nama . ", NIM: " . $nim . ", Email: " . $email . "\n";
    $filename = "data_mahasiswa.txt";

    // Membuka file untuk ditambahkan (append)
    $file = fopen($filename, "a");
    if ($file) {
        fwrite($file, $data);
        fclose($file);
        echo "Data atas nama <b>$nama</b> berhasil disimpan ke $filename!";
    } else {
        echo "Terjadi kesalahan saat menyimpan data.";
    }
} else {
    echo "Akses tidak diizinkan.";
}
?>