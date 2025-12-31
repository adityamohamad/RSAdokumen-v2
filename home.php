<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>El Encrypt | HOME </title>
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
  <section id="hero" style="background-image: url('assets/img/enkripsi4-bg.jpg');">
    <div class="hero-container" data-aos="fade-up">
        <h1>Welcome to El Encrypt</h1>
        <h2>Web enkripsi dokumen excel untuk dikirim melalui email</h2>
        <a href="#about" class="btn-get-started scrollto"><i class="bx bx-chevrons-down"></i></a>
    </div>
  </section><!-- End Hero -->


  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container">

        <div class="row no-gutters">
          <div class="content col-xl-5 d-flex align-items-stretch" data-aos="fade-up">
            <div class="content">
            <div class="container">
            <div class="row justify-content-start">
                <div class="col-sm-12 mb-3"> 
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">Hello</h4>
                    <p>Website ini merupakan web untuk mengirimkan dokumen melalui email. Tidak hanya mengirimkan, dokumen dapat diamankan sebelum dikirim dengan melakukan
                        enkripsi. Selain enkripsi pada website ini dapat melakukan dekripsi untuk mengubah dokumen yang sudah dienkripsi menjadi dokomen asli.</p>
                    <hr>
                    <p class="mb-0"><i>Dokumen yang dapat dienkripsi hanyalah dokumen <b>excel/xlsx</b>.</i></p>
                </div>
                </div>
            </div>

            <div class="col-sm-12 mb-3"> 
                <div class="alert alert-secondary" role="alert">
                    <h6 class="alert-heading" style="text-align: center;">Panduan Penggunaan Web</h6>
                    <div style="text-align: center;">
                      <i><a href="panduan.php">Panduan Web</a></i>
                    </div>
                </div>
            </div>

            </div>
            </div>
          </div>
          <div class="col-xl-7 d-flex align-items-stretch">
            <div class="icon-boxes d-flex flex-column justify-content-center">
              <div class="row">
                <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="100">
                  <i class="bx bx-key"></i>
                  <h4>Key</h4>
                  <p>Kunci pada enkripsi dan dekripsi merupakan nilai atau serangkaian nilai yang digunakan dalam proses enkripsi untuk mengubah data menjadi bentuk 
                    yang tidak dapat dibaca (terenkripsi) dan dalam proses dekripsi untuk mengembalikan data ke bentuk aslinya (didekripsi).</p>
                </div>
                <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="200">
                  <i class="bx bx-lock"></i>
                  <h4>Encryption</h4>
                  <p>Enkripsi adalah proses untuk membuat suatu susunan acak dari teks yang dapat dibaca oleh manusia (human-readable plaintext) 
                    menjadi teks yang tidak dapat dibaca oleh manusia dan hanya dimengerti oleh sistem saja (incomprehensible text) dan hasil dari enkripsi
                    disebut dengan chipertext.</p>
                </div>
                <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-unlock"></i>
                  <h4>Decryption</h4>
                  <p>Dekripsi merupakan proses yang mengubah teks acak (teks yang sudah terenkripsi atau disebut dengan chipertext) menjadi teks biasa atau plaintext. 
                    Dekripsi ini hanya bisa terjadi jika orang memiliki kunci untuk membuka teks yang terenkripsi atau diberi akses untuk melihat data yang dienkripsi.</p>
                </div>
              </div>
            </div><!-- End .content-->
          </div>
        </div>

      </div>
    </section><!-- End About Section -->

    <!-- ======= Team Section ======= -->
    <section id="team" class="team">
      <div class="container">

        <div class="section-title" data-aos="fade-in" data-aos-delay="100">
          <h2>Proses</h2>
          <p>Tahapan dalam melakukan proses enkripsi. </p>
        </div>

        <div class="row">

          <div class="col-lg-4 col-md-6">
            <div class="member" data-aos="fade-up">
              <div class="pic"><img src="assets/img/gambar/kunci.png" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Key Generate</h4>
                <span>Proses pertama dalam melakukan enkripsi adalah membuat terlebih dahulu pasangan kunci yaitu kunci publik dan privat.</span>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="member" data-aos="fade-up" data-aos-delay="150">
              <div class="pic"><img src="assets/img/gambar/enkripsi.png" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Encryption</h4>
                <span>Proses kedua melakukan enkripsi pada dokumen excel/xlsx dengan menggunakan kunci publik yang sebelumnya sudah dibuat.</span>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="member" data-aos="fade-up" data-aos-delay="300">
              <div class="pic"><img src="assets/img/gambar/dekripsi.png" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Decryption</h4>
                <span>Proses ketiga melakukan dekripsi pada dokumen excel/xlsx yang sudah dienkripsi menjadi dokumen asli dengan menggunakan kunci privat yang sebelumnya sudah dibuat.</span>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Team Section -->

  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6">
            <div class="footer-info">
              <h3>El Encrypt</h3>
              <p class="pb-3"><em>Mohamad Aditya Muttaqin Ghozali</em></p>
              <p>
                Bandung, Jawa Barat <br>
                BD 40559, IDN<br><br>
                <strong>Phone:</strong> +6285974367922<br>
                <strong>Email:</strong> adityamohamad10@gmail.com<br>
              </p>
              <div class="social-links mt-3">
                <a href="https://www.instagram.com/mohamadadityaa/" class="instagram"><i class="bx bxl-instagram"></i></a>
                <a href="https://www.linkedin.com/in/mohamad-aditya-muttaqin-ghozali-b75248259/" class="linkedin"><i class="bx bxl-linkedin"></i></a>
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