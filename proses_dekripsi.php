<!-- Proses dekripsi -->
<?php

require 'vendor/autoload.php'; // Menggunakan autoloader untuk memuat dependensi yang diperlukan dari composer

use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory; // Menggunakan alias untuk kelas IOFactory dari PhpSpreadsheet

// Set zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Koneksi ke database
$servername = "localhost"; // Nama server database
$username = "root"; // Username untuk database
$password = ""; // Password untuk database
$dbname = "elencrypt"; // Nama database yang digunakan

// Validasi nilai d dan n
if (isset($_POST['d']) && isset($_POST['n'])) { // Memeriksa apakah parameter d dan n dikirimkan melalui POST
    try {
        $d = gmp_init($_POST['d']); // Menginisialisasi nilai d sebagai angka besar menggunakan GMP
        $n = gmp_init($_POST['n']); // Menginisialisasi nilai n sebagai angka besar menggunakan GMP
    } catch (ValueError $ex) { // Menangani error jika nilai d atau n tidak valid
        $error_message = "Nilai d atau n tidak valid."; // Set pesan error
        echo "<script>alert('$error_message')</script>"; // Menampilkan pesan error menggunakan alert
        echo "<meta http-equiv='refresh' content='0; url=dekripsiRSA.php'>"; // Mengarahkan kembali ke halaman dekripsi
        exit(); // Menghentikan eksekusi script jika nilai d atau n tidak valid
    }
}

// Validasi jenis file yang diunggah
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['uploadedFile'])) { // Memeriksa apakah ada file yang diunggah melalui POST
    $uploadedFile = $_FILES['uploadedFile']; // Menyimpan informasi file yang diunggah
    $filePath = $uploadedFile['tmp_name']; // Mendapatkan path sementara dari file yang diunggah

    // Validasi jenis file
    if ($uploadedFile['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') { // Memeriksa apakah file yang diunggah adalah file Excel
        $error_message = "Dokumen tidak valid. Harap unggah file Excel."; // Set pesan error jika file bukan Excel
        echo "<script>alert('$error_message')</script>"; // Menampilkan pesan error menggunakan alert
        echo "<meta http-equiv='refresh' content='0; url=dekripsiRSA.php'>"; // Mengarahkan kembali ke halaman dekripsi
        exit(); // Menghentikan eksekusi script jika file bukan Excel
    }
}

// Fungsi untuk menghitung eksponen modular (c^d mod n)
function modExp($base, $exp, $mod) {
    $result = gmp_init(1); // Menginisialisasi hasil awal sebagai 1
    $base = gmp_mod($base, $mod); // Mengambil sisa bagi dari base dan mod
    while (gmp_cmp($exp, gmp_init(0)) > 0) { // Melakukan perulangan selama exp lebih besar dari 0
        if (gmp_testbit($exp, 0)) { // Memeriksa apakah bit paling rendah dari exp adalah 1
            $result = gmp_mod(gmp_mul($result, $base), $mod); // Mengalikan hasil dengan base dan mengambil sisa bagi dengan mod
        }
        $exp = gmp_div_q($exp, gmp_init(2)); // Membagi exp dengan 2
        $base = gmp_mod(gmp_mul($base, $base), $mod); // Mengkuadratkan base dan mengambil sisa bagi dengan mod
    }
    return $result; // Mengembalikan hasil akhir
}

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname); // Membuat koneksi ke database menggunakan MySQLi

// Periksa koneksi
if ($conn->connect_error) { // Memeriksa apakah terjadi error saat koneksi ke database
    die("Koneksi ke database gagal: " . $conn->connect_error); // Menghentikan eksekusi script dan menampilkan pesan error jika koneksi gagal
}

// Fungsi untuk membaca konten dari dokumen yang diunggah
function readUploadedDocument($uploadedFile) {
    $filePath = $uploadedFile['tmp_name']; // Mendapatkan path sementara dari file yang diunggah
    $content = ''; // Menginisialisasi variabel untuk menyimpan konten dokumen

    if ($uploadedFile['type'] == 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
        // Logika untuk membaca dokumen Word
    } elseif ($uploadedFile['type'] == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
        $spreadsheet = SpreadsheetIOFactory::load($filePath); // Membaca file Excel
        $allContent = ''; // Menginisialisasi variabel untuk menyimpan konten dari semua lembar kerja
        foreach ($spreadsheet->getAllSheets() as $worksheet) { // Loop melalui setiap lembar kerja
            $highestRow = $worksheet->getHighestRow(); // Mendapatkan baris tertinggi
            $highestColumn = $worksheet->getHighestColumn(); // Mendapatkan kolom tertinggi
            for ($row = 1; $row <= $highestRow; ++$row) { // Loop melalui setiap baris
                for ($col = 'A'; $col <= $highestColumn; ++$col) { // Loop melalui setiap kolom
                    $cellValue = $worksheet->getCell($col . $row)->getValue(); // Mendapatkan nilai dari sel
                    $allContent .= $cellValue . ' '; // Menyimpan nilai ke variabel allContent
                }
            }
        }
        $content = trim($allContent); // Menghapus spasi berlebih di awal dan akhir konten
    }

    return $content; // Mengembalikan konten dokumen
}

// Proses dekripsi jika ada input yang dikirimkan
if ($_SERVER["REQUEST_METHOD"] == "POST") { // Memeriksa apakah ada input yang dikirimkan melalui POST
    $decryptionSuccess = false; // Inisialisasi variabel untuk menandai keberhasilan dekripsi
    $originalFileName = ''; // Inisialisasi variabel untuk menyimpan nama file asli

    if (isset($_FILES['uploadedFile']) && isset($_POST['d']) && isset($_POST['n']) && !empty($_FILES['uploadedFile']['name']) && !empty($_POST['d']) && !empty($_POST['n'])) {
        // Memeriksa apakah file, d, dan n dikirimkan dan tidak kosong
        $uploadedFile = $_FILES['uploadedFile']; // Menyimpan informasi file yang diunggah
        $d = $_POST['d']; // Menyimpan nilai d
        $n = $_POST['n']; // Menyimpan nilai n

        $originalFileName = basename($uploadedFile['name']); // Menyimpan nama file asli

        // Periksa apakah file yang diunggah merupakan file Excel
        $fileType = $uploadedFile['type']; // Menyimpan tipe file
        if ($fileType !== 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') { // Memeriksa apakah file adalah file Excel
            $decryptionSuccess = false; // Set kegagalan dekripsi jika bukan file Excel
        } else {
            // Jika file Excel, lanjutkan dengan proses dekripsi

            $spreadsheet = SpreadsheetIOFactory::load($uploadedFile['tmp_name']); // Membaca file Excel

            // Loop melalui setiap lembar kerja
            foreach ($spreadsheet->getSheetNames() as $sheetName) {
                $worksheet = $spreadsheet->getSheetByName($sheetName); // Mendapatkan lembar kerja berdasarkan nama
                $highestRow = $worksheet->getHighestRow(); // Mendapatkan baris tertinggi
                $highestColumn = $worksheet->getHighestColumn(); // Mendapatkan kolom tertinggi
                // Loop melalui setiap sel untuk melakukan dekripsi dan menyimpan kembali
                for ($row = 1; $row <= $highestRow; ++$row) { // Loop melalui setiap baris
                    for ($col = 'A'; $col <= $highestColumn; ++$col) { // Loop melalui setiap kolom
                        $cellValue = $worksheet->getCell($col . $row)->getValue(); // Mendapatkan nilai dari sel
                        $plaintextBuilder = ''; // Menginisialisasi variabel untuk menyimpan hasil dekripsi

                        // Dekripsi teks dari sel yang sedang diproses
                        $ciphertextBlocks = explode(" ", $cellValue); // Memisahkan teks berdasarkan spasi menjadi blok-blok cipher
                        foreach ($ciphertextBlocks as $block) { // Loop melalui setiap blok cipher
                            $digits = explode(".", $block); // Memisahkan digit cipher menjadi array digit
                            $asciiBuilder = ""; // Menginisialisasi variabel untuk menyimpan nilai ASCII yang didekripsi
                            foreach ($digits as $digit) { // Loop melalui setiap digit
                                if ($digit !== "") { // Memeriksa apakah digit tidak kosong
                                    $decryptedDigit = modExp(gmp_init($digit), gmp_init($d), gmp_init($n)); // Melakukan dekripsi digit
                                    $asciiBuilder .= $decryptedDigit; // Menyimpan digit dekripsi ke plaintext
                                }
                            }
                            if ($asciiBuilder !== "") { // Memeriksa apakah ada digit yang berhasil didekripsi
                                $decryptedChar = pack("H*", base_convert($asciiBuilder, 10, 16)); // Mengonversi nilai ASCII kembali menjadi karakter
                                $plaintextBuilder .= $decryptedChar; // Menyimpan karakter ke plaintext
                            }
                        }

                        // Simpan hasil dekripsi ke dalam sel yang sesuai
                        $worksheet->setCellValue($col . $row, $plaintextBuilder); // Mengganti nilai sel dengan hasil dekripsi
                    }
                }
            }

            // Membuat direktori "dekripsi" jika belum ada
            $folderPath = __DIR__ . '/dekripsi'; // Menentukan path direktori dekripsi
            if (!file_exists($folderPath)) { // Memeriksa apakah direktori belum ada
                mkdir($folderPath, 0777, true); // Buat direktori rekursif dengan izin penuh
            }

            // Simpan perubahan kembali ke dalam dokumen
            $originalFileName = $_FILES['uploadedFile']['name']; // Dapatkan nama asli file yang diunggah
            $fileInfo = pathinfo($originalFileName); // Mendapatkan informasi path dari nama file asli
            $decryptedFileName = $fileInfo['filename'] . '_decrypted.' . $fileInfo['extension']; // Menyusun nama file hasil dekripsi
            $decryptedFilePath = $folderPath . '/' . $decryptedFileName; // Menentukan path lengkap untuk menyimpan file hasil dekripsi
            $writer = SpreadsheetIOFactory::createWriter($spreadsheet, 'Xlsx'); // Membuat writer untuk menyimpan file Excel
            $writer->save($decryptedFilePath); // Menyimpan file hasil dekripsi

            // Query SQL untuk menyimpan ke database
            $sql = "INSERT INTO decrypted (id_dekripsi, dokumen, tanggal, jam, is_new) VALUES (?, ?, ?, ?, 1)"; // Query untuk memasukkan data hasil dekripsi ke database

            // Persiapkan statement SQL
            $stmt = $conn->prepare($sql); // Mempersiapkan statement SQL

            $null = NULL; // Nilai NULL untuk id_dekripsi (diasumsikan auto-increment)
            $tanggal = date("Y-m-d"); // Mendapatkan tanggal saat ini
            $jam = date("H:i:s"); // Mendapatkan waktu saat ini
            $decryptedFileNameOnly = basename($decryptedFilePath); // Ambil hanya nama file tanpa direktori
            $stmt->bind_param("ssss", $originalFileName, $decryptedFileNameOnly, $tanggal, $jam); // Mengikat parameter ke statement SQL

            // Eksekusi statement SQL untuk menyimpan ke database
            if ($stmt->execute()) { // Memeriksa apakah eksekusi statement SQL berhasil
                $_GET['success'] = true; // Set $_GET['success'] jika dekripsi berhasil
            } else {
                $_GET['error'] = "Gagal menyimpan hasil dekripsi ke database."; // Set $_GET['error'] jika dekripsi gagal
            }

            // Tutup statement
            $stmt->close(); // Menutup statement SQL

            $decryptionSuccess = true; // Set keberhasilan dekripsi menjadi true
        }
    }
}

// Query untuk mengambil data dari tabel decrypted
$sql = "SELECT * FROM decrypted ORDER BY tanggal DESC, jam DESC"; // Query untuk mengambil semua data dari tabel decrypted dengan pengurutan berdasarkan tanggal dan jam terbaru
$result = $conn->query($sql); // Menjalankan query dan menyimpan hasilnya ke variabel result


?>


  <!-- ################################## -->

  <!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>El Encrypt | Decryption</title>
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
  <section id="hero" style="background-image: url('assets/img/dekripsi2-bg.jpg');">
    <div class="hero-container" data-aos="fade-up">
        <h1>Dekripsi</h1>
        <h2>Halaman untuk mendownload dan melihat dokumen yang sudah di dekripsi!</h2>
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
                        <div class="row justify-content-center"> 
                            <div class="col-md-12 offset-md-4"> <!-- mengatur lebar card -->
                                <div class="card text-center">
                                    <div class="card-header">
                                        Dekripsi
                                    </div>
                                    <div class="card-body">
                                        <form class="row g-3" action="dekripsiRSA.php" method="POST">

                                            <?php
                                            if (isset($_GET['success'])) {
                                                echo '<div class="col-12 alert alert-success" role="alert">Dekripsi berhasil!</div>';
                                            }
                                            if (isset($_GET['error'])) {
                                                echo '<div class="col-12 alert alert-danger" role="alert">Dekripsi gagal! Silakan coba lagi.</div>';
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
                                                    <th scope="col">Download</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        if ($result !== null && $result->num_rows > 0) {
                                                            $isFirstRow = true;
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo "<tr>";
                                                                echo "<th scope='row'>" . $row["id_dekripsi"] . "</th>";
                                                                echo "<td>" . $row["dokumen"] . "</td>";
                                                                echo "<td>" . $row["tanggal"] . "</td>";    
                                                                echo "<td>" . $row["jam"] . "</td>";     
                                                                if ($row["is_new"] == 1 && $isFirstRow) {
                                                                    echo "<td><a href='download_fileDe.php?id=" . $row["id_dekripsi"] . "' class='btn btn-primary'><i class='bi bi-download'></i></a></td>"; 
                                                                    $isFirstRow = false;
                                                                } else {
                                                                    echo "<td>-</td>";
                                                                }
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='5'>Tidak ada dokumen yang tersedia</td></tr>";
                                                        }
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