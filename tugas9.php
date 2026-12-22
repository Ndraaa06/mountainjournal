<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mountain Journal</title>
    <link rel="icon" href="img/logo.jpg" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Mountain Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#aboutme">Aboutme</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
            <!-- THEME SWITCHER -->
            <li class="nav-item ms-lg-2 d-flex gap-2 align-items-center">
              <button id="btnDark" class="btn btn-dark" type="button">
                <i class="bi bi-moon-stars-fill"></i>
              </button>
              <button id="btnLight" class="btn btn-danger" type="button">
                <i class="bi bi-brightness-high-fill"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav -->
    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-info-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/Banner.png" class="img-fluid" width="300" />
          <div>
            <h1 class="fw-bold display-4">Explore Nature, Conquer the Peaks</h1>
            <h4 class="fw-bold display-6">
              Menjelajahi Keindahan, Mengukir Kenangan
            </h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    <!-- hero -->
    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
        ?>
           <!-- col begin -->
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- col end --> 
              <?php
              }
              ?>
          </div>
        </div>
    </section>
    <!-- article -->
    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-info-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Mountain gallery</h1>
        <div>
          <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img
                  src="img/Sindoro.jpeg"
                  class="d-block w-100"
                  alt="Gunung Sindoro"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="img/Sumbing.jpeg"
                  class="d-block w-100"
                  alt="Gunung Sumbing"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="img/Merbabu.jpeg"
                  class="d-block w-100"
                  alt="Gunung Merbabu"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="img/Lawu.jpeg"
                  class="d-block w-100"
                  alt="Gunung Lawu"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="img/Andong.jpeg"
                  class="d-block w-100"
                  alt="Gunung Andong"
                />
              </div>
            </div>
            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#carouselExample"
              data-bs-slide="prev"
            >
              <span
                class="carousel-control-prev-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#carouselExample"
              data-bs-slide="next"
            >
              <span
                class="carousel-control-next-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </section>
    <!-- gallery -->
    <!--schedule-->
    <section id="schedule" class="text-center p-3 p-md-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>
        <div class="row row-cols-2 row-cols-sm-3 g-4">
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-info">Senin</h5>
                <p class="card-text">
                  Gunung Sindoro merupakan gunung berapi yang terletak di Jawa
                  Tengah. Gunung ini memiliki pemandangan alam yang indah dan
                  menjadi salah satu tujuan favorit para pendaki.
                </p>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-info">Selasa</h5>
                <p class="card-text">
                  Gunung Sumbing merupakan gunung berapi yang terletak di Jawa
                  Tengah. Gunung ini memiliki pemandangan alam yang indah dan
                  jalur pendakian yang menantang.
                </p>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-info">Rabu</h5>
                <p class="card-text">
                  Gunung Merbabu terkenal dengan padang sabana yang luas,
                  pemandangan pegunungan, serta jalur pendakian yang menarik
                  bagi para pencinta alam.
                </p>
              </div>
            </div>
          </div>

          <div class="col-sm-8">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-info">Kamis-Jumat</h5>
                <p class="card-text">
                  Gunung Lawu merupakan gunung yang berada di perbatasan Jawa
                  Tengah dan Jawa Timur. Gunung ini terkenal dengan suasana
                  sejuk dan pemandangan alamnya.
                </p>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-info">Sabtu-Minggu</h5>
                <p class="card-text">
                  Gunung Andong menjadi salah satu tujuan pendakian favorit bagi
                  pemula karena jalurnya relatif singkat dan memiliki
                  pemandangan indah dari puncaknya.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--schedule-->
    <!--About me-->
    <section id="aboutme" class="text-center p-3 p-md-5 bg-info-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">ABOUT ME</h1>
        <div
          class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4"
        >
          <img
            src="img/Lawu.jpeg"
            alt="Foto profil candra pratama"
            class="rounded-circle object-fit-cover flex-shrink-0"
            width="200"
            height="200"
          />

          <div>
            <p class="mb-0">
              Saya Mohammad Candra Pratama, mahasiswa Teknik Informatika di
              Universitas Dian Nuswantoro. saya suka mendaki dan jalan jalan,
              kadang sekedar di pantai di gunung atau menikmati sunset or
              sunrise
            </p>
          </div>
        </div>
      </div>
    </section>
    <!--About me-->
    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-tiktok h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
      </div>
      <div>cdr.prtm &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- Tombol back to top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
      type="button"
      aria-label="Back to Top"
      title="Back to Top"
    >
      <i class="bi bi-arrow-up"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script type="text/javascript">
      function tampilWaktu() {
        const waktu = new Date();
        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = [
          "1",
          "2",
          "3",
          "4",
          "5",
          "6",
          "7",
          "8",
          "9",
          "10",
          "11",
          "12",
        ];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }

      tampilWaktu();
      setInterval(tampilWaktu, 1000);
    </script>

    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    </script>

    <script type="text/javascript">
      const btnDark = document.getElementById("btnDark");
      const btnLight = document.getElementById("btnLight");

      btnDark.addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "dark");
      });

      btnLight.addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "light");
      });

      // Simpan pilihan tema
      btnDark.addEventListener("click", () =>
        localStorage.setItem("tema", "dark"),
      );
      btnLight.addEventListener("click", () =>
        localStorage.setItem("tema", "light"),
      );

      // Terapkan tema tersimpan saat halaman dibuka
      const temaTersimpan = localStorage.getItem("tema");
      if (temaTersimpan) {
        document.documentElement.setAttribute("data-bs-theme", temaTersimpan);
      }
    </script>
  </body>
</html>
