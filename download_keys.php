<?php
// Ambil kunci publik dan privat dari query string
$public_key = isset($_GET['public_key']) ? $_GET['public_key'] : '';
$private_key = isset($_GET['private_key']) ? $_GET['private_key'] : '';

// Buat konten teks yang akan disimpan dalam file
$content = "Public Key (n, e):\n" . $public_key . "\n\nPrivate Key (n, d):\n" . $private_key;

// Header untuk memberi tahu browser bahwa ini adalah file teks yang akan diunduh
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="keys.txt"');

// Keluarkan konten ke output
echo $content;
?>
