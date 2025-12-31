  <!-- ################################## -->

  <!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>El Encrypt | Encryption</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

      <!-- Fungsi untuk mengatur nilai input jam ke waktu saat ini -->
      <script>
        window.onload = function() {
            var now = new Date();
            var hour = String(now.getHours()).padStart(2, '0');
            var minute = String(now.getMinutes()).padStart(2, '0');

            var currentTime = hour + ':' + minute;
            document.getElementById("jam").value = currentTime;
        };
    </script>
    <!-- Fungsi untuk mengatur nilai input jam ke waktu saat ini -->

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
        <h2>Halaman ini hanya dapat mengenkripsi dokumen excel/xlsx saja!</h2>
        <a href="#about" class="btn-get-started scrollto"><i class="bx bx-chevrons-down"></i></a>
    </div>
  </section><!-- End Hero -->

<main id="main">

  <!-- ======= About Section ======= -->
  <section id="about" class="about">
      <div class="container">
          <div class="row justify-content-center"> 
              <div class="col-xl-7"> <!-- mengatur posisi card -->
                  <div class="content col-xl-12 d-flex align-items-stretch" data-aos="fade-up">
                      <div class="content">

                        <!-- card forms -->
                        <div class="container mt-3"> 
                        <div class="row">
                            <div class="col-md-12 offset-md-1"> <!-- mengatur lebar card -->
                                <div class="card text-center">
                                    <div class="card-header">
                                        Enkripsi
                                    </div>

                                    <div class="card-body">
                                    <form class="row g-3" method="POST" action="enkripsi&kirim.php" enctype="multipart/form-data">
                                        <!-- Input file untuk unggah dokumen -->
                                        <div class="mb-3">
                                            <label for="uploadedFile" class="form-label">Pilih File untuk Dienkripsi & Kirim</label>
                                            <input class="form-control" type="file" id="uploadedFile" name="uploadedFile" required>
                                        </div>
                                        <!-- Input untuk nilai n -->
                                        <div class="col-md-6">
                                            <label for="n" class="form-label">Nilai n</label>
                                            <input class="form-control" type="text" id="n" name="n" required>
                                        </div>
                                        <!-- Input untuk nilai e -->
                                            <div class="col-md-6">
                                            <label for="e" class="form-label">Nilai e</label>
                                            <input class="form-control" type="text" id="e" name="e" required>
                                        </div>
                                        <!-- Input untuk Tujuan Email -->
                                        <div class="col-md-6">
                                          <label>Email Tujuan</label>
                                          <input type="text" name="tujuan" class="form-control">
                                        </div>   
                                        <!-- Input untuk Subject -->
                                        <div class="col-md-6">
                                          <label>Subjek</label>
                                          <input type="text" name="subjek" class="form-control" placeholder="subjek boleh di kosongkan">
                                        </div>                                      
                                        <!-- Input untuk tanggal -->
                                        <div class="col-md-6">
                                            <label for="tanggal" class="form-label">Tanggal</label>
                                            <input class="form-control" type="date" id="tanggal" name="tanggal">
                                        </div>
                                        <!-- Input untuk jam -->
                                        <div class="col-md-6">
                                            <label for="jam" class="form-label">Jam</label>
                                            <input class="form-control" type="time" id="jam" name="jam" required readonly>
                                        </div>
                                         <!-- Input untuk Pesan -->
                                         <div class="col-md-12">
                                            <label for="pesan" class="form-label">Pesan</label>
                                            <textarea class="form-control" id="pesan" name="pesan" rows="3" required></textarea>
                                        </div>                                          
                                        <!-- Tombol untuk memulai proses enkripsi & kirim email -->
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary" onclick="return validateDate();">Enkripsi & Kirim Email</button>
                                        </div>
                                    </form>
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