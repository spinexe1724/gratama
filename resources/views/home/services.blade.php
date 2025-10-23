<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="icon" type="image/png" href="{{ asset('assets/img/logogratamaIcon.png') }}">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/vendor/bootstrap/dist/css/bootstrap.min.css">
  <!-- fontawesome -->
  <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- aos -->
  <link rel="stylesheet" href="assets/vendor/aos/dist/aos.css">
  <!-- custom css -->
  <link rel="stylesheet" href="assets/css/style.css">
  <title>PT. Gratama Finance Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <!-- Tambahkan CSS dan JS slick carousel -->
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- right menu -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@200&display=swap" rel="stylesheet">

  <style>
    html {
      height: 100%;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
    }
 .navbar .dropdown-item:hover {
    background-color: #cccccc;
  }

    section.careers {
      flex-grow: 1;
    }

    footer {
      flex-shrink: 0;
    }

    .title-container1 {
      position: relative;
      display: inline-block;
      background: rgba(0, 0, 0, 0.6);
      padding: 10px 20px;
      border-radius: 8px;
      max-width: 90vw;
      /* Batas maksimal lebar 90% dari viewport */
      width: 100%;
      /* Sesuaikan dengan kontainer */
      box-sizing: border-box;
      overflow-wrap: break-word;
      margin: 20px auto;
      /* Tengah-kan secara horizontal */
    }
.nav-link.active {
    color: #ff4081;
    border-bottom: 4px solid #ff4081;
  }

    .navbar-brand img,
    .logo {
      height: 70px;
      width: auto;
      object-fit: contain;
    }

    .title-container1 h2 {
      color: #fff;
      font-size: 38px;
      margin: 0;
      word-wrap: break-word;
      text-align: center;
      /* Opsional: Pusatkan teks */
    }

    .whatsapp-button {
      position: fixed;
      bottom: 40px;                                                                                                                                                                                                                                                              
      right: 40px;
      width: 60px;
      height: 60px;
      background-color: #25D366;
      color: #FFF;
      border-radius: 50%;
      text-align: center;
      font-size: 30px;
      line-height: 60px;
      z-index: 100;
      box-shadow: 2px 2px 3px #999;
      transition: all 0.3s ease-in-out;
    }

    .whatsapp-button:hover {
      transform: scale(1.1);
      background-color: #128C7E;
    }

    .whatsapp-button i {
      color: #FFF;
    }

    .careers {
      background-image: url('assets/img/bg-port.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
    }

    .job-card {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      background-color: #ffffff;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      width: 100%;
      /* Pastikan card menyesuaikan lebar kolom */
      height: 100%;
      /* Tambahkan untuk memastikan tinggi seragam */
    }

    .job-card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
    }

    .job-title {
      font-size: 20px;
      color: #333;
      font-weight: bold;
      margin-bottom: 10px;
      text-align: center;
      /* Agar teks lebih rapi */
    }

    .job-location,
    .job-type,
    .job-description {
      color: #555;
      font-size: 14px;
      margin: 5px 0;
      text-align: center;
      /* Sesuaikan dengan card */
    }

    .job-card hr {
      margin: 15px 0;
      border-top: 3px solid #ddd;
    }

    /* Menambahkan jarak antara email dan tombol */
    .center p {
      font-weight: bold;
      color: #007bff;
      font-size: 18px;
    }

    /* Styling untuk tombol Apply Now */
    .btn-apply {
      margin-top: auto;
      /* Dorong tombol "Apply Now" ke bagian bawah */
      display: inline-block;
      padding: 10px 20px;
      font-size: 14px;
      color: #fff;
      background-color: #C62E2E;
      border-radius: 4px;
      text-decoration: none;
      transition: background-color 0.3s ease;
      text-align: center;
    }

    .btn-apply:hover {
      background-color: #0056b3;
    }

    .footer-top {
      background-image: url('assets/img/194.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 20px 40px;
      position: relative;
      z-index: 1;
      /* Memastikan konten di atas overlay */
    }

    /* Overlay transparan */
    .footer-top::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.85);
      /* Transparansi 60% */
      z-index: -1;
      /* Memastikan overlay di bawah konten */
    }


    .footer-top .container-fluid {
      max-width: 1200px;
      margin: 0 auto;
      /* Memusatkan kontainer */
    }

    .footer-top h4,
    .footer-top p {
      margin-bottom: 15px;
      text-align: left;
      /* Rata kiri */
    }

    ul.list-group {
      padding-left: 0;
      list-style: none;
      margin: 0;
    }

    ul.list-group .list-item {
      margin-bottom: 10px;
    }

    ul.list-group .list-item a {
      color: white;
      text-decoration: none;
    }

    .logo-top img,
    .logo-bottom img {
      max-width: 100%;
      margin-bottom: 10px;
    }

    .logo-bottom {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      width: 100%;
    }

    /* Media Queries */
    @media (max-width: 768px) {
      .job-card {
        padding: 15px;  
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
      }

      .job-title {
        font-size: 18px;
      }

      .job-location,
      .job-type,
      .job-description {
        font-size: 13px;
      }

      .btn-apply {
        font-size: 12px;
        padding: 8px 16px;
      }

      .footer-top .col-md-3,
      .footer-top .col-md-2 {
        text-align: center;
        margin-bottom: 20px;
      }

      .logo-bottom {
        flex-direction: column;
        align-items: center;
      }
    }

    @media (max-width: 480px) {
      .job-card {
        padding: 10px;
      }

      .job-title {
        font-size: 16px;
      }

      .job-location,
      .job-type,
      .job-description {
        font-size: 12px;
      }

      .btn-apply {
        font-size: 11px;
        padding: 6px 12px;
      }
    }
  </style>

</head>

<body>
  <!-- navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow shadow-sm fixed-top custom-navbar">
    <div class="container-fluid">
      <a href="{{ url('/') }}" class="navbar-brand">
        <img src="assets/img/logoG.png" alt="Digital Creative" class="logo">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse mx-auto" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item mx-3">
            <a class="nav-link fw-bolder @if(Request::is('/')) active @endif" href="/">Beranda</a>
          </li>
          <li class="nav-item dropdown mx-3">
            <a class="nav-link fw-bolder dropdown-toggle @if(Request::is('about')) active @endif" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Tentang Kami
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
              <li><a class="dropdown-item" href="about">Pengelola</a></li>
              <li><a class="dropdown-item" href="kelola">Tata Kelola</a></li>
              <li><a class="dropdown-item" href="publikasi">Publikasi</a></li>
              <li><a class="dropdown-item" href="{{ url('/laporan') }}">Laporan</a></li>
            </ul>
          </li>
          <li class="nav-item mx-3">
            <a class="nav-link fw-bolder @if(Request::is('portfolio')) active @endif" href="galeri">Galeri</a>
          </li>
          <li class="nav-item mx-3">
            <a class="nav-link fw-bolder @if(Request::is('karir')) active @endif" href="karir">Karir</a>
          </li>

          <!-- Hubungi Kami Dropdown -->
            <li class="nav-item mx-3">
          <a class="nav-link fw-bolder @if(Request::is('contact')) active @endif" href="contact">Hubungi Kami</a>
        </li>

        </ul>
      </div>
      <div class="marquee-container ms-auto d-none d-lg-block">
       <div class="marquee">
        <a href="/login" target="_blank" style="text-decoration:none;color:#C62E2E">
        <span>Gratama telah berizin dan diawasi oleh OJK.</span>
  </a>
      </div>
      </div>
    </div>
  </nav>
  <!-- end breadcumbs -->

  <!-- Careers Section -->
  <section class="careers py-5 mt-5">
    <a href="https://wa.me/6287736879970?text=Hello%20there!" class="whatsapp-button" target="_blank">
      <i class="fab fa-whatsapp"></i>
    </a>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="title-container1 text-center">
            <h2 class="fw-bold">Karir</h2>
          </div>
        </div>

        <!-- Job Item -->
        <!-- <div class="col-md-6 col-lg-4 my-4">
          <div class="job-card">
            <h3 class="job-title">Staff Accounting</h3>
            <p class="job-location">Kantor Pusat (SCBD - Jakarta Selatan)</p>
            <p class="job-type"></p>
            <hr>
            <p class="job-description">Pendidikan Minimal D3 Akuntansi.</p>
            <p>Fresh graduate/pengalaman 1 thn</p>
            <p>Single, Penampilan rapih, Usia max 25 thn</p>
            <p>Mahir mengoperasikan komputer (Microsoft Office)</p>
            <p>Teliti, Jujur & Bertanggung jawab</p>
            <hr>
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hrdcv@gratama-finance.co.id&su=Lamaran+Pekerjaan&body=Yth.+HRD%2C%0A%0ASaya+ingin+melamar+pekerjaan+Staff Accounting+di+perusahaan+Anda." class="btn btn-apply" target="_blank">Apply Now</a>
          </div>
        </div>
      </div> -->
    </div>
  </section>


  <!-- footer -->
  <footer>
    <div class="footer-down bg-darker text-white px-5 py-3">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-1"></div>
          <div class="col-md-5">
            <div>&copy; 2025 <strong>PT. Gratama Finance Indonesia</strong>. All Rights Reserved.</div>
          </div>
          <div class="col-md-5 text-end">
            <a href="#" class="text-white mx-2">
            </a>
          </div>
        </div>
      </div>
    </div>
  </footer>
  <!-- end footer  -->

  <!-- to top -->
  <a href="#" class="btn-to-top p-3">
    <i class="fa fa-chevron-up"></i>
  </a>
  <!-- end to top -->

  <script src="assets/vendor/jquery/jquery-3.6.0.min.js"></script>
  <script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/fontawesome/js/all.min.js"></script>
  <script src="assets/vendor/masonry/masonry.pkgd.min.js"></script>
  <script src="assets/vendor/aos/dist/aos.js"></script>
  <script src="assets/vendor/isotope/isotope.pkgd.min.js"></script>
  <script src="assets/js/app.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.js"></script>


  <script>
    document.querySelectorAll('.detail-btn').forEach(button => {
      button.addEventListener('click', () => {
        const detail = button.nextElementSibling;

        // Toggle visibility of the detail
        detail.style.display = detail.style.display === 'block' ? 'none' : 'block';
      });
    });
  </script>



  <script>
    $(document).ready(function() {
      // Menu awalnya tertutup
      let isMenuOpen = false;

      // Toggle menu ketika tombol di-klik
      $('#toggleMenu').click(function() {
        if (isMenuOpen) {
          // Tutup menu
          $('#sideMenu').removeClass('menu-open');
          isMenuOpen = false;
        } else {
          // Buka menu
          $('#sideMenu').addClass('menu-open');
          isMenuOpen = true;
        }
      });

      // Menutup menu jika klik di luar menu
      $(document).click(function(event) {
        // Jika menu terbuka dan klik di luar menu atau tombol
        if (isMenuOpen && !$(event.target).closest('#sideMenu, #toggleMenu').length) {
          $('#sideMenu').removeClass('menu-open');
          isMenuOpen = false;
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {

      // --- This function checks if the device is a touch device ---
      function isTouchDevice() {
        return ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
      }

      if (isTouchDevice()) {
        // --- MOBILE (CLICK) LOGIC ---
        $('.nav-item.dropdown > a').on('click', function(e) {
          // Prevent the link from navigating away
          e.preventDefault();
          // Find the dropdown menu and slide it up or down
          var $dropdownMenu = $(this).next('.dropdown-menu');
          // Close other open menus
          $('.dropdown-menu').not($dropdownMenu).slideUp(200);
          $dropdownMenu.slideToggle(200);
        });

        // --- Close menu when tapping anywhere else on the page ---
        $(document).on('click', function(e) {
          // If the click is NOT inside a dropdown, close all dropdowns
          if (!$(e.target).closest('.nav-item.dropdown').length) {
            $('.dropdown-menu').slideUp(200);
          }
        });

      } else {
        // --- DESKTOP (HOVER) LOGIC ---
        $('.nav-item.dropdown').hover(
          function() {
            // On hover-in, slide down the menu
            $(this).find('.dropdown-menu').stop(true, true).slideDown(200);
          },
          function() {
            // On hover-out, slide up the menu
            $(this).find('.dropdown-menu').stop(true, true).slideUp(200);
          }
        );
      }
    });
  </script>

  <script>
    // Blokir klik kanan di semua gambar
    document.addEventListener('contextmenu', function(e) {
      if (e.target.tagName === 'IMG') {
        e.preventDefault();
      }
    });
  </script>

</body>

</html>

