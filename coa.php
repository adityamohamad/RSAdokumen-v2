<?php

require 'vendor/autoload.php'; // Pastikan Composer autoload terinklusi

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

// Memastikan bahwa GMP extension terpasang dan aktif
if (!extension_loaded('gmp')) {
    die('GMP extension is not available.');
}

// Atur batas waktu eksekusi skrip
ini_set('max_execution_time', 120);

// Fungsi untuk menghitung GCD
function gcd($a, $b) {
    while ($b != 0) {
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }
    return $a;
}

// Fungsi untuk menghitung invers modulo
function modInverse($a, $m) {
    $m0 = $m;
    $x0 = 0;
    $x1 = 1;

    if ($m == 1) return 0;

    while ($a > 1) {
        $q = intdiv($a, $m);
        $t = $m;

        $m = $a % $m;
        $a = $t;
        $t = $x0;

        $x0 = $x1 - $q * $x0;
        $x1 = $t;
    }

    if ($x1 < 0) $x1 += $m0;

    return $x1;
}

// Fungsi untuk mengonversi string menjadi bilangan besar GMP
function strToBigInteger($str) {
    // Encode string ke base64
    $base64 = base64_encode($str);
    // Konversi base64 ke bilangan besar GMP
    return gmp_init(bin2hex(base64_decode($base64)), 16);
}

// Fungsi untuk mengonversi bilangan besar GMP menjadi string
function bigIntegerToStr($num) {
    // Konversi dari bilangan besar GMP ke hexadecimal
    $hex = gmp_strval($num, 16);
    // Pad hexadecimal string untuk memastikan panjangnya genap
    $hex = str_pad($hex, (strlen($hex) + 1) & ~1, '0', STR_PAD_LEFT);
    // Konversi hexadecimal ke binary
    return base64_encode(hex2bin($hex));
}

// Simulasi serangan Ciphertext-Only
function ciphertextOnlyAttack($ciphertext, $publicKey, $startTime, $maxExecutionTime) {
    $n = $publicKey['n'];

    // Array karakter yang akan dicoba (0-9, a-z, A-Z, simbol dasar)
    $characters = array_merge(range('0', '9'), range('a', 'z'), range('A', 'Z'), str_split('!@#$%^&*()_+-=[]{}|;:,.<>?'));

    for ($m = 0; $m < 100000; $m++) { // Hardcoded maxAttempts = 500
        foreach ($characters as $char) {
            // Periksa apakah waktu eksekusi hampir habis
            if ((microtime(true) - $startTime) >= $maxExecutionTime - 1) {
                // Waktu hampir habis, hentikan proses
                return ['message' => null, 'status' => 'Gagal', 'time' => microtime(true) - $startTime, 'incomplete' => true];
            }

            // Convert the character to a string
            $testMessage = bigIntegerToStr(gmp_init(ord($char))); // Menggunakan ord() untuk mendapatkan nilai ASCII

            // Encrypt the test message
            $testCiphertext = gmp_strval(gmp_powm(strToBigInteger($testMessage), $publicKey['e'], $n));
            
            // Pad testCiphertext to ensure even length
            $testCiphertext = str_pad($testCiphertext, strlen($ciphertext), '0', STR_PAD_LEFT);
            
            // Ensure hexadecimal string has even length
            $testCiphertextHex = str_pad($testCiphertext, strlen($testCiphertext) + (strlen($testCiphertext) % 2), '0', STR_PAD_LEFT);
            
            // Encode testCiphertext to base64 format for comparison
            $testCiphertext = base64_encode(hex2bin($testCiphertextHex));
            
            if ($testCiphertext === $ciphertext) {
                return ['message' => $testMessage, 'status' => 'Berhasil', 'time' => microtime(true) - $startTime];
            }
        }
    }
    
    return ['message' => null, 'status' => 'Gagal', 'time' => microtime(true) - $startTime];
}

// Fungsi untuk membaca ciphertext dari dokumen Excel
function getCiphertextsFromExcel($filePath) {
    $spreadsheet = IOFactory::load($filePath);
    $sheet = $spreadsheet->getActiveSheet();
    $highestRow = $sheet->getHighestRow();
    $highestColumn = $sheet->getHighestColumn();
    
    $ciphertexts = [];
    
    for ($row = 1; $row <= $highestRow; $row++) {
        for ($col = 'A'; $col <= $highestColumn; $col++) {
            $cellValue = $sheet->getCell($col . $row)->getValue();
            if (is_string($cellValue)) {
                $ciphertexts[] = preg_replace('/\s+/', '', $cellValue); // Bersihkan ciphertext
            }
        }
    }
    
    return $ciphertexts;
}

// Fungsi untuk mengonversi detik ke format yang lebih mudah dibaca
function formatTime($seconds) {
    return number_format($seconds, 6) . ' detik';
}

// Fungsi untuk memperkirakan total waktu
function estimateTotalTime($elapsedTime, $ciphertextsProcessed, $totalCiphertexts) {
    if ($ciphertextsProcessed > 0) {
        $averageTimePerCiphertext = $elapsedTime / $ciphertextsProcessed;
        $remainingCiphertexts = $totalCiphertexts - $ciphertextsProcessed;
        $estimatedRemainingTime = $remainingCiphertexts * $averageTimePerCiphertext;
        return formatTime($estimatedRemainingTime);
    }
    return 'Tidak dapat diperkirakan';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file']) && isset($_POST['n']) && isset($_POST['e'])) {
    $file = $_FILES['file']['tmp_name'];
    $ciphertexts = getCiphertextsFromExcel($file);

    $publicKey = [
        'e' => (int)$_POST['e'],
        'n' => (int)$_POST['n']
    ];

    $overallStartTime = microtime(true);
    $maxExecutionTime = ini_get('max_execution_time');

    $statusKeseluruhan = 'Plaintext tidak ditemukan';
    $ciphertextsProcessed = 0;

    foreach ($ciphertexts as $ciphertext) {
        // Mencoba serangan Ciphertext-Only
        $result = ciphertextOnlyAttack($ciphertext, $publicKey, $overallStartTime, $maxExecutionTime);
        $ciphertextsProcessed++;
        if ($result['status'] === 'Berhasil') {
            $statusKeseluruhan = 'Berhasil';
            break;
        }

        // Jika waktu hampir habis, tampilkan hasil yang sudah ada
        if (isset($result['incomplete']) && $result['incomplete']) {
            $overallEndTime = microtime(true);
            $overallTimeTaken = $overallEndTime - $overallStartTime;
            $estimatedTotalTime = estimateTotalTime($overallTimeTaken, $ciphertextsProcessed, count($ciphertexts));
            die('Waktu eksekusi maksimum terlampaui. Waktu yang telah digunakan: ' . formatTime($overallTimeTaken) . '. Perkiraan waktu total: ' . $estimatedTotalTime);
        }
    }

    $overallEndTime = microtime(true);
    $overallTimeTaken = $overallEndTime - $overallStartTime;
    $estimatedTotalTime = estimateTotalTime($overallTimeTaken, $ciphertextsProcessed, count($ciphertexts));

    // Tampilkan hasil
    echo 'Status keseluruhan: ' . $statusKeseluruhan . '<br>';
    echo 'Waktu yang telah digunakan: ' . formatTime($overallTimeTaken) . '<br>';
    echo 'Perkiraan waktu total: ' . $estimatedTotalTime . '<br>';
}
?>



<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Ciphertext-Only</title>
  </head>
  <body>

  <div class="container mt-4">
    <h1>Upload Excel File for Ciphertext Attack</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="n" class="form-label">Nilai n:</label>
            <input type="number" class="form-control" name="n" id="n" required>
        </div>
        <div class="mb-3">
            <label for="e" class="form-label">Nilai e:</label>
            <input type="number" class="form-control" name="e" id="e" required>
        </div>
        <div class="mb-3">
            <label for="file" class="form-label">Pilih file Excel:</label>
            <input type="file" class="form-control" name="file" id="file" accept=".xlsx, .xls" required>
        </div>
        <button type="submit" class="btn btn-primary">Unggah dan Uji</button>
    </form>

    <br>

    <?php
    echo "Hasil serangan Ciphertext-Only: $statusKeseluruhan<br>";

    echo "Waktu total yang dibutuhkan: " . formatTime($overallTimeTaken) . "<br>";
    ?>

  </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>
