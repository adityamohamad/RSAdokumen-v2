<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>El Encrypt | Panduan </title>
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
        <h1 class="text-light"><a href="home.php"><span>El Encrypt</span></a></h1>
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
  <section id="hero" style="background-image: url('assets/img/panduan-bg.jpg');">
    <div class="hero-container" data-aos="fade-up">
        <h1>Welcome to Panduan</h1>
        <h2>Halaman ini berisikan panduan dalam menggunakan web ini</h2>
        <a href="#cta" class="btn-get-started scrollto"><i class="bx bx-chevrons-down"></i></a>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Cta Section ======= -->
    <section id="cta" class="cta" style="background-image: url('assets/img/panduan.jpg');">
        <div class="container" data-aos="zoom-in">
            <div class="text-center">
                <h3>Generate Key</h3>
                <p>
                    - Memasukan nilai p dan q berupa bilangan prima, jika bukan maka tidak akan dapat melakukan pembuatan kunci.<br>
                    - Pilih kotak kecil untuk bagian generate key secara acak jika ingin melakukan pembuatan kunci secara acak.<br>
                    - Kunci dapat dikirim melalui email dan hanya sebagian kunci saja yang dapat dikirim agar pasangan kunci satu lagi hanya diketahui oleh pembuat.<br>
                    - Kunci yang sudah dibuat dapat di download.
                </p>

                <h3>Enkripsi</h3>
                <p>
                    - Didalam halaman enkripsi terdapat dua form yang digabung yaitu form enkripsi dan form email.<br>
                    - Isi form enkripsi dengan memasukkan dokumen excel/xlsx dan kunci publik.<br>
                    - Isi form email dengan memasukkan alamat email tujuan, subject, dan pesan.<br>
                    - Jika dokumen bukan excel/xlsx maka tidak akan bisa melakukan enkripsi.<br>
                    - Proses enkripsi tergabung dengan proses kirim email, sehingga setelah selesai enkripsi maka dokumen akan segara dikirim ke email.<br>
                    - Dokumen enkripsi yang sudah dibuat dapat di download.
                </p>

                <h3>Dekripsi</h3>
                <p>
                    - Didalam halaman dekripsi terdapat satu form yang digunakan yaitu form dekripsi.<br>
                    - Isi form denkripsi dengan memasukkan dokumen excel/xlsx yang sudah di enkripsi dan kunci privat.<br>
                    - Dokumen dekripsi yang sudah dibuat dapat di download.
                </p>
            </div>
        </div>
    </section><!-- End Cta Section -->

  </main><!-- End #main -->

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