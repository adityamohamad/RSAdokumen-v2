<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
// Lakukan operasi enkripsi di sini
require 'assets/vendor/autoload.php'; // Menggunakan autoloader untuk memuat dependensi PHP seperti PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory; // Menggunakan alias untuk IOFactory dari PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Cell\Coordinate; // Menggunakan alias untuk class Coordinate dari PhpSpreadsheet

// Ambil data yang dikirim dari formulir
$uploadedFile = isset($_FILES['uploadedFile']) ? $_FILES['uploadedFile'] : null; // File yang diunggah
$n = isset($_POST['n']) ? $_POST['n'] : null; // Nilai n (bagian dari kunci publik)
$e = isset($_POST['e']) ? $_POST['e'] : null; // Nilai e (bagian dari kunci publik)
$tujuan = isset($_POST['tujuan']) ? $_POST['tujuan'] : null; // Email tujuan pengiriman hasil enkripsi
$subjek = isset($_POST['subjek']) ? $_POST['subjek'] : null; // Subjek email
$pesan = isset($_POST['pesan']) ? $_POST['pesan'] : null; // Pesan email

// Set zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Koneksi ke database
$servername = "localhost"; // Nama server database
$username = "root"; // Username database
$password = ""; // Password database
$dbname = "elencrypt"; // Nama database

// Buat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi ke database
if ($conn->connect_error) { // if ini digunakan untuk meriksa apakah terjadi kesalahan pada koneksi ke database 
    die("Koneksi ke database gagal: " . $conn->connect_error); // Tampilkan pesan jika koneksi gagal
}

// Fungsi untuk menghitung eksponen modular (m^e mod n)
function modExp($base, $exp, $mod)
{
    $result = gmp_init(1); // Inisialisasi hasil dengan nilai 1
    $base = gmp_mod($base, $mod); // Hitung base mod n
    while (gmp_cmp($exp, gmp_init(0)) > 0) { // melakukan perulangan selama exponent lebih besar dari 0
        if (gmp_testbit($exp, 0)) { // if ini untuk memeriksa Jika bit terkecil dari exp adalah 1 
            $result = gmp_mod(gmp_mul($result, $base), $mod); // Kalikan hasil dengan base dan hitung mod n
        }
        $exp = gmp_div_q($exp, gmp_init(2)); // Bagi exponent dengan 2
        $base = gmp_mod(gmp_mul($base, $base), $mod); // Hitung base kuadrat mod n
    }
    return $result; // Kembalikan hasil akhir
}

// Variabel untuk menyimpan timestamp sebelum dan setelah enkripsi
$start_time = microtime(true); // Catat waktu mulai enkripsi
$end_time = 0; // Inisialisasi waktu akhir enkripsi

// Proses enkripsi jika ada file yang diunggah
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['uploadedFile'])) { // if ini digunakan untuk memeriksa skrip hanya berjalan jika formulir terisi
    $uploadedFile = $_FILES['uploadedFile']; // Simpan file yang diunggah
    $filePath = $uploadedFile['tmp_name']; // Dapatkan path sementara file yang diunggah

    // Baca teks dari dokumen yang diunggah
    if ($uploadedFile['type'] == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') { // if ini digunakan untuk memeriksa dokumen yang dikirim sesuai dengan format
        $spreadsheet = SpreadsheetIOFactory::load($filePath); // Baca file Excel // objek dari kelas phpspredseet 

        // Validasi nilai e dan n
        try {
            $e = gmp_init($_POST['e']); // Konversi nilai e menjadi bilangan GMP
            $n = gmp_init($_POST['n']); // Konversi nilai n menjadi bilangan GMP
        } catch (ValueError $ex) {
            // Set pesan error jika nilai e atau n tidak valid
            $error_message = "Nilai e atau n tidak valid.";
            echo "<script>alert('$error_message')</script>";
            echo "<meta http-equiv='refresh' content='0; url=enkripsiRSA.php'>";
            exit(); // Keluar dari skrip jika e atau n tidak valid
        }

        // Enkripsi teks pada setiap lembar kerja
        foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
            $highestRow = $worksheet->getHighestRow(); // Dapatkan nomor baris tertinggi
            $highestColumn = Coordinate::columnIndexFromString($worksheet->getHighestColumn()); // Dapatkan nomor kolom tertinggi

            // ietrasi Enkripsi teks pada setiap kolom
            for ($colIndex = 1; $colIndex <= $highestColumn; $colIndex++) {
                // iterasi Kumpulkan teks dari kolom saat ini yang akan dienkripsi
                for ($row = 1; $row <= $highestRow; $row++) {
                    $cellValue = $worksheet->getCell(Coordinate::stringFromColumnIndex($colIndex) . $row)->getValue(); // Ambil nilai sel saat ini
                    $encryptedCell = ''; // Menyimpan ciphertext untuk sel saat ini

                    // Cek apakah nilai dalam sel merupakan bilangan bulat
                    if (is_numeric($cellValue) && floor($cellValue) == $cellValue) {
                        // Jika ya, langsung enkripsi nilai bulat tersebut
                        $integerString = (string) $cellValue; // Konversi nilai ke string
                        $encryptedCell = '';
                        for ($i = 0; $i < strlen($integerString); $i++) {
                            $ascii = ord($integerString[$i]); // Dapatkan nilai ASCII dari karakter
                            $asciiString = (string) $ascii;
                            $encryptedChar = "";
                            // Tambahkan penanganan khusus untuk digit ASCII tunggal
                            if (strlen($asciiString) == 1) {
                                $digit = (int) $asciiString;
                                $encryptedDigit = modExp(gmp_init($digit), $e, $n); // Enkripsi digit ASCII
                                $encryptedChar .= gmp_strval($encryptedDigit) . " ";
                            } else {
                                for ($j = 0; $j < strlen($asciiString); $j++) {
                                    $digit = (int)$asciiString[$j];
                                    $encryptedDigit = modExp(gmp_init($digit), $e, $n); // Enkripsi digit ASCII
                                    $encryptedChar .= gmp_strval($encryptedDigit) . ".";
                                }
                            }
                            $encryptedCell .= $encryptedChar . " "; // Tambahkan hasil enkripsi ke string akhir
                        }
                        $encryptedCell = rtrim($encryptedCell); // Hapus spasi terakhir

                    } else {
                        // Jika tidak, enkripsi teks dari sel yang sedang diproses
                        $integerString = (string) $cellValue; // Konversi nilai ke string
                        $encryptedCell = '';
                        for ($i = 0; $i < strlen($integerString); $i++) {
                            if (isset($integerString[$i])) {
                                $ascii = ord($integerString[$i]); // Dapatkan nilai ASCII dari karakter
                                $asciiString = (string) $ascii;
                                $encryptedChar = "";
                                for ($j = 0; $j < strlen($asciiString); $j++) {
                                    $digit = (int)$asciiString[$j];
                                    $encryptedDigit = modExp(gmp_init($digit), $e, $n); // Enkripsi digit ASCII
                                    $encryptedChar .= gmp_strval($encryptedDigit) . ".";
                                }
                                $encryptedChar = rtrim($encryptedChar, "."); // Hapus titik terakhir
                                $encryptedCell .= $encryptedChar . " ";
                            }
                        }
                        $encryptedCell = rtrim($encryptedCell); // Hapus spasi terakhir            
                    }

                    // Simpan hasil enkripsi ke sel yang sesuai
                    $worksheet->setCellValue(Coordinate::stringFromColumnIndex($colIndex) . $row, $encryptedCell);
                }
            }
        }

        // Membuat direktori "enkripsi" jika belum ada
        $folderPath = __DIR__ . '/enkripsi';
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true); // Buat direktori rekursif dengan izin penuh jika belum ada
        }

        // Simpan perubahan kembali ke dokumen Excel dengan nama asli file
        $originalFileName = $_FILES['uploadedFile']['name']; // Dapatkan nama asli file yang diunggah
        $fileInfo = pathinfo($originalFileName); // Dapatkan informasi path dari file
        $encryptedFileName = $fileInfo['filename'] . '_encrypted.' . $fileInfo['extension']; // Tambahkan "_encrypted" ke nama file
        $encryptedFilePath = $folderPath . '/' . $encryptedFileName; // Tentukan path file terenkripsi
        $writer = SpreadsheetIOFactory::createWriter($spreadsheet, 'Xlsx'); // Buat writer untuk menyimpan spreadsheet
        $writer->save($encryptedFilePath); // Simpan file terenkripsi

        // Hitung waktu akhir enkripsi
        $end_time = microtime(true);
        $encryption_time = $end_time - $start_time; // Hitung selisih waktu untuk durasi enkripsi
        $encryption_time = number_format($encryption_time, 2); // Format waktu enkripsi dengan 2 angka di belakang koma

        // Query SQL untuk menyimpan ke database
        $sql = "INSERT INTO encrypt (id_enkripsi, dokumen, tanggal, jam) VALUES (?, ?, ?, ?)";

        // Persiapkan statement SQL
        $stmt = $conn->prepare($sql);

        // Bind parameter ke statement
        $null = NULL;
        $originalFileNameOnly = basename($originalFileName); // Ambil hanya nama file tanpa direktori
        $encryptedFileNameOnly = basename($encryptedFilePath); // Ambil hanya nama file terenkripsi tanpa direktori
        $tanggal = date("Y-m-d"); // Dapatkan tanggal hari ini
        $jam = date("H:i:s"); // Dapatkan waktu saat ini
        $stmt->bind_param("ssss", $originalFileNameOnly, $encryptedFileNameOnly, $tanggal, $jam); // Gunakan nama file asli sebagai 'id_dokumen'

        // Eksekusi statement SQL untuk menyimpan ke database
        if ($stmt->execute()) {
            // Set $_GET['success'] jika enkripsi berhasil
            $_GET['success'] = true;

            // Lakukan operasi pengiriman email di sini
            // Kirim email dengan lampiran file terenkripsi
            // Load PHPMailer
            require_once "classes/class.phpmailer.php";
            $mail = new PHPMailer; // objek phpmailer

            // Konfigurasi SMTP
            $mail->IsSMTP(); // Menggunakan protokol SMTP
            $mail->SMTPSecure = 'ssl'; // Menggunakan enkripsi SSL
            $mail->Host = "smtp.gmail.com"; // Host SMTP Gmail
            $mail->SMTPDebug = 2; // Aktifkan debug untuk melihat detail pengiriman email
            $mail->Port = 465; // Port SSL untuk Gmail
            $mail->SMTPAuth = true; // Aktifkan autentikasi SMTP
            $mail->Username = "adityamohamad10@gmail.com"; // Email pengirim
            $mail->Password = "zaasfiwngptrqvpq"; // Password email pengirim
            $mail->SetFrom("adityamohamad10@gmail.com", "EL Encrypt"); // Set alamat dan nama pengirim
            $mail->Subject = $subjek; // Set subjek email
            $mail->AddAddress($tujuan); // Set alamat email penerima
            $mail->MsgHTML($pesan); // Set pesan email

            // Lampirkan file terenkripsi
            $mail->addAttachment($encryptedFilePath, $encryptedFileNameOnly); // Lampirkan file terenkripsi

        } else {
            // Tampilkan pesan kesalahan jika ada masalah saat menyimpan ke database
            echo "Error: " . $stmt->error;
        }

        // Tutup statement
        $stmt->close();
    } else {
        // Validasi jenis file yang diunggah
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['uploadedFile'])) {
            $uploadedFile = $_FILES['uploadedFile']; // Simpan file yang diunggah
            $filePath = $uploadedFile['tmp_name']; // Dapatkan path sementara file yang diunggah

            // Validasi jenis file
            if ($uploadedFile['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
                $error_message = "Tipe file tidak didukung. Harap unggah file Excel.";
                echo "<script>alert('$error_message')</script>";
                echo "<meta http-equiv='refresh' content='0; url=enkripsiRSA.php'>";
                exit(); // Keluar dari skrip jika tipe file tidak didukung
            }
        }
    }
}

// Query untuk mengambil data dari tabel encrypt
$sql = "SELECT * FROM encrypt";
$result = $conn->query($sql); // Eksekusi query untuk mendapatkan data

?>


<!-- ################################## -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>El Encrypt | Encryption</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link rel="stylesheet" href="assets\css\styles.css">

    <!-- =======================================================
  * Template Name: Squadfree
  * Template URL: https://bootstrapmade.com/squadfree-free-bootstrap-template-creative/
  * Updated: Mar 17 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top header-transparent">
        <div class="container d-flex align-items-center justify-content-between position-relative">

            <div class="logo">
                <h1 class="text-light"><a href="index.html"><span>El Encrypt</span></a></h1>
                <!-- Uncomment below if you prefer to use an image logo -->
                <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
            </div>

            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link scrollto active" href="home.php">Home</a></li>
                    <li><a class="nav-link scrollto" href="key_generate.php">Key Generate</a></li>
                    <li><a class="nav-link scrollto" href="enkripsiRSA.php">Encryption</a></li>
                    <li><a class="nav-link scrollto" href="dekripsiRSA.php">Decryption</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <section id="hero" style="background-image: url('assets/img/enkripsi5-bg.jpg');">
        <div class="hero-container" data-aos="fade-up">
            <h1>Encryption</h1>
            <h2>Halaman untuk mendownload dan melihat dokumen yang sudah di enkripsi!</h2>
            <a href="#about" class="btn-get-started scrollto"><i class="bx bx-chevrons-down"></i></a>
        </div>
    </section><!-- End Hero -->

    <main id="main">

        <!-- ======= About Section ======= -->
        <section id="about" class="about">
            <div class="container">
                <div class="col-xl-10"> <!-- mengatur posisi card -->
                    <div class="content col-xl-12 d-flex align-items-stretch" data-aos="fade-up">
                        <div class="content">

                            <!-- card forms -->
                            <div class="container mt-3">
                                <div class="row content-center">
                                    <div class="col-md-12 offset-md-2"> <!-- mengatur lebar card -->
                                        <div class="card text-center">
                                            <div class="card-header">
                                                Enkripsi
                                            </div>
                                            <div class="card-body">
                                                <form class="row g-3" action="enkripsiRSA.php" method="POST">

                                                    <?php
                                                    $mail->SMTPDebug = 0;
                                                    if ($mail->send()) {
                                                        echo '<div class="col-12 alert alert-success" role="alert">Email berhasil dikirim!</div>';
                                                    } else {
                                                        echo '<div class="col-12 alert alert-danger" role="alert">Email gagal dikirim. Error: ' . $mail->ErrorInfo . '</div>';
                                                    }
                                                    ?>

                                                    <?php
                                                    if (isset($_GET['success'])) {
                                                        echo '<div class="col-12 alert alert-success" role="alert">Enkripsi berhasil!</div>';
                                                        echo '<p>Waktu komputasi enkripsi: ' . htmlspecialchars($encryption_time) . ' detik</p>';
                                                    }
                                                    if (isset($_GET['error'])) {
                                                        echo '<div class="col-12 alert alert-danger" role="alert">Enkripsi gagal! Silakan coba lagi.</div>';
                                                    }
                                                    ?>

                                                </form>

                                                <!-- Tambahkan kelas 'table-scroll' untuk mengatur scroll vertikal -->
                                                <div class="table-scroll" style="max-height: 300px; overflow-y: auto;">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">No</th>
                                                                <th scope="col">Dokumen</th>
                                                                <th scope="col">Thn/Bln/Tgl</th>
                                                                <th scope="col">Jam</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            echo "<tbody>";
                                                            if ($result !== null && $result->num_rows > 0) {
                                                                while ($row = $result->fetch_assoc()) {
                                                                    echo "<tr>";
                                                                    echo "<th scope='row'>" . $row["id_enkripsi"] . "</th>";
                                                                    echo "<td>" . $row["dokumen"] . "</td>";
                                                                    echo "<td>" . $row["tanggal"] . "</td>";
                                                                    echo "<td>" . $row["jam"] . "</td>";
                                                                    echo "</tr>";
                                                                }
                                                            } else {
                                                                echo "<tr><td colspan='3'>Tidak ada dokumen yang tersedia</td></tr>";
                                                            }
                                                            echo "</tbody>";
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- card forms -->


                        </div>
                    </div><!-- End .content -->
                </div>
            </div>
            </div>
        </section><!-- End About Section -->
    </main>



    </div>
    </section><!-- End About Section -->

    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">

                    <div class="col-lg-4 col-md-6">
                        <div class="footer-info">
                            <h3>Squadfree</h3>
                            <p class="pb-3"><em>Qui repudiandae et eum dolores alias sed ea. Qui suscipit veniam excepturi quod.</em></p>
                            <p>
                                A108 Adam Street <br>
                                NY 535022, USA<br><br>
                                <strong>Phone:</strong> +1 5589 55488 55<br>
                                <strong>Email:</strong> info@example.com<br>
                            </p>
                            <div class="social-links mt-3">
                                <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
                                <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
                                <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
                                <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
                                <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
                            </div>
                        </div>
                    </div>

                </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>

</body>

</html>

<!-- ################################## -->