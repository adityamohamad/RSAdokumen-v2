<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Atur batas waktu eksekusi skrip dalam detik
$timeLimit = 1000; // dalam detik (bisa diubah sesuai kebutuhan)
ini_set('max_execution_time', $timeLimit); // Set batas waktu eksekusi

// Variabel global untuk menyimpan hasil proses parsial
global $partialResult;
$partialResult = [
    'plaintext' => '',
    'totalExecutionTime' => 0,
    'processedCells' => 0,
];

// Fungsi untuk menampilkan hasil parsial saat timeout
function shutdownHandler() {
    global $partialResult;
    
    // Cek apakah proses dihentikan karena timeout
    if ($error = error_get_last()) {
        if ($error['type'] === E_ERROR) {
            echo "<div class='result'>";
            echo "<h2>Partial Results (Timeout):</h2>";
            echo "<p><strong>Full Plaintext:</strong> " . htmlspecialchars($partialResult['plaintext']) . "</p>";
            echo "<p><strong>Total Execution Time:</strong> " . number_format($partialResult['totalExecutionTime'] / 1000, 2) . " seconds</p>"; // Ubah dari ms ke detik
            echo "<p><strong>Processed Cells:</strong> " . $partialResult['processedCells'] . "</p>";
            echo "<p class='warning'><strong>Warning:</strong> Execution stopped due to time limit. Partial results are displayed.</p>";
            echo "</div>";
        }
    }
}
register_shutdown_function('shutdownHandler');

function modPow($base, $exponent, $modulus) {
    $result = 1;
    while ($exponent > 0) {
        if ($exponent & 1) {
            $result = ($result * $base) % $modulus;
        }
        $base = ($base * $base) % $modulus;
        $exponent >>= 1;
    }
    return $result;
}

function decodeMessage($encoded) {
    $decoded = '';
    for ($i = 0; $i < strlen($encoded); $i += 3) {
        $decoded .= chr(intval(substr($encoded, $i, 3)));
    }
    return $decoded;
}

function ciphertextOnlyAttack($ciphertext, $n, $e, $maxAttempts = 1000000) {
    $ciphertextBlocks = explode(' ', $ciphertext);
    $decrypted = '';
    
    foreach ($ciphertextBlocks as $block) {
        $found = false;
        for ($m = 0; $m < $maxAttempts; $m++) {
            if (modPow($m, $e, $n) == intval($block)) {
                $decrypted .= str_pad($m, 3, '0', STR_PAD_LEFT);
                $found = true;
                break;
            }
        }
        if (!$found) return null;
    }
    
    return decodeMessage($decrypted);
}

function processExcelFile($filePath, $n, $e, $timeLimit) {
    global $partialResult;

    $spreadsheet = IOFactory::load($filePath);
    $worksheet = $spreadsheet->getActiveSheet();
    $highestRow = $worksheet->getHighestRow();
    $highestColumn = $worksheet->getHighestColumn();

    $fullPlaintext = '';
    $totalExecutionTime = 0;
    $processedCells = 0;
    $startScriptTime = microtime(true); // Mulai hitung waktu skrip

    for ($col = 'A'; $col <= $highestColumn; $col++) {
        for ($row = 1; $row <= $highestRow; $row++) {
            $ciphertext = $worksheet->getCell($col . $row)->getValue();
            if (empty($ciphertext)) continue;

            // Hitung waktu yang sudah digunakan
            $currentScriptTime = microtime(true);
            $elapsedTime = $currentScriptTime - $startScriptTime;
            
            // Jika waktu eksekusi melebihi batas, simpan hasil parsial
            if ($elapsedTime >= $timeLimit) {
                $partialResult['plaintext'] = trim($fullPlaintext);
                $partialResult['totalExecutionTime'] = $totalExecutionTime;
                $partialResult['processedCells'] = $processedCells;
                return $partialResult; // Kembalikan hasil parsial
            }

            $startTime = microtime(true);
            $plaintext = ciphertextOnlyAttack($ciphertext, $n, $e);
            $endTime = microtime(true);
            $executionTime = ($endTime - $startTime) * 1000;
            
            $totalExecutionTime += $executionTime;
            $processedCells++;

            if ($plaintext !== null) {
                $fullPlaintext .= $plaintext . ' ';
            }

            // Simpan hasil parsial setiap iterasi
            $partialResult['plaintext'] = trim($fullPlaintext);
            $partialResult['totalExecutionTime'] = $totalExecutionTime;
            $partialResult['processedCells'] = $processedCells;
        }
    }

    return [
        'plaintext' => trim($fullPlaintext),
        'totalExecutionTime' => $totalExecutionTime,
        'processedCells' => $processedCells,
        'stopped' => false // Menandakan proses selesai tanpa dihentikan
    ];
}

$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = intval($_POST['n']);
    $e = intval($_POST['e']);
    $timeLimit = 1000; // Batasi waktu eksekusi sesuai keperluan (contoh: 120 detik)

    if (isset($_FILES['excelFile']) && $_FILES['excelFile']['error'] == UPLOAD_ERR_OK) {
        $filePath = $_FILES['excelFile']['tmp_name'];
        $result = processExcelFile($filePath, $n, $e, $timeLimit);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSA Ciphertext-Only Attack on Excel File</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        form { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 8px; margin-bottom: 10px; }
        input[type="submit"] { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: #45a049; }
        .result { background-color: #f2f2f2; padding: 15px; border-radius: 5px; }
        .warning { color: red; }
    </style>
</head>
<body>
    <h1>RSA Ciphertext-Only Attack on Excel File</h1>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data">
        <label for="n">n (public key modulus):</label>
        <input type="number" id="n" name="n" required>
        
        <label for="e">e (public exponent):</label>
        <input type="number" id="e" name="e" required>
        
        <label for="excelFile">Excel File:</label>
        <input type="file" id="excelFile" name="excelFile" required accept=".xlsx,.xls">
        
        <input type="submit" value="Process Excel File">
    </form>

    <?php
    if ($result !== null) {
        echo "<div class='result'>";
        echo "<h2>Results:</h2>";
        echo "<p><strong>Full Plaintext:</strong> " . htmlspecialchars($result['plaintext']) . "</p>";
        echo "<p><strong>Total Execution Time:</strong> " . number_format($result['totalExecutionTime'] / 1000, 2) . " seconds</p>"; // Mengubah dari ms ke detik
        echo "<p><strong>Processed Cells:</strong> " . $result['processedCells'] . "</p>";

        // Tampilkan pesan jika proses dihentikan karena melebihi batas waktu
        if ($result['stopped']) {
            echo "<p class='warning'><strong>Warning:</strong> Execution stopped due to time limit. Partial results are displayed.</p>";
        }

        echo "</div>";
    }
    ?>
</body>
</html>
