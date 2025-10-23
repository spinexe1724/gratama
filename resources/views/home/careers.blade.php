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

    /* --- PERUBAHAN CSS UNTUK 3-KOLOM --- */
    .job-card {
      display: flex;
      /* DIUBAH: Menjadi 'row' untuk tata letak horizontal */
      flex-direction: row;
      /* HAPUS: justify-content-between agar flex-grow bisa bekerja */
      /* justify-content: space-between; */
      /* DIUBAH: dari 'center' ke 'flex-start' agar kolom 1 bisa wrap ke bawah */
      align-items: flex-start;
      background-color: #ffffff;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      width: 100%;
      /* HAPUS: height: 100% tidak lagi relevan */
    }
    /* --- AKHIR PERUBAHAN --- */


    .job-card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
    }

    .job-title {
      font-size: 20px;
      color: #333;
      font-weight: bold;
      margin-bottom: 0.25rem;
      /* DIUBAH: Mengurangi margin bawah */
      text-align: left;
      /* DIUBAH: Rata kiri */
      /* Agar teks lebih rapi */
    }

    .job-location,
    .job-type,
    .job-description {
      color: #555;
      font-size: 14px;
      margin: 0; /* DIUBAH: Menghapus margin vertikal untuk merapatkan gap */
      text-align: left;
      /* DIUBAH: Rata kiri */
      overflow-wrap: break-word; /* Memastikan teks panjang bisa wrap */
      /* word-break: break-all; <-- DIHAPUS DARI SINI */
      /* Sesuaikan dengan card */
    }
    
    /* BARU: Aturan SANGAT SPESIFIK untuk .job-location 
      Ini akan memaksa teks panjang (tanpa spasi) untuk patah/turun baris 
    */
    /* DIUBAH: Nama kelas diganti menjadi .job-card-info-col */
    .job-card-info-col .job-location {
        word-break: break-all;
        overflow-wrap: break-word; /* Jaga-jaga */
        white-space: normal !important; /* BARU: Memaksa teks untuk wrap, mengabaikan aturan lain */
    }


    /* HAPUS: Style .job-card-right-col .job-type tidak lagi digunakan */
    /* .job-card-right-col .job-type {
      text-align: right;
    } */

    /* DIUBAH: Kolom 1 (Info) - Fleksibel */
    .job-card-info-col {
      flex-grow: 1; /* Ambil semua sisa ruang */
      flex-shrink: 1; /* Boleh menyusut */
      min-width: 0; /* Mencegah overflow aneh pada flex item */
      margin-right: 1.5rem; /* Jarak ke kolom 2 */
    }

    /* HAPUS: Style untuk .job-card-col-2 tidak lagi digunakan */
    /* .job-card-col-2 {
      flex-shrink: 0;
      text-align: left;
      margin: 0 1.5rem;
    } */
    
    /* DIUBAH: Kolom Tombol - Tetap */
    .job-card-button-col {
        flex-shrink: 0; /* Jangan menyusut */
        /* BARU: Menyelaraskan tombol ke tengah secara vertikal dengan grid 2x2 */
        align-self: center;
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
      /* margin-top: auto; */
      /* HAPUS: Tidak lagi relevan di layout baru */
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
      border: none;
      /* Ensure button styling is consistent */
      cursor: pointer;
      /* Show pointer on hover for button */
      flex-shrink: 0;
      /* BARU: Mencegah tombol menyusut */
    }

    .btn-apply:hover {
      background-color: #0056b3;
      color: #fff;
      /* Ensure text color remains white on hover */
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
.col-md-6{
    margin-bottom: -1rem !important;
}
    ul.list-group .list-item {
      margin-bottom: 10px;
    }

    ul.list-group .list-item a {
      color: white;
      text-decoration: none;
    }

    .navbar .dropdown-item:hover {
      background-color: #cccccc;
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

    /* ADDED: Style for modal content to respect newlines */
    #modal-job-qualification,
    #modal-job-description {
      white-space: pre-wrap;
      /* This will respect newlines and wrap text */
      word-wrap: break-word;
      /* Ensure long words break */
      line-height: 1;
      /* DIUBAH: Memperkecil jarak antar baris */
    }

    /* --- HAPUS: Style untuk modal job details --- */
    /* .modal-job-details {
      display: flex;
      flex-wrap: wrap;
      margin-bottom: 0.5rem;
    }

    .modal-job-details p {
      margin-bottom: 0.25rem;
      margin-right: 1.5rem;
    }

    .modal-job-details p:last-child {
      margin-right: 0;
    } */
    /* --- AKHIR PERUBAHAN --- */


    /* --- BARU DITAMBAHKAN --- */
    /* Styling untuk judul modal */
    #jobDetailModalLabel {
      font-size: 1.75rem;
      /* Lebih besar dari h5 standar (1.25rem) */
      font-weight: 700;
      /* Tebal */
    }

    /* Styling untuk sub-judul di dalam modal (Kualifikasi, Deskripsi) */
    .modal-body h4 {
      font-size: 1.15rem;
      /* Lebih kecil dari h4 standar (1.5rem) */
    }
    /* --- AKHIR TAMBAHAN --- */
    
    /* BARU: Penyesuaian untuk kolom kanan modal */
    .modal-right-col p {
        margin-bottom: 0; /* Hapus margin bawah p */
    }
    .modal-right-col h4 {
        margin-bottom: 0.25rem; /* Sedikit margin bawah untuk h4 */
    }
    .modal-right-col div {
        margin-bottom: 1rem; /* Jarak antar grup (Lokasi, Divisi, dll) */
    }


    /* Media Queries */
    @media (max-width: 768px) {

      /* --- PERUBAHAN CSS MEDIA QUERY --- */
      .job-card {
        padding: 15px;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
        /* DIUBAH: Mengembalikan ke 'column' di mobile */
        flex-direction: column;
        /* DIUBAH: Membuat item rata kiri dan full-width */
        align-items: stretch !important;
      }

      /* HAPUS: Aturan .job-card .d-flex tidak lagi digunakan */
      /* .job-card .d-flex {
        flex-direction: column;
        align-items: stretch !important;
      } */
      
      /* DIUBAH: Reset margin untuk col-info di mobile */
      .job-card-info-col {
          margin-right: 0;
      }

      /* HAPUS: Aturan untuk .job-card-col-2 di mobile */
      /* .job-card-col-2 {
        text-align: left !important;
        margin-top: 1rem;
        margin-left: 0; 
        margin-right: 0; 
      } */
      
      /* DIUBAH: Aturan untuk .job-card-button-col di mobile */
      .job-card-button-col {
          margin-top: 1rem;
          align-self: unset; /* BARU: Reset align-self di mobile */
      }

      /* HAPUS: Aturan .job-card-right-col tidak lagi digunakan */
      /* .job-card .job-card-right-col { ... } */
      /* .job-card-right-col .job-type { ... } */
      
      /* HAPUS: Aturan ini sekarang ditangani oleh .job-card-button-col */
      /* .job-card .btn-apply {
        margin-top: 1rem;
      } */
      /* --- AKHIR PERUBAHAN --- */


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

      /* HAPUS: Aturan modal-job-details tidak ada lagi */
      /* .modal-job-details {
        flex-direction: column;
      }
      .modal-job-details p {
        margin-right: 0;
      } */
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
      <!-- DIUBAH: Menghapus 'justify-content-center' agar col-12 bisa sejajar penuh -->
      <div class="row">
        <div class="col-12">
          <div class="title-container1 text-center">
            <h2 class="fw-bold">Karir</h2>
          </div>
        </div>

        <!-- Job Item -->
        @foreach ($career as $item)
        <!-- DIUBAH: Kelas kolom diubah menjadi col-12 dan my-4 menjadi my-3 untuk mengurangi gap -->
        <div class="col-12 my-2">

          <!-- --- PERUBAHAN STRUKTUR HTML KARTU --- -->
          <!-- .job-card sekarang menjadi flex container (row) -->
          <div class="job-card">

            <!-- DIUBAH: Kolom 1: Seluruh Info Teks -->
            <div class="job-card-info-col">
              <h3 class="job-title">{{$item->title}}</h3>
              
              <!-- BARU: Grid 2x2 untuk detail -->
              <div class="row mt-2 gy-1"> <!-- DIUBAH: Menambahkan gy-1 untuk gutter vertikal kecil -->
                <div class="col-md-6">
                  <p class="job-location">Penempatan : {{$item->location}}</p>
                </div>
                <div class="col-md-6">
                  <p class="job-type">{{$item->penempatan ?? 'N/A'}}</p>
                </div>
                <div class="col-md-6">
                  <!-- DIUBAH: Menggunakan variabel date_expired -->
                  <p class="job-location">Dibutuhkan : {{$item->open_date ?? 'N/A'}}</p>
                </div>
                <div class="col-md-6">
                  <p class="job-type">Pendidikan: {{$item->education ?? 'N/A'}}</p>
                </div>
              </div>
            </div>

            <!-- HAPUS: Kolom 2 (Divisi/Pendidikan) dipindahkan ke dalam Kolom 1 -->
            
            <!-- DIUBAH: Kolom 3 (Tombol) -->
            <div class="job-card-button-col">
              <button type="button" class="btn btn-apply" data-bs-toggle="modal" data-bs-target="#jobDetailModal" 
                data-bs-title="{{$item->title}}" 
                data-bs-qualification="{{$item->qualification ?? 'Kualifikasi tidak dicantumkan.'}}" 
                data-bs-description="{{$item->job_description}}" 
                data-bs-apply-link="https://mail.google.com/mail/?view=cm&fs=1&to=hrdcv@gratama-finance.co.id&su=Lamaran+Pekerjaan&body=Yth.+HRD%2C%0A%0ASaya+ingin+melamar+pekerjaan+{{$item->title}}+di+perusahaan+Anda." 
                data-bs-location="{{$item->location}}" 
                data-bs-division="{{$item->division ?? 'N/A'}}" 
                data-bs-expired="{{$item->penempatan ?? 'N/A'}}" 
                data-bs-education="{{$item->education ?? 'N/A'}}">
                Details
              </button>
            </div>

          </div>
          <!-- --- AKHIR PERUBAHAN --- -->

        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ADDED: Job Detail Modal (Struktur tidak berubah) -->
  <div class="modal fade" id="jobDetailModal" tabindex="-1" aria-labelledby="jobDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <!-- Title will be set by JavaScript -->
          <h5 class="modal-title" id="jobDetailModalLabel">Detail Pekerjaan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <!-- --- DIUBAH: Struktur Modal Body --- -->
        <div class="modal-body">
          
          <!-- Bagian 1: Deskripsi Pekerjaan (Sesuai gambar "Tentang Pekerjaan") -->
          <h4 class="fw-bold">Tentang Pekerjaan</h4>
          <p id="modal-job-description"></p>
          <hr>
          
          <!-- Bagian 2: Layout 2 Kolom -->
          <div class="row">
            
            <!-- Kolom Kiri: Kualifikasi (Sesuai gambar "Persyaratan") -->
            <div class="col-md-8">
              <h4 class="fw-bold">Persyaratan</h4>
              <p id="modal-job-qualification"></p>
            </div>
            
            <!-- Kolom Kanan: Info Tambahan -->
            <div class="col-md-4 modal-right-col">
              <div>
                <h4 class="fw-bold">Divisi</h4>
                <p><span id="modal-job-division"></span></p>
              </div>
              <div>
                <h4 class="fw-bold">Lokasi Penempatan</h4>
                <p><span id="modal-job-location"></span></p>
              </div>
              <div>
                <h4 class="fw-bold">Pendidikan</h4>
                <p><span id="modal-job-education"></span></p>
              </div>
              <div>
                <h4 class="fw-bold">Penempatan</h4>
                <p><span id="modal-job-expired"></span></p>
              </div>
            </div>
            
          </div>
          
        </div>
        <!-- --- AKHIR PERUBAHAN MODAL BODY --- -->
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <!-- DIUBAH: Teks tombol Apply Now menjadi Lamar -->
          <a href="#" id="modal-apply-now" class="btn btn-apply" target="_blank">Lamar</a>
        </div>
      </div>
    </div>
  </div>
  <!-- End Modal -->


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
  <!-- DIUBAH: Memperbaiki kesalahan ketik 'assets_vendor' menjadi 'assets/vendor' -->
  <script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/fontawesome/js/all.min.js"></script>
  <script src="assets/vendor/masonry/masonry.pkgd.min.js"></script>
  <script src="assets/vendor/aos/dist/aos.js"></script>
  <script src="assets/vendor/isotope/isotope.pkgd.min.js"></script>
  <script src="assets/js/app.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.js"></script>

  <!-- UPDATED: JavaScript to populate modal (Tidak ada perubahan di sini) -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var jobDetailModal = document.getElementById('jobDetailModal');
      if (jobDetailModal) {
        // Listen for the modal being shown
        jobDetailModal.addEventListener('show.bs.modal', function(event) {
          // Button that triggered the modal
          var button = event.relatedTarget;

          // Extract info from data-bs-* attributes
          var title = button.getAttribute('data-bs-title');
          var qualification = button.getAttribute('data-bs-qualification');
          var description = button.getAttribute('data-bs-description');
          var applyLink = button.getAttribute('data-bs-apply-link');
          var location = button.getAttribute('data-bs-location'); // New
          var division = button.getAttribute('data-bs-division'); // New
          var expired = button.getAttribute('data-bs-expired'); // New
          var education = button.getAttribute('data-bs-education'); // BARU

          // Update the modal's content
          var modalTitle = jobDetailModal.querySelector('.modal-title');
          var modalQualification = jobDetailModal.querySelector('#modal-job-qualification');
          var modalDescription = jobDetailModal.querySelector('#modal-job-description');
          var modalApplyBtn = jobDetailModal.querySelector('#modal-apply-now');
          var modalLocation = jobDetailModal.querySelector('#modal-job-location'); // New
          var modalDivision = jobDetailModal.querySelector('#modal-job-division'); // New
          var modalExpired = jobDetailModal.querySelector('#modal-job-expired'); // New
          var modalEducation = jobDetailModal.querySelector('#modal-job-education'); // BARU


          // Set the text content
          modalTitle.textContent = title;
          modalQualification.textContent = qualification;
          modalDescription.textContent = description;
          modalLocation.textContent = location; // New
          modalDivision.textContent = division; // New
          modalExpired.textContent = expired; // New
          modalEducation.textContent = education; // BARU

          // Set the "Apply Now" button's link
          modalApplyBtn.href = applyLink;
        });
      }
    });
  </script>

  <script>
    document.querySelectorAll('.detail-btn').forEach(button => {
      button.addEventListener('click', () => {
        const detail = button.nextElementSibling;

        // Toggle visibility of the detail
        // DIUBAH: Memperbaiki kesalahan sintaks 'none : 'block' menjadi 'none' : 'block'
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
          // PERBAIKAN: Mengganti e.T menjadi e.target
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

