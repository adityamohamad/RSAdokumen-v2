<?php
// Verifikasi apakah ada parameter id yang dikirimkan melalui URL
if (isset($_GET['id'])) {
    // Ambil id dokumen dari URL
    $id_dokumen = $_GET['id'];

    // Koneksi ke database
    $servername = "localhost"; // Ganti dengan nama server Anda
    $username = "root"; // Ganti dengan username database Anda
    $password = ""; // Ganti dengan password database Anda
    $dbname = "elencrypt"; // Ganti dengan nama database Anda

    // Buat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Periksa koneksi
    if ($conn->connect_error) {
        die("Koneksi ke database gagal: " . $conn->connect_error);
    }

    // Query SQL untuk mendapatkan lokasi file dokumen dari database
    $sql = "SELECT dokumen FROM decrypted WHERE id_dekripsi = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_dokumen);
    $stmt->execute();
    $result = $stmt->get_result();

    // Periksa apakah ada hasil yang ditemukan
    if ($result->num_rows > 0) {
        // Ambil lokasi file dokumen
        $row = $result->fetch_assoc();
        $file_name = $row['dokumen'];

        // Tentukan path lengkap file
        $file_path = 'D:/xampp/htdocs/RSAdokumen v2/dekripsi/' . $file_name;

        // Periksa apakah file benar-benar ada
        if (file_exists($file_path)) {
            // Set header untuk pengunduhan file
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file_path));

            // Baca file dan kirimkan kontennya ke output
            readfile($file_path);

            // Setelah proses download selesai
            $updateSql = "UPDATE decrypted SET is_new = 0 WHERE id_dekripsi = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("s", $id_dokumen);
            $updateStmt->execute();
            $updateStmt->close();
            exit;
        } else {
            echo "File tidak ditemukan.";
        }
    } else {
        // Jika tidak ada dokumen dengan id yang diberikan
        echo "Dokumen tidak ditemukan.";
    }

    // Tutup koneksi dan statement
    $stmt->close();
    $conn->close();
} else {
    // Jika tidak ada parameter id yang diberikan
    echo "Parameter id tidak ditemukan.";
}
