<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logogratamaIcon.png') }}">
    <title>PT. Gratama Finance Indonesia</title>

    <!-- Bootstrap CSS from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Local & Other Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/aos/dist/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">

    <!-- Inline Styles -->
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        #content-container {
            flex: 1 0 auto;
            margin-top: 100px;
        }
        .card {
            transition: transform 0.2s ease-in-out;
            margin-bottom: 1.5rem;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
        .navbar {
            border-radius: 0 0 100px 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        .navbar-brand img {
            height: 70px;
            width: auto;
            object-fit: contain;
        }
        .dropdown-menu li a:hover {
  background-color: #f1f1f1; /* Light grey background on hover */
}
/* Show the dropdown menu on hover of the parent */
.dropdown:hover .dropdown-menu {
  display: block;
}
  .navbar-nav {
    display: flex;
    align-items: center;
  }
 .nav-item {
    margin: 0 10px;
  }

  .nav-link {
    padding: 10px 15px;

  }

  .nav-link.active {
    color: #ff4081;
    border-bottom: 4px solid #ff4081;
  }

        .marquee-container {
            overflow: hidden;
            white-space: nowrap;
            width: 250px;
            padding: 5px 0;
            font-style: italic;
        }
        .marquee {
            display: inline-block;
            animation: marquee 15s linear infinite;
            font-weight: bold;
            font-size: 14px;
            color: #C62E2E;
        }
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        /* Style baru untuk gambar yang bisa diklik */
        .card-img-clickable {
            cursor: pointer;
            height: 200px;
            object-fit: contain;
            padding: 1rem;
        }
        .logo {
    height: 70px;
    width: auto;
    object-fit: contain;
  }
   .navbar .dropdown-menu {
    border-radius: 0 0 15px 15px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    display: none; /* Sembunyikan menu dropdown secara default */
  }

  .navbar .dropdown-item:hover {
    background-color: #cccccc;
  }

  .navbar-brand img,
  .logo {
    height:  70px;
    width: auto;
    object-fit: contain;
  }

  .custom-navbar {
    background-color: #ffffff;
    opacity: 1;
    width: 100%;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000; /* Pastikan navbar selalu di atas */
}
 @media (max-width: 991px) {
    .navbar-nav {
      flex-direction: column;
      text-align: center;
    }
    .nav-item {
      margin: 5px 0;
    }
    .marquee-container {
      display: none;
    }
      #content-container {
                margin-top: 120px !important; /* Tambahkan jarak lebih besar di mode mobile */
            }
  }

  /* Tambahkan di dalam tag <style> atau file CSS Anda */
@media (max-width: 768px) {
  .marquee-container {
    display: none;
  }
  ul.list-group .list-item {
    margin-left: 10px;
}
  #content-container {
                margin-top: 120px !important; /* Tambahkan jarak lebih besar di mode mobile */
            }
}
    </style>
</head>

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
          <a class="nav-link fw-bolder dropdown-toggle @if(Request::is('about')) active @endif" href="#"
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
          <a class="nav-link fw-bolder @if(Request::is('portfolio')) active @endif" href="galeri">Galeri</a>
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
   <div class="marquee">
        <a href="/login" target="_blank" style="text-decoration:none;color:#C62E2E">
        <span>Gratama telah berizin dan diawasi oleh OJK.</span>
  </a>
      </div>
    </div>
  </div>
</nav>

    <div id="content-container" class="container">
        <div class="title-container text-center mb-4">
            <h2 class="fw-bold">LAPORAN</h2>
        </div>

        <div class="row justify-content-center">
            {{-- Filter collection to only show categories that have reports --}}
            @forelse ($kategories->filter(fn($kategori) => $kategori->laporans->isNotEmpty()) as $kategori)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        {{-- Check if the category and its image exist --}}
                        @if($kategori->image)
                            <img src="{{ asset('image/' . $kategori->image) }}" 
                                 class="card-img-top card-img-clickable" 
                                 alt="{{ $kategori->nama_kategori }}"
                                 data-bs-toggle="modal"
                                 data-bs-target="#laporanModal"
                                 data-kategori-nama="{{ $kategori->nama_kategori }}"
                                 data-laporans="{{ json_encode($kategori->laporans) }}">
                        @endif
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">{{ $kategori->nama_kategori }}</h5>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col">
                    <div class="alert alert-info text-center">
                        Tidak ada data kategori laporan yang tersedia.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="laporanModal" tabindex="-1" aria-labelledby="laporanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="laporanModalLabel">Daftar Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="modal-content-area">
                        <p>Loading...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-down bg-darker text-white px-5 py-3 mt-auto">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div>&copy; {{ date('Y') }} <strong>PT. Gratama Finance Indonesia</strong>. All Rights Reserved.</div>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/6287736879970?" class="whatsapp-button" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Core JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vendor JS -->
    <script src="{{ asset('assets/vendor/aos/dist/aos.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <!-- Page Specific Script -->
    <script>
        $(document).ready(function() {
            
            // Dropdown hover effect
            $('.nav-item.dropdown').hover(
                function() { $(this).find('.dropdown-menu').stop(true, true).slideDown(200); },
                function() { $(this).find('.dropdown-menu').stop(true, true).slideUp(200); }
            );

            // Modal Logic
            const storageBaseUrl = "{{ url('storage') }}"; // Base URL for storage
            const laporanModal = document.getElementById('laporanModal');
            if (laporanModal) {
                laporanModal.addEventListener('show.bs.modal', function (event) {
                    const triggerImage = event.relatedTarget;
                    
                    const kategoriNama = triggerImage.getAttribute('data-kategori-nama');
                    const laporansJson = triggerImage.getAttribute('data-laporans');
                    const laporans = JSON.parse(laporansJson);

                    const modalTitle = laporanModal.querySelector('.modal-title');
                    modalTitle.textContent = 'Daftar Laporan: ' + kategoriNama;

                    const contentArea = laporanModal.querySelector('#modal-content-area');
                    let modalContentHtml = '';

                    if (laporans && laporans.length > 0) {
                        modalContentHtml = '<ul class="list-group">';
                        laporans.forEach(laporan => {
                            // Buat URL download yang benar
                            const downloadUrl = `${storageBaseUrl}/${laporan.isi}`;
                            
                            modalContentHtml += `
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        {{-- Tampilkan judul laporan, bukan lagi ID --}}
                                        <strong class="d-block">${laporan.judul}</strong> 
                                    </div>
                                    <a href="${downloadUrl}" class="btn btn-success btn-sm" download>
                                        <i class="fas fa-download me-1"></i> Download
                                    </a>
                                </li>
                            `;
                        });
                        modalContentHtml += '</ul>';
                    } else {
                        modalContentHtml = '<p>Tidak ada laporan yang tersedia untuk kategori ini.</p>';
                    }

                    contentArea.innerHTML = modalContentHtml;
                });
            }

            // Block right-click on images
            document.addEventListener('contextmenu', function(e) {
                if (e.target.tagName === 'IMG') {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>

