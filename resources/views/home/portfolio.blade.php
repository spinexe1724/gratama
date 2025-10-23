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
  <!-- aos -->
  <link rel="stylesheet" href="assets/vendor/aos/dist/aos.css">
  <!-- custom css -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- right menu -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@200&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <title>PT. Gratama Finance Indonesia</title>
</head>

<!-- navbar -->

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow shadow-sm fixed-top custom-navbar">
  <div class="container-fluid">
    <a href="{{ url('/') }}" class="navbar-brand">
      <img src="assets/img/logoG.png" alt="Digital Creative" class="logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse mx-auto" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item mx-3">
          <a class="nav-link fw-bolder @if(Request::is('/')) active @endif" href="/">Beranda</a>
        </li>
        <li class="nav-item dropdown mx-3">
          <a class="nav-link fw-bolder dropdown-toggle @if(Request::is('about','kelola','publikasi','laporan')) active @endif" href="#"
            id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
          <a class="nav-link fw-bolder @if(Request::is('galeri')) active @endif" href="galeri">Galeri</a>
        </li>
        <li class="nav-item mx-3">
          <a class="nav-link fw-bolder @if(Request::is('services')) active @endif" href="karir">Karir</a>
        </li>

        <!-- Hubungi Kami Dropdown -->
          <li class="nav-item mx-3">
          <a class="nav-link fw-bolder @if(Request::is('contact')) active @endif" href="contact">Hubungi Kami</a>
        </li>


        <!-- Pengaduan Dropdown -->
        <!-- <li class="nav-item dropdown mx-3">
          <a class="nav-link fw-bolder dropdown-toggle @if(Request::is('pengaduan')) active @endif" href="#"
            id="pengaduanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Pengaduan
          </a>
          <ul class="dropdown-menu" aria-labelledby="pengaduanDropdown">
            <li><a class="dropdown-item" href="pengaduan">Form Pengaduan</a></li>
            <li><a class="dropdown-item" href="faq">FAQ Pengaduan</a></li>
            <li><a class="dropdown-item" href="status-pengaduan">Cek Status</a></li>
          </ul>
        </li> -->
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

  <!-- teams -->
  <div class="teams bg-light py-8">
    <div class="container">
      <div class="title-container">
      </div>
      <div class="title-container text-center">
        <h2 class="fw-bold">Galeri KSKC</h2>
      </div>
      <div class="row mt-4">
        <div class="col-md-12 d-flex justify-content-center">
          <ul class="list-unstyled d-flex portfolio-filters">
            <li data-filter="*" class="py-2 px-4 filter-active text-white">ALL</li>
            <li data-filter=".filter-design" class="py-2 px-4">Video</li>
          </ul>
        </div>
      </div>
      <p class="text-center mt-4"><h5><center>"Bersama, kami membangun kebersamaan dan semangat melalui setiap momen yang berharga."</center></h5></p>
      <div class="video-gallery">
    <div class="title-container text-center">
      </div>
    <div class="gallery-container">
      @foreach ($portfolio as $item)
      <div class="video-item">

        <div class="card">
            <img src="image/{{$item->image}}" type="img">

            <div class="card-content">
              <h3>{{$item->title}}</h3>
                      <p class="timestamp">{{$item->created_at->format('D M Y')}}</p>

</div>
        </div>
        
      </div>
      @endforeach
      
       <!-- The Modal -->
    <div id="imageModal" class="modal">
<i class="fa-solid fa-xmark close-button"></i>      <img class="modal-content" id="modalImage">
    </div>

      
     
     
    </div>
  </div>  
    </div>
    <a href="https://wa.me/6287736879970?text=Hello%20there!" class="whatsapp-button" target="_blank">
  <i class="fab fa-whatsapp"></i>
</a>
  </div>

  <style>
 
        /* --- Card Styling --- */
        .card {
            width: 340px;
            height: 240px;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
        }

        .card:hover {
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease-in-out;
        }

        /* --- Overlay Content --- */
        .card-content {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85), transparent);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            box-sizing: border-box;
            transform: translateY(100%);
            transition: transform 0.4s ease-in-out;
        }

        /* --- Hover Effect --- */
        .card:hover .card-content {
            transform: translateY(0);
        }

        .card:hover img {
            transform: scale(1.1);
        }

        /* --- Text Styling --- */
        .card-content h3 {
            margin: 0;
            font-size: 1.75rem;
            text-shadow: 0 2px 5px rgba(0,0,0,0.5);
        }

        .card-content .timestamp {
            margin-top: 4px;
            font-size: 0.85rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.85);
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }
        
        /* --- Modal Styles --- */
        /* The Modal (background) */
      .modal {
    display: none;
    position: fixed;
    z-index: 963;
    padding-top: 310px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}


        /* Modal Content (the image) */
        .modal-content {
    margin: auto;
    display: block;
    width: 30%;
    height: auto;
    max-width: 60%;
    max-height: 60vh;
    border-radius: 13px;
        }

        /* Add Animation */
        .modal-content {
          animation-name: zoom;
          animation-duration: 0.5s;
        }

        @keyframes zoom {
          from {transform:scale(0)}
          to {transform:scale(1)}
        }

        /* The Close Button */
        .close-button {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }

        .close-button:hover,
        .close-button:focus {
            color: #bbb;
            text-decoration: none;
        }
        
        /* Hide scrollbar when modal is open */
        body.modal-open {
            overflow: cover;
        }
    
 .navbar .dropdown-item:hover {
    background-color: #cccccc;
  }

  .img-fluid {
        pointer-events: none; /* Mencegah drag-and-drop gambar */
        user-select: none;    /* Mencegah pemilihan gambar */
    }
  .navbar-brand img.logo {
    height: 70px;
    width: auto;
    object-fit: contain;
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

    .video-gallery {
      background-color: #f8f9fa;
      padding: 40px 0;
      max-width: 1200px;
      margin: auto;
    }

.card {
  width: 300px;
  height: 200px;
  border: 1px solid #ccc;
  border-radius: 8px;
  overflow: hidden; /* Hides the parts of the image that are outside the card */
}

.card img {
  width: 100%;
  height: 100%;
  object-fit: cover; /* This is the magic property! */
}
    .video-item {
      position: relative;
      object-fit: cover;
      width: 100%;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
      background: #000;
    }

    .video-item video {
      width: 100%;
      height: auto;
      border-radius: 10px;
    }

    .video-item:hover {
      transform: scale(1.05);
    }

    .video-item:hover video {
      transform: scale(1.1);
    }

    @media (max-width: 768px) {
      .gallery-container {
      grid-template-columns: 1fr;
      }
    }
  </style>

  <script>
    
        // Blokir klik kanan di semua gambar
        document.addEventListener('contextmenu', function (e) {
            if (e.target.tagName === 'IMG') {
                e.preventDefault();
            }
          })
  </script>

  <div class="video-gallery">
    <div class="title-container text-center">
        <h2 class="fw-bold">Video KSKC</h2>
      </div>
    <div class="gallery-container">
      <div class="video-item">
        <div class="video-card">
          <video controls>
            <source src="assets/img/videokskc1.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <h3 class="video-title">Peresmian Relokasi KSKC Yogya</h3>
        </div>
      </div>
       <div class="video-item">
        <div class="video-card">
          <video controls>
            <source src="assets/img/GO_DURI_54.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <h3 class="video-title">
            KSKC Duri</h3>
        </div>
        
      </div>
      
     
      <div class="video-item">
        <div class="video-card">
          <video controls>
            <source src="assets/img/GFI 44_Balikpapan.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <h3 class="video-title">KSKC Balikpapan</h3>
        </div>
      </div>
      <div class="video-item">
        <div class="video-card">
          <video controls>
            <source src="assets/img/Samarinda.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <h3 class="video-title">KSKC Samarinda</h3>
        </div>
      </div>
      <div class="video-item">
        <div class="video-card">
          <video controls>
            <source src="assets/img/GO_Banjarmasin.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <h3 class="video-title">KSKC Banjarmasin</h3>
        </div>
      </div>
      <div class="video-item">
        <div class="video-card">
          <video controls>
            <source src="assets/img/MAP_GFI.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>    
          <h3 class="video-title">Gratama Finance Indonesia
          </h3>
        </div>
      </div>
      
    </div>
  </div>  

  <style>
    .teams {
      background-color: #f8f9fa;
      padding: 40px 0;
    }
    .title-container {
    position: relative;
    padding-bottom: 50px;
    }

    .title-container h2 {
      font-size: 28px;
      color: #333;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .portfolio-filters {
      display: flex;
      gap: 15px;
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .portfolio-filters li {
      cursor: pointer;
      padding: 10px 20px;
      border-radius: 20px;
      background-color: #821131;
      color: white;
      transition: background-color 0.3s ease;
    }

    .portfolio-filters li.filter-active {
      background-color: #821131;
    }

    .portfolio-filters li:hover {
      background-color: #0056b3;
    }

    .mansory {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 15px;
    }

    .mansory-item {
      position: relative;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .mansory-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
      border-radius: 10px;
    }

    .mansory-item:hover {
      transform: scale(1.05);
    }

    .mansory-item:hover img {
      transform: scale(1.1);
    }

    .text-center {
      text-align: center;
    }

    .py-5 {
      padding-top: 3rem !important;
      padding-bottom: 3rem !important;
    }

    .mt-4 {
      margin-top: 1.5rem !important;
    }

    .mt-5 {
      margin-top: 3rem !important;
    }

    .bg-light {
      background-color: #f8f9fa !important;
    }

    .container {
      max-width: 1140px;
      margin: 0 auto;
      padding: 0 15px;
    }

    .video-gallery {
      padding: 20px;
      background-color: #f9f9f9;
    }

    .gallery-title {
      text-align: center;
      margin-bottom: 20px;
      color: #007bff;
    }

    .gallery-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }

    .video-item {
      display: flex;
      justify-content: center;
    }

    .video-card {
      background-color: #fff;
      border-radius: 8px;
      padding: 10px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .video-card video {
      width: 100%;
      border-radius: 8px;
    } 

    .video-title {
      margin-top: 10px;
      font-size: 16px;
      color: #333;
      font-weight: bold;
    }
  </style>



  <!-- footer
<footer class="mt-5">
  <div class="footer-top bg-dark text-white p-3">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-3 ">
          <h4 class="fw-bold">{{ $contact->name }}</h4>
          <p>{{ $contact->description }}</p>
          <p><strong>Telp :</strong> {{ $contact->telepon }}</p>
          <p><strong>Email:</strong> {{ $contact->email }}</p>
        </div>
          <div class="col-md-2"></div>

        <div class="col-md-2 mt-5">
          <h4 class="fw-bold">Tautan</h4>
          <ul class="list-group list-unstyled">
            <li class="list-item">
              <a href="/" class="text-decoration-none text-white">
                <i class="fa fa-chevron-right primary"></i> Beranda
              </a>
            </li>
            <li class="list-item">
              <a href="/about" class="text-decoration-none text-white">
                <i class="fa fa-chevron-right primary"></i> Tentang Kami
              </a>
            </li>
            <li class="list-item">
              <a href="/portfolio" class="text-decoration-none text-white">
                <i class="fa fa-chevron-right primary"></i> Galeri
              </a>
            </li>
            <li class="list-item">
              <a href="/contact" class="text-decoration-none text-white">
                <i class="fa fa-chevron-right primary"></i> Hubungi Kami
              </a>
            </li>
          </ul>
        </div>
                  <div class="col-md-2"></div>


        <div class="col-md-3 d-flex flex-column align-items-center">
          <div class="logo-bottom d-flex justify-content-between w-100">
            <img src="assets/img/logoG2.png" alt="Logo G2" class="img-fluid logo-bordered" style="max-width: 100%;">
            
          </div>
          <div class="logo-bottom d-flex justify-content-between w-100">
            <img src="assets/img/laps-logo.png" alt="Logo LAPS" class="img-fluid logo-bordered" style="max-width: 48%;">
            <img src="assets/img/logo-appi.png" alt="Logo APPI" class="img-fluid logo-bordered" style="max-width: 48%;">
          </div>
        </div>
        </div>
      </div>
    </div>
  </div> -->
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

<style>
.footer-top {
    background-image: url('assets/img/194.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 20px 40px;
    position: relative;
    z-index: 1; /* Memastikan konten di atas overlay */
}
.nav-link.active {
    color: #ff4081;
    border-bottom: 4px solid #ff4081;
  }

/* Overlay transparan */
.footer-top::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.85); /* Transparansi 60% */
    z-index: -1; /* Memastikan overlay di bawah konten */
}


.footer-top .container-fluid {
    max-width: 1200px;
    margin: 0 auto; /* Memusatkan kontainer */
}

.footer-top h4, 
.footer-top p {
    margin-bottom: 15px;
    text-align: left; /* Rata kiri */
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

@media (max-width: 768px) {
    .footer-top .col-md-3, 
    .footer-top .col-md-2 {
        text-align: left;
        margin-bottom: 20px;
    }

    .logo-bottom {
        flex-direction: column;
        align-items: center;
    }
    
}
</style>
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
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.js"></script>
  
  <script>
document.addEventListener('DOMContentLoaded', function() {
    // Get modal elements
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const closeBtn = document.querySelector('.close-button');

    // Get all card elements that contain images
    const imageCards = document.querySelectorAll('.gallery-container .card');

    // Loop through each card and add a click event listener
    imageCards.forEach(card => {
        card.addEventListener('click', function() {
            const img = this.querySelector('img');
            if (img) { // Check if an image exists in the card
                modal.style.display = "block";
                modalImg.src = img.src;
                document.body.classList.add('modal-open'); // Prevent background scrolling
            }
        });
    });

    // Function to close the modal
    function closeModal() {
        modal.style.display = "none";
        document.body.classList.remove('modal-open');
    }

    // When the user clicks on <span> (x), close the modal
    if (closeBtn) {
        closeBtn.onclick = function() {
            closeModal();
        }
    }

    // When the user clicks anywhere outside of the modal content, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
    }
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
document.addEventListener('DOMContentLoaded', (event) => {
    const videos = document.querySelectorAll('video');
    videos.forEach(video => {
        video.addEventListener('play', () => {
            videos.forEach(otherVideo => {
                if (otherVideo !== video) {
                    otherVideo.pause();
                }
            });
        });
    });
});
</script>
</body>

</html>