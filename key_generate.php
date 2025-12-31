<!-- Proses pembuatan kunci -->

<?php
$keys = null; // Definisikan variabel $keys untuk menyimpan kunci yang dihasilkan nanti
$p = $q = null; // Definisikan variabel $p dan $q untuk menyimpan bilangan prima

// Fungsi untuk menghasilkan kunci publik dan kunci privat
function generateKeys($p, $q)
{
  // Hitung modulus (n) sebagai hasil kali dari $p dan $q
  $n = bcmul($p, $q);

  // Hitung totient (φ(n)) sebagai hasil kali dari ($p - 1) dan ($q - 1)
  $phi = bcmul(bcsub($p, '1'), bcsub($q, '1'));

  // Pilih nilai e secara acak yang relatif prima dengan φ(n)
  $e = generateRandomE($phi);

  // Hitung eksponen privat (d) menggunakan algoritma extended Euclidean
  $d = gmp_strval(gmp_invert($e, $phi));

  // Kembalikan kunci publik dan kunci privat dalam bentuk array
  return array(
    'public_key' => "Kunci Publik : ($n, $e)", // Kunci publik terdiri dari modulus n dan eksponen publik e
    'private_key' => "Kunci Privat : ($n, $d)", // Kunci privat terdiri dari modulus n dan eksponen privat d
  );
}

// Fungsi untuk menghasilkan nilai e secara acak yang relatif prima dengan phi(n)
function generateRandomE($phi)
{
  do {
    // Pilih nilai e secara acak dari 2 hingga φ(n) - 1
    $e = random_int(2, $phi - 1);
  } while (gmp_gcd($e, $phi) != 1); // Ulangi sampai e ditemukan yang relatif prima dengan φ(n)
  return $e;
}

// Fungsi untuk menghasilkan bilangan prima acak dalam rentang yang ditentukan
function generateRandomPrime($min, $max)
{
  do {
    // Pilih bilangan acak dalam rentang $min hingga $max
    $random = random_int($min, $max);
  } while (!isPrime($random)); // Ulangi sampai bilangan tersebut merupakan bilangan prima
  return $random;
}

// Fungsi untuk memeriksa apakah suatu bilangan adalah prima
function isPrime($number)
{
  if ($number <= 1) { // Bilangan yang lebih kecil atau sama dengan 1 bukan bilangan prima
    return false;
  }
  for ($i = 2; $i <= sqrt($number); $i++) { // Periksa faktor dari 2 hingga akar kuadrat dari $number
    if ($number % $i == 0) { // Jika $number habis dibagi $i, maka bukan bilangan prima
      return false;
    }
  }
  return true; // Jika tidak ada faktor, maka $number adalah bilangan prima
}

?>

<!-- Proses pembuatan kunci -->

<!-- ################################## -->

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>El Encrypt | Key Generate</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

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
  <section id="hero" style="background-image: url('assets/img/enkripsi3-bg.jpg');">
    <div class="hero-container" data-aos="fade-up">
      <h1>Key generate</h1>
      <h2>Halaman ini digunakan untuk membuat pasangan kunci publik dan privat untuk melakukan enkripsi dan dekripsi.</h2>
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
                <div class="container mt-3"> <!-- Tambahkan margin atas untuk menjaga konsistensi jarak -->
                  <div class="row">
                    <div class="col-md-12 offset-md-1"> <!-- Pusatkan formulir dengan offset -->
                      <div class="card text-center">
                        <div class="card-header">
                          Key Generate
                        </div>

                        <!-- Alert -->
                        <div class="container mt-3">
                          <?php
                          // Cek apakah metode POST digunakan untuk pengiriman data
                          if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            // Jika dipilih untuk menghasilkan nilai p dan q secara acak
                            if (isset($_POST["random"]) && $_POST["random"] == "yes") {
                              $p = generateRandomPrime(100, 1000); // Rentang pilihan untuk nilai p
                              $q = generateRandomPrime(100, 1000); // Rentang pilihan untuk nilai q
                              // Generate kunci publik dan kunci privat
                              $keys = generateKeys($p, $q);
                            } else {
                              // Ambil nilai p dan q dari formulir
                              $p = $_POST["p"];
                              $q = $_POST["q"];

                              // Periksa apakah p dan q adalah bilangan prima
                              if (!empty($p) && !empty($q)) {
                                if (!isPrime($p) || !isPrime($q)) {
                                  // Alert ditampilkan di bawah navbar
                                  echo "<div class='alert alert-danger' role='alert'>Nilai p dan q harus bilangan prima.</div>";
                                } else {
                                  // Generate kunci publik dan kunci privat
                                  $keys = generateKeys($p, $q);
                                }
                              } else {
                                // Alert ditampilkan di bawah navbar
                                echo "<div class='alert alert-warning' role='alert'>Anda harus memilih pada kotak untuk menghasilkan nilai p dan q secara acak atau mengisi kedua nilai p dan q.</div>";
                              }
                            }
                          }
                          ?>
                        </div>
                        <!-- End of Alert -->

                        <div class="card-body">
                          <form class="row g-3" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

                            <!-- Input untuk nilai p -->
                            <div class="col-md-6">
                              <label for="p" class="form-label">Nilai p</label>
                              <input class="form-control" type="text" id="p" name="p" value="<?php echo isset($p) ? $p : ''; ?>">
                            </div>
                            <!-- Input untuk nilai q -->
                            <div class="col-md-6">
                              <label for="q" class="form-label">Nilai q</label>
                              <input class="form-control" type="text" id="q" name="q" value="<?php echo isset($q) ? $q : ''; ?>">
                            </div>

                            <label for="random">Pilih generate nilai p dan q secara acak:</label><br>
                            <input type="checkbox" name="random" value="yes">

                            <!-- Tombol untuk memulai proses key generate -->
                            <div class="col-12">
                              <button type="submit" class="btn btn-primary" value="Generate Keys">Generate Key</button>
                            </div>

                            <div class="card text-white bg-primary">
                              <div class="card-header">Hasil Kunci</div>
                              <div class="card-body">
                                <p class="card-text"><?php echo isset($keys['public_key']) ? $keys['public_key'] : ''; ?></p>
                                <p class="card-text"><?php echo isset($keys['private_key']) ? $keys['private_key'] : ''; ?></p>
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                  Kirim Kunci
                                </button>
                                <!-- Download button -->
                                <?php if (isset($keys['public_key']) && isset($keys['private_key'])): ?>
                                  <a href="download_keys.php?public_key=<?php echo urlencode($keys['public_key']); ?>&private_key=<?php echo urlencode($keys['private_key']); ?>" class="btn btn-success">Unduh Kunci</a>
                                <?php endif; ?>
                              </div>
                            </div>

                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- card forms -->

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

  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="card-body">
            <form action="kirim_key.php" method="post" enctype="multipart/form-data">
              <div class="form-group">
                <label>Email Tujuan</label>
                <input type="text" name="tujuan" class="form-control">
              </div>
              <div class="form-group">
                <label>Subjek</label>
                <input type="text" name="subjek" class="form-control">
              </div>
              <div class="form-group">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="3" readonly required><?php echo isset($keys['public_key']) ? $keys['public_key'] : ''; ?></textarea>
              </div>
              <div class="col-12 mt-3">
                <input type="submit" name="Kirim" value="Kirim" class="btn btn-primary">
              </div>
            </form>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

</body>

</html>
<!-- ################################## -->