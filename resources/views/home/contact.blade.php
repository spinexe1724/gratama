<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logogratamaIcon.png') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/dist/css/bootstrap.min.css" />
    <!-- fontawesome -->
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <!-- aos -->
    <link rel="stylesheet" href="assets/vendor/aos/dist/aos.css">
    <!-- custom css -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
     <!-- right menu -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@200&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        #map {
            height: 500px;
            width: 100%;
        }
          .navbar-brand img,
  .logo {
    height: 70px;
    width: auto;
    object-fit: contain;
  }
    </style>

    <title>PT. Gratama Finance Indonesia</title>


<body>
    <!-- navbar -->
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
    <!-- end navbar -->

    <!-- breadcumbs  -->
    <div class="breadcumbs py-1">
        <div class="container">
            <!-- <div class="d-flex justify-content-between align-items-center text-white">
                <h2>Contact</h2>
                <ol class="d-flex list-unstyled">
                    <li>Beranda</li>
                    <li>Hubungi Kami</li>
                </ol>
            </div> -->
        </div>
    </div>
    <!-- end breadcumbs -->

    <!-- contact -->

    <div class="contact mb-5">
        <!-- <div class="maps">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2984422314157!2d106.80011989269681!3d-6.224323848825773!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f151d39060cf%3A0x2c8a30f63cb1757d!2sPlaza%20Asia!5e0!3m2!1sid!2sid!4v1725617383481!5m2!1sid!2sid"
                width="1900" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div> -->
        <div class="container-1 mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 shadow shadow-sm">
                        <div class="card-body">
                            <div class="container">
                                <center>
                                    <h1>Lokasi Kantor Selain Kantor Cabang</h1>
                                </center>
                                <div id="map"></div>

                                <!-- Leaflet JavaScript -->
                                <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                                <style>
        #map {
            height: 500px; /* Tentukan tinggi peta */
            border-radius: 25px; /* Melengkungkan sudut */
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2); /* Tambahkan bayangan jika diinginkan */
        }
</style>
                                <script>

                                    var redIcon = new L.Icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png', // Bayangan standar leaflet
    iconSize: [25, 41],     // Ukuran ikon
    iconAnchor: [12, 41],   // Titik di ikon yang sesuai dengan koordinat peta
    popupAnchor: [1, -34],  // Titik relatif ke iconAnchor tempat popup akan muncul
    shadowSize: [41, 41]    // Ukuran bayangan
});
  var isMobile = window.innerWidth <= 768;
        
        // Set the initial zoom level based on the device type
        // Zoom level 4 is more zoomed out for mobile, 5 is for desktop
        var initialZoom = isMobile ? 3 : 5;


                                    // Inisialisasi peta dan set view ke Indonesia
                                    var map = L.map('map', {
                                        zoomControl: false
                                    }).setView([-2.5489, 117.0149], initialZoom);


                                    // Tambahkan tile layer ke peta
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '© OpenStreetMap contributors'
                                    }).addTo(map);

                                    // Data alamat Kantor KSKC (latitude, longitude, dan nama)
                                    var cabang = [{
                                             lat: -6.22537058243089,
                                            lon: 106.80509516765372,
                                            title:"Kantor Pusat",
                                            name: "Jl. Jend. Sudirman Kav.59, Senayan Kec. Kebayoran Baru, Jakarta Selatan.",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.22537058243089,106.80509516765372" // Added this line

                                        },
                                        {
                                            lat: -7.2838352,
                                            lon: 112.7777819,
                                            title:"KSKC Surabaya",
                                            name: "Ruko Darmo Park 1 Blok 1B No. 7 Kel. Dukuh Pakis, Kec. Sawahan, Kota Surabaya, Jawa Timur. 60224",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.2838352,112.7777819" // Added this line

                                        },
                                        {
                                            lat: -6.9413703,
                                            lon: 107.6563096,
                                            title:"KSKC Bandung",
                                            name: "Ruko Metro Trade Center Blok D No. 19 Jl. Soekarno Hatta No. 590, Buah Batu, Suka Jadei, Jawa Barat, 40286.",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.9413703,107.6563096" // Added this line

                                        },
                                        {
                                            lat: -5.1601724,
                                            lon: 119.4464177,
                                            title:"KSKC Makassar",
                                            name: "Jl. Adiyaksa Lama No. 20 Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan. 90221",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-5.1601724,119.4464177" // Added this line

                                        },
                                        {
                                            lat: -6.2473894,
                                            lon: 106.9688129,
                                            title:"KSKC Bekasi",
                                            name: "Ruko Duta Permai Blok A1 A2 Jl. Kh. Noer Ali, RT 005/006A, Kel. Jakasampurna, Kec. Bekasi Barat,  Kota Bekasi, Jawa Barat. 17145",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.2473894,106.9688129" // Added this line

                                        },
                                        {
                                            lat: -6.5997054,
                                            lon: 106.8176691,
                                            title:"KSKC Bogor",
                                            name: "JL.Kol. Ahmad Syam Rt.04/Rw.06 Kp.Sawah, kel.Tanah Baru, kec.Bogor Utara, Bogor, 16154",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.5997054,106.8176691" // Added this line

                                        },
                                        {
                                            lat: -6.2956631,
                                            lon: 107.150167,
                                            title:"KSKC Cikarang",
                                            name: "Kawasan Industri Jababeka Tahap II Ruko Metro Boulevard Blok A-22, kel. Pasirkali, kec. Cikarang Selatan, Bekasi, Jawa Barat, 17530",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.2956631,107.150167" // Added this line

                                        },
                                        {
                                            lat: -6.711259,
                                            lon: 108.5453417,
                                            title:"KSKC Cirebon",
                                            name: "JL. Tuparev Ruko Cirebon Bisnis Center Blok B.4 Ds.Kertawinangun, kec.Kedaung kab.Cirebon, Jawa Barat, 45153",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.711259,108.5453417" // Added this line

                                        },
                                        {
                                            lat: -6.403747,
                                            lon: 106.8361516,
                                            title:"KSKC Depok",
                                            name: "Ruko Sukmajaya Jl.Tole Iskandar No.34 Kav.11, kel. Sukmajaya, Depok, Jawa Barat, 16412",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.403747,106.8361516" // Added this line
                                        },
                                        {
                                            lat: -6.2439008,
                                            lon: 106.5218335,
                                            title:"KSKC Cikupa",
                                            name: "Jl.Citra Raya Utama Timur, Ruko Mardi Grass Blok KC.02 No.02, Cikupa, Banten, kota Tangerang, 15710",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.2439008,106.5218335" // Added this line
                                        },
                                        {
                                            lat: -6.1997662,
                                            lon: 106.6180957,
                                            title:"KSKC Tangerang",
                                            name: "Jl.Raya Imam Bonjol, Ruko Victoria Park Blok A2 No.50, kel.Bojong Jaya, Kec.karawaci, Tangerang, Banten, 15116",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.1997662,106.6180957" // Added this line
                                        },
                                        {
                                            lat: -6.9884874,
                                            lon: 110.4289889,
                                            title:"KSKC Semarang",
                                            name: "Jl.MT. Haryono 517 J (Stadion Utara), kel.Karangkidul, kec.Semarang Tengah, Semarang, 50241",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.9884874,110.4289889" // Added this line
                                        },
                                        {
                                            lat: -7.4161099,
                                            lon: 109.2348229,
                                            title:"KSKC Purwokerto",
                                            name: "JL.Ruko Karang Kobar Simpang Dr.Angka RT.01 RW.08, kel.sokanegara, kec.Purwokerto Timur, Purwokerto, Jawa Tengah, 53115",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.4161099,109.2348229" // Added this line
                                        },
                                        {
                                            lat: -7.559166,
                                            lon: 110.7982125,
                                            title:"KSKC Solo",
                                            name: "Jl. Rajawali I Ruko Blok B10 Pasar Raya, kel.Gentan, kecBaki, Surakarta Solo, 57194",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.559166,110.7982125" // Added this line

                                        },
                                        {
                                            lat: -6.8803901,
                                            lon: 109.1336577,
                                            title:"KSKC Tegal",
                                            name: "Ruko Sultan Square N0.11, JL. Sultan Agung, Tegal Timur, Slerok, 52125",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.8803901,109.1336577" // Added this line
                                        },
                                        {
                                            lat: -8.2281349,
                                            lon: 114.3583992,
                                            title:"KSKC Banyuwangi",
                                            name: "Jl. Agus Salim No 07, Tamanbaru, Banyuwangi, Jawa Timur, 68417",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-8.2281349,114.3583992" // Added this line

                                        },
                                        {
                                            lat: -8.174053,
                                            lon: 113.6354294,
                                            title:"KSKC Jember",
                                            name: "Jl.Gatot Subroto No.40, kel.kepatihan, kec.kaliwates, Jember, Jawa Timur, 68131,",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-8.174053,113.6354294" // Added this line
                                        },
                                        {
                                            lat: -7.8133869,
                                            lon: 112.0052636,
                                            title:"KSKC Kediri",
                                            name: "Ruko Brawijaya 44 No.24 JL.Brawijaya, kel.Pocanan, kec.Kota Kediri, Kediri, Jawa Timur 23372",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.8133869,112.0052636" // Added this line
                                        },
                                    
                                        {
                                            lat: -7.9648235,
                                            lon: 112.6316488,
                                            title:"KSKC Malang",
                                            name: "Jl.W.R Supratman C2 KAV.1 RT.01 RW.02, Kel.Rampal Claket, Kec. Klojen, Malang, Jawa Timur, 65111,",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.9648235,112.6316488" // Added this line
                                        },
                                        {
                                            lat: -7.514872,
                                            lon: 112.4306125,
                                            title:"KSKC Mojokerto",
                                            name: "Jl.Jayanegara No.199 A, Kel.Banjaragung, Kec.Puri, Kab.MOJOKERTO, Jawa Timur, 61363",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.514872,112.4306125" // Added this line
                                        },
                                        {
                                            lat: -7.455362,
                                            lon: 112.714741,
                                            title:"KSKC Sidoarjo",
                                            name: "Jl. Diponegoro No. 83 Kel. Lemahputro, Kec. Sidoarjo, Kab. Sidoarjo, Jawa Timur. 61213",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.455362,112.714741" // Corrected longitude
                                        },
                                        {
                                            lat: -7.2838352,
                                            lon: 112.7777819,
                                            title:"KSKC Surabaya",
                                            name: "Ruko Darmo Park 1 Blok 1B No. 7 Kel. Dukuh Pakis, Kec. Sawahan, Kota Surabaya, Jawa Timur. 60224",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.2838352,112.7777819" // Added this line

                                        },
                                        {
                                            lat: -7.2838352,
                                            lon: 112.7777819,
                                            title:"KSKC Surabaya 2",
                                            name: "Ruko Mega Galaxy Jl. Ir. Soekarno Blok 16 C No. 20 Kel. Klampis Ngasem, Kec. Sukolilo, Kota Surabaya, Jawa Timur. 60116",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.2838352,112.7777819" // Added this line
                                        },
                                        {
                                            lat: -7.7990271,
                                            lon: 110.3705421,
                                            title:"KSKC Yogyakarta",
                                            name: "JL. Gajah Mada No.21-23, kel.Pakulaman, Kec.Porwokinanti, Yogyakarta, 55112",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.7990271,110.3705421" // Added this line
                                        },
                                        {
                                            lat: -8.6759889,
                                            lon: 115.2158387,
                                            title:"KSKC Denpasar",
                                            name: "Pertokoan Sudirman Agung Blok C No.19, Dauh Puri Klod, Kec. Denpasar Bar, Kota Denpasar, Bali 80113",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-8.6759889,115.2158387" // Added this line
                                        },
                                        {
                                            lat: -1.6248007,
                                            lon: 103.5944267,
                                            title:"KSKC Jambi",
                                            name: "JL. Sunan Giri No.99, Kec.Kota Baru, kel.Simpang Tiga Sipin, Jambi, 36126",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-1.6248007,103.5944267" // Added this line
                                        },
                                        {
                                            lat: -4.1164921,
                                            lon: 104.1772898,
                                            title:"KSKC Baturaja",
                                            name: "Jl. Dr. Moh Hatta No. 1067 A, RT. 18/05 Kel. Kemalaraja, Kec. Baturaja, Kab. Ogan Komring Ulu, Sumatera Selatan. 3211",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-4.1164921,104.1772898"
                                        },
                                        {
                                            lat: -0.9342018,
                                            lon: 100.3631127,
                                            title:"KSKC Padang",
                                            name: "Jl. Kis Mangunsarkoro No. 3C Kel. Jati Baru, Kec. Padang Timur, Kota Padang, Sumatera Barat. 25129",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-0.9342018,100.3631127"
                                        },
                                        {
                                            lat: -3.80277,
                                            lon: 102.273939,
                                            title:"KSKC Bengkulu",
                                            name: "Jl. Flamboyan Raya No. 39, RT. 16/05 Kel. Kebun Kenanga, Kec. Ratu Agung, Kota Bengkulu, Bengkulu. 38223",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-3.80277,102.273939"
                                        },
                                        {
                                            lat: -2.1925779,
                                            lon: 106.1019844,
                                            title:"KSKC Bangka",
                                            name: "Jl. Soekarno Hatta No. 18, RT. 09/03 Kel. Bukit Besar, Kec. Girimaya, Kota Pangkalpinang, Bangka Belitung. 33146",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-2.1925779,106.1019844"
                                        },
                                        {
                                            lat: 0.4790406,
                                            lon: 101.3918459,
                                            title:"KSKC Pekanbaru",
                                            name: "Jl. Sm Amin Komp Royal Platinum No 89 HH, Kec.Tampan, Kel.Simpang Baru",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=0.4790406,101.3918459"
                                        },
                                        {
                                            lat: -5.3889962,
                                            lon: 105.2371069,
                                            title:"KSKC Lampung",
                                            name: "Jl. Teuku Umar No.36, kec.Kedaton Kel.Surabaya, 35141",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-5.3889962,105.2371069"
                                        },
                                        {
                                            lat: -4.0177466,
                                            lon: 119.6216909,
                                            title:"KSKC Parepare",
                                            name: "Jl. Agus Salim No. 172 B Kel. Labukkang, Kec. Ujung, Kota Parepare, Sulawesi Selatan. 91111",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-4.0177466,119.6216909"
                                        },
                                        {
                                            lat: -3.0172416,
                                            lon: 120.2054064,
                                            title:"KSKC Palopo",
                                            name: "Jl. Jend. Sudirman (Poros Binturu) Kel. Binturu, Kec. Wara Selatan. Kota Palopo - Sulawesi Selatan 91926",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-3.0172416,120.2054064"
                                        },
                                        {
                                            lat: 1.4909234,
                                            lon: 124.8602914,
                                            title:"KSKC Manado",
                                            name: "Pasar Segar Ruko RB No. 26Jl. Yos Sudarso Kel. Paal Dua, Kec. Tikala, Kota Manado, Sulawesi Selatan. 95129",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=1.4909234,124.8602914"
                                        },
                                        {
                                            lat: -0.935529,
                                            lon: 119.8966807,
                                            title:"KSKC Palu",
                                            name: "Jl. Dewi Sartika No 80 Kec.Palu Selatan, Kel.Petobo, 94231",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-0.935529,119.8966807"
                                        },
                                        {
                                            lat: -0.0616129,
                                            lon: 109.2703619,
                                            title:"KSKC Pontianak",
                                            name: "Jl Dr. Wahidin Sudirohusodo No.26 C, RT.003/RW.002 Kec.Pontianak Kota Kel.Sungai, 78116",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-0.0616129,109.2703619"
                                        },
                                        {
                                            lat: -2.2136349439404963,
                                            lon: 113.90589926494951,
                                            title:"KSKC Palangkaraya",
                                            name: "JL.Temanggung Tilung komplek Pertokoan No.111 RT.002 RW.008 kec.Jekan Raya Kel.Menteng, 73111",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-2.2136349439404963,113.90589926494951"
                                        },
                                        {
                                            lat: -1.2591706,
                                            lon: 116.8576581,
                                            title:"KSKC Balikpapan",
                                            name: "Ruko Balikpapan Baru (belakang mall Fantasi) Blok. FJ.1 No.07, Kec.Balikpapan Selatan Kel.Damai, 76114",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-1.2591706,116.8576581"
                                        },
                                        {
                                            lat: -0.4662538,
                                            lon: 117.1717114,
                                            title:"KSKC Samarinda",
                                            name: "Jl. Bukit Alaya, Ruko Alaya Junction LC-07 Kec.Sungai Pinang Kel.Sungai Pinang Dalam, 75117",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-0.4662538,117.1717114"
                                        },
                                         {
                                            lat: 3.5688595,
                                            lon: 98.6254542,
                                            title:"KSKC Medan",
                                            name: "Jl. Gagak Hitam No. C 90 Kel. Seisikambing B, Kec. Medan Sunggal, Kota Medan, Sumatera Utara. 20122",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=3.5688595,98.6254542"
                                        },
                                         {
                                            lat: -1.4905928,
                                            lon: 102.0973268,
                                            title:"KSKC Muara Bungo",
                                            name: "Jl. Lintas Sumatera KM. 3 No. 139 Kel. Sungai Kerjan, Kec. Bungo Dani, Kab. Bungo, Jambi. 37212",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-1.4905928,102.0973268"
                                        },
                                         {
                                            lat: -2.6735223,
                                            lon: 111.6463959,
                                            title:"KSKC Pangkalanbun",
                                            name: "Jl. Matnoor Kel. Baru, Kec. Arut Selatan, Kab. Kotawaringin Barat, Kalimantan Tengah. 74113",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-2.6735223,111.6463959"
                                        },
                                        {
                                            lat: -6.9051281,
                                            lon: 109.6976398,
                                            title:"KSKC Pekalongan",
                                            name: "Jl. Dr. Sutomo Blok B2 No. 6 Kel. Baros, Kec. Pekalongan Timur, Kota Pekalongan, Jawa Tengah. 51129",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.9051281,109.6976398"
                                        },
                                        {
                                            lat: 2.9569023,
                                            lon: 99.0329939,
                                            title:"KSKC Pematang Siantar",
                                            name: "Jl. Handayani No. 4 Kel. Bah Kapul, Kec. Siantar Silatasari, Kota Pemantang Siantar, Sumatera Utara. 21139",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=2.9569023,99.0329939"
                                        },
                                        {
                                            lat: -7.760206,
                                            lon: 113.2289318,
                                            title:"KSKC Probolinggo",
                                            name: "Ruko Wiroborang Jl. Panglima Sudirman No. 420 Kel. Wiroborang, Kec. Mayangan, Kota Probolinggo, Jawa Timur. 62716",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.760206,113.2289318"
                                        },
                                        {
                                            lat: -6.5246769,
                                            lon: 107.4397491,
                                            title:"KSKC Purwakarta",
                                            name: "Jl. Veteran No. 222 Kel. Ciseureuh, Kec. Purwakarta, Kab. Purwakarta, Jawa Barat. 41181",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.5246769,107.4397491"
                                        },
                                        {
                                            lat: 2.0781123,
                                            lon: 99.8513182,
                                            title:"KSKC Rantau Prapat",
                                            name: "Jl. SM. Raja Komplek M88 No. 9H Kel. Bakaran Batu, Kec. Rantau Selatan, Kab. Labuhanbatu, Sumatera Utara. 21421",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=2.0781123,99.8513182"
                                        },
                                        {
                                            lat: -7.3070239,
                                            lon: 110.4782731,
                                            title:"KSKC Salatiga",
                                            name: "Jl. Fatmawati No. 48 Kel. Blotongan, Kec. Sidorejo, Kota Salatiga, Jawa Tengah. 50715",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.3070239,110.4782731"
                                        },
                                        {
                                            lat: -2.3188721,
                                            lon: 112.0816907,
                                            title:"KSKC Sampit",
                                            name: "Jl. Yos Sudarso No. 36, RT. 13/5 Kel. Mentawa Baru Hulu, Kec. Mentawa Baru Ketapang, Kab. Kotawaringin Timur, Kalimantan Tengah. 74322",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-2.3188721,112.0816907"
                                        },
                                        {
                                            lat: -7.4279489,
                                            lon: 110.9937752,
                                            title:"KSKC Sragen",
                                            name: "Jl. Raya Sukowati No. 28 E Kel. Sine, Kec. Sragen, Kab. Sragen, Jawa Tengah. 57213",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.4279489,110.9937752"
                                        },
                                        {
                                            lat: -6.9454079,
                                            lon: 106.9158968,
                                            title:"KSKC Sukabumi",
                                            name: "Jl. Pelabuhan II No. 421, RT. 01/01 Kel. Sindangsari, Kec. Lembur Situ, Kota Sukabumi, Jawa Barat.43167",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.9454079,106.9158968" // Added this line

                                        },
                                        {
                                            lat: -7.3440443,
                                            lon: 108.2160899,
                                            title:"KSKC Tasikmalaya",
                                            name: "Jl. Permata Raya No. 57 Kel. Kahuripan, Kec. Tawang,Kota Tasikmalaya, Jawa Barat.46112",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.3440443,108.2160899"
                                        },
                                        {
                                            lat: -8.0559367,
                                            lon: 111.9141749,
                                            title:"KSKC Tulungagung",
                                            name: "Jl. MT Haryono No. 9 el. Wadu Jaya, Kec. Kedungwaru Kab. Tulungagung, Jawa Timur. 66229",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-8.0559367,111.9141749"
                                        },
                                        {
                                            lat: -10.1730604,
                                            lon: 123.6104926,
                                            title:"KSKC Kupang",
                                            name: "Jl. W.J. Lalamentik, RT. 23/06 Kel. Oebobo, Kec. Oebobo, Kota Kupang, Nusa Tenggara Timur. 85111",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-10.1730604,123.6104926"
                                        },
                                        {
                                            lat: -3.2791876,
                                            lon: 102.920049,
                                            title:"KSKC Lubuklinggau",
                                            name: "Jl. Sultan Mahmud Baddarudin Kel. Tanah Periuk, Kec. Lubuklinggau Selatan II, Kota Lubuklinggau, Sumatera Selatan. 31611",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-3.2791876,102.920049"
                                        },
                                        {
                                            lat: -8.5959193,
                                            lon: 116.1263882,
                                            title:"KSKC Lombok",
                                            name: "Jl. Brawijaya, Kec.Mataram, kel.Cakranegara, Prov. Nusa Tenggara Barat, Kode pos 83233",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-8.5959193,116.1263882"
                                        },
                                        {
                                            lat: -6.7987325,
                                            lon: 110.7868881,
                                            title:"KSKC Kudus",
                                            name: "Jl. Kudus-Jepara No. 255 Kel. Prambatan Lor, Kec. Kaliwungu Kab. Kudus, Jawa Tengah 59332",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.7987325,110.7868881"
                                        },
                                        {
                                            lat: -7.6303051,
                                            lon: 109.2468724,
                                            title:"KSKC Kroya",
                                            name: "Jl. Jend. A. Yani No. 3F Kel. Bajing, Kec. Kroya, Kab. Cilacap, Jawa Tengah. 53282",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.6303051,109.2468724"
                                        },
                                        {
                                            lat: -7.5886868,
                                            lon: 112.1061136,
                                            title:"KSKC Kertosono",
                                            name: "Jl. Supriadi No. 37-C Kel. Kudu, Kec. Kertosono Kab. Nganjuk, Jawa Timur",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.5886868,112.1061136"
                                        },
                                        {
                                            lat: -3.9955041,
                                            lon: 122.5028555,
                                            title:"KSKC Kendari",
                                            name: "Jl. Sorumba No. 53 Kel. Wowanggu, Kec. Kadia, Kota Kendari, Sulawesi Tenggara. 93118",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-3.9955041,122.5028555"
                                        },
                                        {
                                            lat: -6.3215284,
                                            lon: 107.2880457,
                                            title:"KSKC Karawang",
                                            name: "Ruko Mediterania Blok I No. 27 Jl. Galuh MasKel. Sukaharja, Kec. Telukjambe Timur,Kab. Karawang, Jawa Barat.41336",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.3215284,107.2880457"
                                        },
                                        {
                                            lat: -7.1656918,
                                            lon: 112.5970309,
                                            title:"KSKC Gresik",
                                            name: "Ruko Green Garden Blok A5/17 Jl. Dr. Wahidin Sudirohusodo Kel. Dahanrejo, Kec. Kobonmas, Kab. Gresik, Jawa Timur. 61124",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.1656918,112.5970309"
                                        },
                                        {
                                            lat: 0.5419484,
                                            lon: 123.0496743,
                                            title:"KSKC Gorontalo",
                                            name: "Ruko Bonanza No.3 Jl. Nani Wartabone (ex, Jalan Panjaitan) Kec.Kota Selatan, Kel.Limba U1, 96135",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=0.5419484,123.0496743"
                                        },
                                        {
                                            lat: -8.5412596,
                                            lon: 115.3125758,
                                            title:"KSKC Gianyar",
                                            name: "Jl. Bypass Dharma Giri No 789 Kel. Bitera, Kec. Gianyar, Kab. Gianyar, Bali. 80511",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-8.5412596,115.3125758"
                                        },
                                        {
                                            lat: -7.1984711,
                                            lon: 107.9118756,
                                            title:"KSKC Garut",
                                            name: "Jl. Jenderal Sudirman Copong, Kel. Sukamentri, Kec. Garut Kota,Kab. Garut, Jawa Barat.44114",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.1984711,107.9118756"
                                        },
                                        {
                                            lat: 1.2802566,
                                            lon: 101.1681313,
                                            title:"KSKC Duri",
                                            name: "Jl. Hangtuah No. 7 Kel. Duri Barat, Kec. Mandau Kab. Bengkalis, Riau. 2888",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=1.2802566,101.1681313"
                                        },
                                        {
                                            lat: -6.8920762,
                                            lon: 107.5368102,
                                            title:"KSKC Cimahi",
                                            name: "Jl. Sentra Raya No. 3 Kel. Baros, Kec. Cimahi Tengah,Kota Cimahi, Jawa Barat. 40521",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.8920762,107.5368102"
                                        },
                                        {
                                            lat: -6.365936,
                                            lon: 106.9395079,
                                            title:"KSKC Cibubur",
                                            name: "Jl. Kota Wisata Kel. Ciangsana, Kec. Gunung Putri, Kab Bogor, Jawa Barat. 16968",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.365936,106.9395079"
                                        },
                                        {
                                            lat: -0.2901695,
                                            lon: 100.3641552,
                                            title:"KSKC Bukittinggi",
                                            name: "Jl. Veteran No. 213 A Kel. Kubu Gulai Bancah, Kec. Mandiangin Koto Selayan, Kota Bukittinggi, Sumatera Barat. 26122",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-0.2901695,100.3641552"
                                        },
                                        {
                                            lat: -4.5441601,
                                            lon: 120.3185319,
                                            title:"KSKC Bone",
                                            name: "Jl. Sukawati Barat No. 17 K Kel. Macege, Kec. Tanete Riattang Barat, Kab. Bone, Sulawesi Selatan. 92732",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-4.5441601,120.3185319"
                                        },
                                        {
                                            lat: -7.1694843,
                                            lon: 111.8925441,
                                            title:"KSKC Bojonegoro",
                                            name: "Ruko Central U No. 11 Jl. Veteran Central 5-9 Kel. Jambean, Kec. Bojonegoro, Kab. Bojonegoro, Jawa Timur. 62115",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.1694843,111.8925441"
                                        },
                                        {
                                            lat: -6.9671772,
                                            lon: 111.4082196,
                                            title:"KSKC Blora",
                                            name: "Jl. Agil Kusumadya RT. 03/01 Kel. Kauman, Kec. Blora, Kota Blora, Jawa Tengah. 58212",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.9671772,111.4082196"
                                        },
                                        {
                                            lat: 3.6320682,
                                            lon: 98.4813604,
                                            title:"KSKC Binjai",
                                            name: "Jl. Teuku Amir Hamzah No. 382 Kel. Jati Karya, Kec. Binjai Utara, Kota Binjai, Sumatera Utara. 20374",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=3.6320682,98.4813604"
                                        },
                                        {
                                            lat: 1.1157838,
                                            lon: 104.0582251,
                                            title:"KSKC Batam",
                                            name: "Grand Niaga Mas Blok B No. 62 Kel. Belian, Kec. Batam Kota, Kota Batam, Kep Riau. 29464",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=1.1157838,104.0582251"
                                        },
                                        {
                                            lat: -3.3720376,
                                            lon: 114.6226648,
                                            title:"KSKC Banjarmasin",
                                            name: "Jl. A. Yani KM. 8,8 Kel. Kertak Hanyar, Kec. Kertak Hanyar, Kota Banjarmasin, Kalimantan Selatan. 70654",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-3.3720376,114.6226648"
                                        },
                                          {
                                            lat: -7.62191,
                                            lon: 111.535539,
                                            title:"KSKC Madiun",
                                            name: "Ruko Suncity No. C16 Jl. S. Parman No. 8, Kel. Oro-oro, Kec. Kartoharjo, Kota Madiun, Jawa Timur. 63119",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.62191,111.535539"
                                        },
                                        {
                                            lat: -7.516778,
                                            lon: 110.225987,
                                            title:"KSKC Magelang",
                                            name: "Ruko Metro Square Blok B 5 Jl. Mayjen Bambang Soegeng Kel. Mertoyudan, Kec. Mertoyudan, Kab. Magelang, Jawa Tengah. 56172",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-7.516778,110.225987"
                                        },
                                         {
                                            lat: -6.830465,
                                            lon: 108.24981,
                                            title:"KSKC Majalengka",
                                            name: "Ruko Taman Hana Sakura No.3 Jl. Cicenang Kel. Ciceang, Kec. Cigasong, Kab. Majalengka, Jawa Barat. 45476",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.830465,108.24981"
                                        },
                                          {
                                            lat: -2.914398,
                                            lon: 104.720061,
                                            title:"KSKC Palembang",
                                            name: "Jl. Kebun Bunga No. 1565, RT.57/13 Kel. Kebun Bunga, Kec. Sukarami Kota Palembang, Sumatera Selatan. 30152",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-2.914398,104.720061"
                                        },
                                         {
                                            lat: -6.127343,
                                            lon: 106.143949,
                                            title:"KSKC Serang",
                                            name: "Jl.TB Suwandi Ruko Ciracas No. 5B Kel. Kota Serang, Kec. Kota Serang, Kab. Kota Serang, Banten. 42116",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-6.127343,106.143949"
                                        },
                                           {
                                            lat: -8.554059,
                                            lon: 115.138333,
                                            title:"KSKC Tabanan",
                                            name: "Jl. Ir. Soekarno No. 88 Br Taman Kel. Gubug, Kec. Tabanan, Kab. Tabanan, Bali. 82115",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=-8.554059,115.138333"
                                        },
                                        {
                                            lat: 6.2250132,
                                            lon: 106.8023489,
                                            title:"Jakarta 1,2 dan 3",
                                            name:"Jl. Jend. Sudirman Kav.59, Senayan Kec. Kebayoran Baru, Jakarta Selatan",
                                            googleMapsUrl: "https://www.google.com/maps/search/?api=1&query=6.2250132,106.8023489"

                                        }
                                    ];
                                    // Tambahkan marker untuk setiap Kantor KSKC
                                  cabang.forEach(function(location) {
    L.marker([location.lat, location.lon], { icon: redIcon }) // Tambahkan properti icon di sini
        .addTo(map)
        .bindPopup(`<h5>${location.title}</h5><p><a href="${location.googleMapsUrl}" target="_blank">${location.name}</a></p>`);
                                    });
                                </script>

                                <style>
                                    .container-1 {
                                        background-image: url('assets/img/bg-port3.jpg');
                                        /* Ganti dengan path gambar Anda */
                                        background-size: cover;
                                        /* Mengatur ukuran gambar agar menutupi seluruh div */
                                        background-position: center;
                                        /* Menempatkan gambar di tengah */
                                        background-repeat: no-repeat;
                                        /* Gambar tidak akan diulang */
                                        padding: 50px 0;
                                        /* Tambahkan padding untuk memberi jarak pada konten */
                                        color: black;
                                        /* Mengubah warna teks menjadi putih agar kontras dengan background */
                                    }

                                    .leaflet-control-zoom {
                                        margin-top: 60px;
                                        
                                        /* Sesuaikan dengan tinggi navbar */
                                    }
                                </style>

                                <div class="row mt-5">
                                    
                                    <!-- Informasi Kontak Utama -->
                                    <div class="col-md-3">
                                        <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                        <h4 class="fw-bolder">Kantor Pusat</h4>
                                        <p class="ms-5">{{$contact->alamat}}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <i class="fa fa-envelope fa-2x primary float-start me-3"></i>
                                        <h4 class="fw-bolder">Email</h4>
                                        <p class="ms-5">{{$contact->email}}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <i class="fa fa-phone-alt fa-2x primary float-start me-3"></i>
                                        <h4 class="fw-bolder">Phone</h4>
                                        <p class="ms-5">{{$contact->telepon}}</p>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <i class="fab fa-whatsapp fa-2x primary float-start me-3"></i>
                                        <h4 class="fw-bolder">Whtasapp</h4>
                                        <p class="ms-5">{{$contact->whatsapp}}</p>
                                    </div>
                                </div>

                                <!-- Tambahan Halaman untuk Kantor KSKC -->
                                <div class="row mt-5">
                                    <div class="col-md-12">
                                        <div class="container mt-2">
                                            <center>
                                                <h2 class="fw-bolder" style="margin: 20px 0;">Kantor Selain Kantor Cabang</h2>
                                            </center>


                                        <div class="row">
                                               <!-- Banten -->
                                             
  <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Banten</h5>

                                                   <div class="provinsi" onclick="toggleAddress('address86', this)">
                        <h5>Cikupa</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>

                                                    <div id="address86" class="address" style="display: none; margin-top: 10px;">
                                                        <p>Jl.Citra Raya Utama Timur, Ruko Mardi Grass Blok KC.02 No.02, Cikupa, Banten, kota Tangerang, 15710</p>
                                                        <p>Telp : 021 5966 6504</p>
                                                        <iframe src="https://maps.google.com/maps?q=-6.2439008,106.5218335&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                                        </iframe>
                                                    </div>
<div class="provinsi" onclick="toggleAddress('address84', this)">
                        <h5>Serang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                     <div id="address84" class="address" style="display: none; margin-top: 10px;">
                                                        <p>Jl. TB Suwandi Ruko Ciracas No. 5B Kel. Kota Serang, Kec. Kota Serang, Kab. Kota Serang, Banten. 42116</p>
                                                        <p>Telp : (024) 76444175</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d742.9771770437122!2d106.14333938364402!3d-6.1277202009819405!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e418ac523766b77%3A0x8a8b40415eaf40c1!2sGRATAMA%20FINANCE!5e0!3m2!1sen!2sus!4v1757663614990!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                        </iframe>
                                                    </div>
                                                
                                                  <div class="provinsi" onclick="toggleAddress('address85', this)">
                        <h5>Tangerang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                     <div id="address85" class="address" style="display: none; margin-top: 10px;">
                                                        <p >Jl.Raya Imam Bonjol, Ruko Victoria Park Blok A2 No.50, kel.Bojong Jaya, Kec.karawaci, Tangerang, Banten, 15116</p>
                                                        <p >Telp : 021-55738968</p>
                                                        <iframe src="https://maps.google.com/maps?q=-6.1997662,106.6180957&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                        </iframe>
                                                    </div>
 

                                                        </div>
                                                        <!-- Bali -->
                                               <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Bali</h5>

                         

           
                    <!-- Denpasar -->
                    <div class="provinsi" onclick="toggleAddress('address_denpasar', this)">
                        <h5>Denpasar</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_denpasar" class="address" style="display: none;">
                        <p>Pertokoan Sudirman Agung Blok C No.19, Dauh Puri Klod, Kec. Denpasar Bar, Kota Denpasar, Bali 80113</p>
                        <p>Telp : (0361) 255363</p>
                        <iframe src="https://maps.google.com/maps?q=-8.6759889,115.2158387&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
<!-- Gianyar -->
                    <div class="provinsi" onclick="toggleAddress('address_gianyar', this)">
                        <h5>Gianyar</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_gianyar" class="address" style="display: none;">
                        <p>Jl. Bypass Dharma Giri No 789 Kel. Bitera, Kec. Gianyar, Kab. Gianyar, Bali. 80511</p>
                        <iframe src="https://maps.google.com/maps?q=-8.5412596,115.3125758&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Tabanan -->
                    <div class="provinsi" onclick="toggleAddress('address_tabanan', this)">
                        <h5>Tabanan</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_tabanan" class="address" style="display: none;">
                        <p>Jl. Ir. Soekarno No. 88 Br Taman Kel. Gubug, Kec. Tabanan, Kab. Tabanan, Bali. 82115</p>
                        <p>Telp : (0361) 255363</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d414.7127583478996!2d115.13830063087143!3d-8.554110549236166!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd23a66ad73ee81%3A0x9a73676a16a350ec!2sGRATAMA%20FINANCE!5e0!3m2!1sen!2sus!4v1757663908378!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    
                </div>      
                 <!-- Bangka Belitung -->
                                                                             <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Bangka Belitung</h5>

                         
  
                 
                  <div class="provinsi" onclick="toggleAddress('address_bangka', this)">
                        <h5>Bangka</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_bangka" class="address" style="display: none;">
                        <p>Jl. Soekarno Hatta No. 18, RT. 09/03 Kel. Bukit Besar, Kec. Girimaya, Kota Pangkalpinang, Bangka Belitung. 33146</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.029656785404!2d106.11727628367456!3d-2.1423204315697544!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22c78102e6a141%3A0x2b5ae77c397efd9a!2sGratama%20Finance%20Bangka%20Belitung!5e0!3m2!1sen!2sid!4v1757487740408!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- End -->
  
<!-- Bengkulu -->
                                                               <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Bengkulu</h5>

                         
  
                 
                    <!-- Bengkulu -->
                    <div class="provinsi" onclick="toggleAddress('address_bengkulu', this)">
                        <h5>Bengkulu</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_bengkulu" class="address" style="display: none;">
                        <p>Jl. Flamboyan Raya No. 39, RT. 16/05 Kel. Kebun Kenanga, Kec. Ratu Agung, Kota Bengkulu, Bengkulu. 38223</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248.81461450220243!2d102.27372326346679!3d-3.8027609016725354!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e36b0138efefb01%3A0xf4d55fb4cec58503!2s57WF%2BVHM%2C%20Kebun%20Kenanga%2C%20Ratu%20Agung%2C%20Bengkulu%20City%2C%20Bengkulu%2038222!5e0!3m2!1sen!2sid!4v1757493164465!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                  <!-- DIY -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">D.I.Y</h5>

                         

             <div class="provinsi" onclick="toggleAddress('address_yogyakarta', this)">
                        <h5>Yogyakarta</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_yogyakarta" class="address" style="display: none;">
                        <p>JL. Gajah Mada No.21-23, kel.Pakulaman, Kec.Porwokinanti, Yogyakarta, 55112,</p>
                        <iframe src="https://maps.google.com/maps?q=-7.7990271,110.3705421&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- End -->
                                                      <!-- Gorontalo -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Gorontalo</h5>

                         
  
                 
                  <!-- Gorontalo -->
                    <div class="provinsi" onclick="toggleAddress('address_gorontalo', this)">
                        <h5>Gorontalo</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_gorontalo" class="address" style="display: none;">
                        <p>Ruko Bonza No.3 Jl. Nani Wartabone (ex, Jalan Panjaitan) Kec.Kota Selatan, Kel.Limba U1, 96135</p>
                        <iframe src="https://maps.google.com/maps?q=0.5419484,123.0496743&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- end -->

                                                 <!-- Jawa Barat -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Jawa Barat</h5>

                                                   <div class="provinsi" onclick="toggleAddress('address99', this)">
                        <h5>Bandung</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>

                                                    <div id="address99" class="address" style="display: none; margin-top: 10px;">
                                                        <p>Ruko Metro Trade Center Blok D No. 19 Jl. Soekarno Hatta No. 590, Buah Batu, Suka Jadei, Jawa Barat, 40286</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3960.574345320733!2d107.65387919526995!3d-6.941365267585337!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwNTYnMjguOSJTIDEwN8KwMzknMjIuNyJF!5e0!3m2!1sen!2sid!4v1757473112125!5m2!1sen!2sid" width="100%" height="100%" margin-left="10%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">    
                                                        </iframe>
                                                    </div>

                                                
                                                  <div class="provinsi" onclick="toggleAddress('address98', this)">
                        <h5>Bekasi</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                     <div id="address98" class="address" style="display: none; margin-top: 10px;">
                                                        <p >JL. KH Noer Ali Blok A2 No 1-2 Ruko Duta Permai, kel.Bekasi Barat, kec.Jakasampurna, Bekasi, 17145</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3966.124016979589!2d106.96623797573174!3d-6.247384061173129!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwMTQnNTAuNiJTIDEwNsKwNTgnMDcuNyJF!5e0!3m2!1sen!2sid!4v1757473387524!5m2!1sen!2sid" width="100%" height="100%" margin-left="10%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">    
                                                        </iframe>
                                                    </div>

                                                     <div class="provinsi" onclick="toggleAddress('address88', this)">
                        <h5>Bekasi Barat</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                    <div id="address88" class="address" style="display: none; margin-top: 10px;">                                                                                                                                                                                                                                                            
                                                        <p>Ruko Duta Permai Blok A1 A2 Jl. Kh. Noer Ali, RT 005/006A,Kel. Jakasampurna, Kec. Bekasi Barat, Kota Bekasi, Jawa Barat.17145</p>
                                                        <iframe src="https://maps.google.com/maps?q=-6.2473894,106.9688129&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                    </div>
                                                   <div class="provinsi" onclick="toggleAddress('address97', this)">
                        <h5>Bogor</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                     <div id="address97" class="address" style="display: none; margin-top: 10px;">
                                                        <p>JL.Kol. Ahmad Syam Rt.04/Rw.06 Kp.Sawah, kel.Tanah Baru, kec.Bogor Utara, Bogor, 16154</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3963.3792596623434!2d106.81509417573568!3d-6.599700064516663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwMzUnNTguOSJTIDEwNsKwNDknMDMuNiJF!5e0!3m2!1sen!2sid!4v1757473559840!5m2!1sen!2sid" width="100%" height="100%" margin-left="10%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">    
                                                        </iframe>
                                                    </div>
<div class="provinsi" onclick="toggleAddress('addresscibubur', this)">
                        <h5>Cibubur</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                    <div id="addresscibubur" class="address" style="display: none; margin-top: 10px;">                                                                                                                                                                                                                                                            
                                                        <p>Ruko Concordia Blok SRC No. 34 Jl. Kota Wisata Kel. Ciangsana, Kec. Gunung Putri, Kab Bogor, Jawa Barat. 16968</p>
                                                        <iframe src="https://maps.google.com/maps?q=-6.3700015,106.9578431&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                    </div>
                                                     <div class="provinsi" onclick="toggleAddress('address96', this)">
                        <h5>Cikarang Selatan</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                      <div id="address96" class="address" style="display: none; margin-top: 10px;">                                                         
                                                        <p>Kawasan Industri Jababeka Tahap II Ruko Metro Boulevard Blok A-22, kel. Pasirkali, kec. Cikarang Selatan, Bekasi, Jawa Barat, 17530</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3965.7567991721135!2d107.1475920757322!3d-6.295657761619249!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwMTcnNDQuNCJTIDEwN8KwMDknMDAuNiJF!5e0!3m2!1sen!2sid!4v1757473637380!5m2!1sen!2sid" width="100%" height="100%" margin-left="10%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">    
                                                        </iframe>
                                                    </div>

                                                    <div class="provinsi" onclick="toggleAddress('address95', this)">
                        <h5>Cirebon</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                    <div id="address95" class="address" style="display: none; margin-top: 10px;">                                                         
                                                        <p>JL. Tuparev Ruko Cirebon Bisnis Center Blok B.4 Ds.Kertawinangun, kec.Kedaung kab.Cirebon, Jawa Barat, 45153</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3962.478946802546!2d108.54276677573698!3d-6.711253665617536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwNDInNDAuNSJTIDEwOMKwMzInNDMuMiJF!5e0!3m2!1sen!2sid!4v1757473779482!5m2!1sen!2sid" width="100%" height="100%" margin-left="10%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">    
                                                        </iframe>
                                                    </div>
                                                    <div class="provinsi" onclick="toggleAddress('address87', this)">
                        <h5>Cimahi</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                        <div id="address87" class="address" style="display: none; margin-top: 10px;">                                                                                                                                                                                                                                                            
                                                        <p>Jl. Sentra Raya No. 3 Kel. Baros, Kec. Cimahi Tengah,Kota Cimahi, Jawa Barat.40521</p>
                                                        <iframe src="https://maps.google.com/maps?q=-6.8920762,107.5368102&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                        </div>
<div class="provinsi" onclick="toggleAddress('address95_depok', this)">
                        <h5>Depok</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                    <div id="address95_depok" class="address" style="display: none; margin-top: 10px;">                                                         
                                                        <p>Ruko Sukmajaya Jl.Tole Iskandar No.34 Kav.11, kel. Sukmajaya, Depok, Jawa Barat, 16412</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3964.9243980814217!2d106.83357667573353!3d-6.403741662632007!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwMjQnMTMuNSJTIDEwNsKwNTAnMTAuMiJF!5e0!3m2!1sen!2sid!4v1757473929643!5m2!1sen!2sid" width="100%" height="100%" margin-left="10%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">    
                                                        </iframe>
                                                    </div>
 <div class="provinsi" onclick="toggleAddress('address94', this)">
                        <h5>Garut</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                    <div id="address94" class="address" style="display: none; margin-top: 10px;">                                                         
                                                        <p>Jl. Jenderal Sudirman Copong, Kel. Sukamentri, Kec. Garut Kota,Kab. Garut, Jawa Barat.44114</p>
                                                        <iframe src="https://maps.google.com/maps?q=-7.1984711,107.9118756&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">   
                                                        </iframe>
                                                    </div>

                                                    <div class="provinsi" onclick="toggleAddress('address93', this)">
                        <h5>Karawang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                    <div id="address93" class="address" style="display: none; margin-top: 10px;">                                                         
                                                        <p>Ruko Mediterania Blok I No. 27 Jl. Galuh Mas Kel. Sukaharja, Kec. Telukjambe Timur,Kab. Karawang, Jawa Barat.41336</p>
                                                        <iframe src="https://maps.google.com/maps?q=-6.3215284,107.2880457&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"> 
                                                        </iframe>
                                                    </div>

                                                   <div class="provinsi" onclick="toggleAddress('address92', this)">
                        <h5>Majalengka</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                     <div id="address92" class="address" style="display: none; margin-top: 10px;">                                                                                                            
                                                        <p>Ruko Taman Hana Sakura No.3 Jl. CicenangKel. Ciceang, Kec. Cigasong,Kab. Majalengka, Jawa Barat.45476</p>
                                                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.5937717311125!2d108.24958488919572!3d-6.830450576627496!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f25e54a5fcdd9%3A0x780a17402f93596!2sGRATAMA%20FINANCE!5e0!3m2!1sen!2sid!4v1757491665001!5m2!1sen!2sid" width="100%" height="100%" margin-left="10%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                                        </div>

                                                    <div class="provinsi" onclick="toggleAddress('address91', this)">
                        <h5>Purwakarta</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                      <div id="address91" class="address" style="display: none; margin-top: 10px;">                                                                                                                                                               
                                                        <p>Jl. Veteran No. 222 Kel. Ciseureuh, Kec. Purwakarta, Kab. Purwakarta, Jawa Barat. 41181</p>
                                                        <iframe src="https://maps.google.com/maps?q=-6.5246769,107.4397491&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                        </div>
 <div class="provinsi" onclick="toggleAddress('address90', this)">
                        <h5>Sukabumi</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                      <div id="address90" class="address" style="display: none; margin-top: 10px;">                                                                                                                                                                                                                       
                                                        <p>Jl. Pelabuhan II No. 421, RT. 01/01 Kel. Sindangsari, Kec. Lembur Situ, Kota Sukabumi, Jawa Barat.43167</p>  
                                                        <iframe src="https://maps.google.com/maps?q=-6.9454079,106.9158968&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                     </div>

                                                     <div class="provinsi" onclick="toggleAddress('address89', this)">
                        <h5>Tasikmalaya</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                                                       <div id="address89" class="address" style="display: none; margin-top: 10px;">                                                                                                                                                                                                                       
                                                        <p>Jl. Permata Raya No. 57 Kel. Kahuripan, Kec. Tawang,Kota Tasikmalaya, Jawa Barat.46112</p>
                                                        <iframe src="https://maps.google.com/maps?q=-7.3440443,108.2160899&z=15&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                                        </div>
 
                                                   

                                                    
                                                </div>
                                                <!-- Jawa Timur -->
                                               <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Jawa Timur</h5>

                         

              <!-- Banyuwangi -->
                    <div class="provinsi" onclick="toggleAddress('address_banyuwangi', this)">
                        <h5>Banyuwangi</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_banyuwangi" class="address" style="display: none;">
                        <p>Jl. Agus Salim No 07, Tamanbaru, Banyuwangi, Jawa Timur, 68417</p>
                        <iframe src="https://maps.google.com/maps?q=-8.2281349,114.3583992&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Bojonegoro -->
                    <div class="provinsi" onclick="toggleAddress('address_bojonegoro', this)">
                        <h5>Bojonegoro</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_bojonegoro" class="address" style="display: none;">
                        <p>Ruko Central U No. 11 Jl. Veteran Central 5-9 Kel. Jambean, Kec. Bojonegoro, Kab. Bojonegoro, Jawa Timur. 62115</p>
                        <iframe src="https://maps.google.com/maps?q=-7.1694843,111.8925441&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
<!-- Gresik -->
                    <div class="provinsi" onclick="toggleAddress('address_gresik', this)">
                        <h5>Gresik</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_gresik" class="address" style="display: none;">
                        <p>Ruko Green Garden Blok A5/17 Jl. Dr. Wahidin Sudirohusodo Kel. Dahanrejo, Kec. Kobonmas, Kab. Gresik, Jawa Timur. 61124</p>
                        <iframe src="https://maps.google.com/maps?q=-7.1656918,112.5970309&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Jember -->
                    <div class="provinsi" onclick="toggleAddress('address_jember', this)">
                        <h5>Jember</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_jember" class="address" style="display: none;">
                        <p>Jl.Gatot Subroto No.40, kel.kepatihan, kec.kaliwates, Jember, Jawa Timur, 68131,</p>
                        <p>Telp : 0331-3010510</p>
                        <iframe src="https://maps.google.com/maps?q=-8.174053,113.6354294&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Kediri -->
                    <div class="provinsi" onclick="toggleAddress('address_kediri', this)">
                        <h5>Kediri</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_kediri" class="address" style="display: none;">
                        <p>Ruko Brawijaya 44 No.24 JL.Brawijaya, kel.Pocanan, kec.Kota Kediri, Kediri, Jawa Timur 23372</p>
                        <iframe src="https://maps.google.com/maps?q=-7.8133869,112.0052636&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Kertosono -->
                    <div class="provinsi" onclick="toggleAddress('address_kertosono', this)">
                        <h5>Kertosono</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_kertosono" class="address" style="display: none;">
                        <p>Jl. Supriadi No. 37-C Kel. Kudu, Kec. Kertosono Kab. Nganjuk, Jawa Timur.</p>
                        <iframe src="https://maps.google.com/maps?q=-7.5886868,112.1061136&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Malang -->
                    <div class="provinsi" onclick="toggleAddress('address_malang', this)">
                        <h5>Malang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_malang" class="address" style="display: none;">
                        <p>Ruko W.R Supratman Jl. W.R Supratman C2 Kav. 1, RT. 01/01, Kel. Rampal Claket, Kec. Klojan, Kota Malang, Jawa Timur. 65111</p>
                        <iframe src="https://maps.google.com/maps?q=-7.9648235,112.6316488&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Madiun -->
                    <div class="provinsi" onclick="toggleAddress('address_madiun', this)">
                        <h5>Madiun</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_madiun" class="address" style="display: none;">
                        <p>Ruko Sun City, Blok C16 Jalan S. Parman No 08, Oro-Oro Ombo, Kec. Kartoharjo,Kota Madiun, Jawa Timur, 63119</p>
                        <p>Telp : 0341 3019977</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d494.32059714427083!2d111.53527181298276!3d-7.622242415327422!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79bf21c1978605%3A0x23ad1abfcf9907ef!2sPT%20Gratama%20Finance%20Cab.Madiun!5e0!3m2!1sen!2sus!4v1757661693126!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Mojokerto -->
                    <div class="provinsi" onclick="toggleAddress('address_mojokerto', this)">
                        <h5>Mojokerto</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_mojokerto" class="address" style="display: none;">
                        <p>Jl.Jayanegara No.199 A, Kel.Banjaragung, Kec.Puri, Kab.MOJOKERTO, Jawa Timur, 61363,</p>
                        <p>Telp : 0921 5292 678</p>
                        <iframe src="https://maps.google.com/maps?q=-7.514872,112.4306125&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
<!-- Probolinggo -->
                    <div class="provinsi" onclick="toggleAddress('address_probolinggo', this)">
                        <h5>Probolinggo</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_probolinggo" class="address" style="display: none;">
                        <p>Ruko Wiroborang Jl. Panglima Sudirman No. 420 Kel. Wiroborang, Kec. Mayangan, Kota Probolinggo, Jawa Timur. 62716</p>
                        <iframe src="https://maps.google.com/maps?q=-7.760206,113.2289318&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Sidoarjo -->
                    <div class="provinsi" onclick="toggleAddress('address_sidoarjo', this)">
                        <h5>Sidoarjo</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_sidoarjo" class="address" style="display: none;">
                        <p>Jl. Diponegoro No. 83 Kel. Lemahputro, Kec. Sidoarjo, Kab. Sidoarjo, Jawa Timur. 61213</p>
                        <p>Telp 031 - 99702465</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.089442454655!2d112.71216627574589!3d-7.4553569734798435!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e100109e2c3f%3A0xe9ce98680469526d!2sPT%20Gratama%20Finance%20Sidoarjo!5e0!3m2!1sen!2sus!4v1757663759054!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Surabaya -->
                    <div class="provinsi" onclick="toggleAddress('address_surabaya', this)">
                        <h5>Surabaya</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_surabaya" class="address" style="display: none;">
                        <p>Ruko Darmo Park 1 Blok 1B No. 7 Kel. Dukuh Pakis, Kec. Sawahan, Kota Surabaya, Jawa Timur. 60224</p>
                        <iframe src="https://maps.google.com/maps?q=-7.2838352,112.7777819&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Surabaya 2 -->
                    <div class="provinsi" onclick="toggleAddress('address_surabaya2', this)">
                        <h5>Surabaya 2</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_surabaya2" class="address" style="display: none;">
                        <p>Ruko Mega Galaxy Jl. Ir. Soekarno Blok 16 C No. 20 Kel. Klampis Ngasem, Kec. Sukolilo, Kota Surabaya, Jawa Timur. 60116</p>
                        <iframe src="https://maps.google.com/maps?q=-7.2838352,112.7777819&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    

                    

                    
                            

                    <!-- Tulungagung -->
                    <div class="provinsi" onclick="toggleAddress('address_tulungagung', this)">
                        <h5>Tulungagung</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_tulungagung" class="address" style="display: none;">
                        <p>Jl. MT Haryono No. 9 el. Wadu Jaya, Kec. Kedungwaru Kab. Tulungagung, Jawa Timur. 66229</p>
                        <iframe src="https://maps.google.com/maps?q=-8.0559367,111.9141749&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- End -->
                                                   <!-- Jawa Tengah -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Jawa Tengah</h5>

                          <!-- Blora -->
                    <div class="provinsi" onclick="toggleAddress('address_blora', this)">
                        <h5>Blora</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_blora" class="address" style="display: none;">
                        <p>Jl. Agil Kusumadya RT. 03/01 Kel. Kauman, Kec. Blora, Kota Blora, Jawa Tengah. 58212</p>
                        <iframe src="https://maps.google.com/maps?q=-6.9671772,111.4082196&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Kroya -->
                    <div class="provinsi" onclick="toggleAddress('address_kroya', this)">
                        <h5>Kroya</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_kroya" class="address" style="display: none;">
                        <p>Jl. Jend. A. Yani No. 3F Kel. Bajing, Kec. Kroya, Kab. Cilacap, Jawa Tengah. 53282</p>
                        <iframe src="https://maps.google.com/maps?q=-7.6303051,109.2468724&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                     <!-- Kudus -->
                    <div class="provinsi" onclick="toggleAddress('address_kudus', this)">
                        <h5>Kudus</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_kudus" class="address" style="display: none;">
                        <p>Jl. Kudus-Jepara No. 255 Kel. Prambatan Lor, Kec. Kaliwungu Kab. Kudus, Jawa Tengah. 59332</p>
                        <iframe src="https://maps.google.com/maps?q=-6.7987325,110.7868881&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    
                    
                     <!-- Magelang -->
                    <div class="provinsi" onclick="toggleAddress('address_magelang', this)">
                        <h5>Magelang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_magelang" class="address" style="display: none;">
                        <p>Ruko Metro Square Blok B 5 Jl. Mayjen Bambang Soegeng Kel. Mertoyudan, Kec. Mertoyudan, Kab. Magelang, Jawa Tengah. 56172</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.5322465839868!2d110.22111628391306!3d-7.516773154801328!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a8f810414d571%3A0xc4ac5ac1e9e1f443!2sGratama%20Finance%20Magelang!5e0!3m2!1sen!2sus!4v1757661899304!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Pekalongan -->
                    <div class="provinsi" onclick="toggleAddress('address_pekalongan', this)">
                        <h5>Pekalongan</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_pekalongan" class="address" style="display: none;">
                        <p>Ruko Dupan Square Jl. Dr. Sutomo Blok B2 No. 6 Kel. Baros, Kec. Pekalongan Timur, Kota Pekalongan, Jawa Tengah. 51129</p>
                        <iframe src="https://maps.google.com/maps?q=-6.9051281,109.6976398&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                   <!-- Purwokerto -->
                    <div class="provinsi" onclick="toggleAddress('address_purwokerto', this)">
                        <h5>Purwokerto</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_purwokerto" class="address" style="display: none;">
                        <p>JL.Ruko Karang Kobar Simpang Dr.Angka RT.01 RW.08, kel.sokanegara, kec.Purwokerto Timur, Purwokerto, Jawa Tengah, 53115</p>
                        <p>Telp : 0281-621.023</p>
                        <iframe src="https://maps.google.com/maps?q=-7.4161099,109.2348229&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                      <!-- Salatiga -->
                    <div class="provinsi" onclick="toggleAddress('address_salatiga', this)">
                        <h5>Salatiga</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_salatiga" class="address" style="display: none;">
                        <p>Ruko Wijaya Square IV Jl. Fatmawati No. 48 Kel. Blotongan, Kec. Sidorejo, Kota Salatiga, Jawa Tengah. 50715</p>
                        <iframe src="https://maps.google.com/maps?q=-7.3070239,110.4782731&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Semarang -->
                    <div class="provinsi" onclick="toggleAddress('address_semarang', this)">
                        <h5>Semarang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_semarang" class="address" style="display: none;">
                        <p>Jl. MT Haryono No. 517 Blok J Kel. Karangkidul, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah. 50136</p>
                        <p>Telp :(024) 76444175</p>
                        <iframe src="https://maps.google.com/maps?q=-6.9884874,110.4289889&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Solo -->
                    <div class="provinsi" onclick="toggleAddress('address_solo', this)">
                        <h5>Solo</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_solo" class="address" style="display: none;">
                        <p>Jl. Rajawali I Ruko Blok B10 Pasar Raya, kel.Gentan, kecBaki, Surakarta Solo, 57194</p>
                        <p>Telp :0271 731848</p>
                        <iframe src="https://maps.google.com/maps?q=-7.559166,110.7982125&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
   <!-- Sragen -->
                    <div class="provinsi" onclick="toggleAddress('address_sragen', this)">
                        <h5>Sragen</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_sragen" class="address" style="display: none;">
                        <p>Jl. Raya Sukowati No. 28 E Kel. Sine, Kec. Sragen, Kab. Sragen, Jawa Tengah. 57213</p>
                        <iframe src="https://maps.google.com/maps?q=-7.4279489,110.9937752&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Tegal -->
                    <div class="provinsi" onclick="toggleAddress('address_tegal', this)">
                        <h5>Tegal</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_tegal" class="address" style="display: none;">
                        <p>Ruko Sultan Square N0.11, JL. Sultan Agung, Tegal Timur, Slerok, 52125</p>
                        <p>Telp (0283)-4539213</p>
                        <iframe src="https://maps.google.com/maps?q=-6.8803901,109.1336577&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>    
                </div>  
                                                <!-- Jakarta -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Jakarta</h5>

                         
  
                    <!-- Jakarta 1 -->
                    <div class="provinsi" onclick="toggleAddress('address_jakarta1', this)">
                        <h5>Jakarta 1</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_jakarta1" class="address" style="display: none;">
                        <p>Jl. Jend. Sudirman Kav.59, Senayan Kec. Kebayoran Baru, Jakarta Selatan</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2932376553995!2d106.80234887573148!3d-6.225013160967612!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f14e32f9160d%3A0x3d76974ed5d829ec!2sGratama%20Finance%20Indonesia!5e0!3m2!1sen!2sid!4v1758596288420!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!--Jakarta 2 -->
                    <div class="provinsi" onclick="toggleAddress('address_jakarta2', this)">
                        <h5>Jakarta 2</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_jakarta2" class="address" style="display: none;">
                        <p>Jl. Jend. Sudirman Kav.59, Senayan Kec. Kebayoran Baru, Jakarta Selatan</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2932376553995!2d106.80234887573148!3d-6.225013160967612!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f14e32f9160d%3A0x3d76974ed5d829ec!2sGratama%20Finance%20Indonesia!5e0!3m2!1sen!2sid!4v1758596288420!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

 <!--Jakarta 3 -->
                    <div class="provinsi" onclick="toggleAddress('address_jakarta3', this)">
                        <h5>Jakarta 3</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_jakarta3" class="address" style="display: none;">
                        <p>Jl. Jend. Sudirman Kav.59, Senayan Kec. Kebayoran Baru, Jakarta Selatan</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2932376553995!2d106.80234887573148!3d-6.225013160967612!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f14e32f9160d%3A0x3d76974ed5d829ec!2sGratama%20Finance%20Indonesia!5e0!3m2!1sen!2sid!4v1758596288420!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>                 <!-- End -->


 <!-- Jambi -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Jambi</h5>

                         
  
                    <!-- Jambi -->
                    <div class="provinsi" onclick="toggleAddress('address_jambi', this)">
                        <h5>Jambi</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_jambi" class="address" style="display: none;">
                        <p>Jl. Sunan Giri No. 99 RT. 05 Kel. Simpang Tiga Sipin, Kec. Kota Baru, Kota Jambi, Jambi. 36126</p>
                        <iframe src="https://maps.google.com/maps?q=-1.6248007,103.5944267&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Muara Bungo -->
                    <div class="provinsi" onclick="toggleAddress('address_muara_bungo', this)">
                        <h5>Muara Bungo</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_muara_bungo" class="address" style="display: none;">
                        <p>Jl. Lintas Sumatera KM. 3 No. 139 Kel. Sungai Kerjan, Kec. Bungo Dani, Kab. Bungo, Jambi. 37212</p>
                        <iframe src="https://maps.google.com/maps?q=-1.4905928,102.0973268&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>                 <!-- End -->

                                                 <!-- kalimantan selatan -->

                                                  <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Kalimantan Selatan</h5>

                         
  
                 
              
                    
                  
                   <!-- Banjarmasin -->
                    <div class="provinsi" onclick="toggleAddress('address_banjarmasin', this)">
                        <h5>Banjarmasin</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_banjarmasin" class="address" style="display: none;">
                        <p>Jl. A. Yani KM. 8,8 Kel. Kertak Hanyar, Kec. Kertak Hanyar, Kota Banjarmasin, Kalimantan Selatan. 70654</p>
                        <iframe src="https://maps.google.com/maps?q=-3.3666631409841217,114.63917006959028&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- end -->
                                                 
                                                 <!-- Kalimantan Tengah -->
                                                 <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Kalimantan Tengah</h5>

                         
  
                 
              
                    
                  
                    <!-- Palangkaraya -->
                    <div class="provinsi" onclick="toggleAddress('address_palangkaraya', this)">
                        <h5>Palangkaraya</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_palangkaraya" class="address" style="display: none;">
                        <p>JL.Temanggung Tilung komplek Pertokoan No.111 RT.002 RW.008 kec.Jekan Raya Kel.Menteng, 73111</p>
                        <iframe src="https://maps.google.com/maps?q=-2.2136349439404963,113.90589926494951&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    
                    <!-- Pangkalanbun -->
                    <div class="provinsi" onclick="toggleAddress('address_pangkalanbun', this)">
                        <h5>Pangkalanbun</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_pangkalanbun" class="address" style="display: none;">
                        <p>Jl. Matnoor Kel. Baru, Kec. Arut Selatan, Kab. Kotawaringin Barat, Kalimantan Tengah. 74113</p>
                        <iframe src="https://maps.google.com/maps?q=-2.6735223,111.6463959&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Sampit -->
                    <div class="provinsi" onclick="toggleAddress('address_sampit', this)">
                        <h5>Sampit</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_sampit" class="address" style="display: none;">
                        <p>Ruko Biru Jl. Yos Sudarso No. 36, RT. 13/5 Kel. Mentawa Baru Hulu, Kec. Mentawa Baru Ketapang, Kab. Kotawaringin Timur, Kalimantan Tengah. 74322</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3985.8980786772036!2d112.9588380507904!3d-2.54011311457135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de2bfca0899a9ed%3A0x153532de6927be5c!2sGraha%20Kfno%20Sampit!5e0!3m2!1sen!2sus!4v1757671615080!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- end -->
                                                 <!-- Kalimantan Timur -->
                                                 <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Kalimantan Timur</h5>

                         
  
                 
              
                    
                  
                     <!-- Balikpapan -->
                    <div class="provinsi" onclick="toggleAddress('address_balikpapan', this)">
                        <h5>Balikpapan</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_balikpapan" class="address" style="display: none;">
                        <p>Ruko Balikpapan Baru (belakang mall Fantasi) Blok. FJ.1 No.07, Kec.Balikpapan Selatan Kel.Damai, 76114</p>
                        <iframe src="https://maps.google.com/maps?q=-1.2591706,116.8576581&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    
                    <!-- Samarinda -->
                    <div class="provinsi" onclick="toggleAddress('address_samarinda', this)">
                        <h5>Samarinda</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_samarinda" class="address" style="display: none;">
                        <p>Jl. Bukit Alaya, Ruko Alaya Junction LC-07 Kec.Sungai Pinang Kel.Sungai Pinang Dalam, 75117</p>
                        <iframe src="https://maps.google.com/maps?q=-0.4662538,117.1717114&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- end -->
                                                 <!-- Kalimantan Barat -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Kalimantan Barat</h5>

                         
  
                 
              
                    
                   <!-- Pontianak -->
                    <div class="provinsi" onclick="toggleAddress('address_pontianak', this)">
                        <h5>Pontianak</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_pontianak" class="address" style="display: none;">
                        <p>Jl Dr. Wahidin Sudirohusodo No.26 C, RT.003/RW.002 Kec.Pontianak Kota Kel.Sungai, 78116</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.817410831455!2d109.3109332620491!3d-0.03868701501669352!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d590d7d161ee9%3A0x9dfadc202736a3b5!2sJl.%20Dr.%20Wahidin.%20S%20No.26%20C%2C%20Sungai%20Bangkong%2C%20Kec.%20Pontianak%20Kota%2C%20Kota%20Pontianak%2C%20Kalimantan%20Barat%2078113%2C%20Indonesia!5e0!3m2!1sen!2sus!4v1757672416815!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- end -->
                             <!-- Lampung -->
                                                  <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Lampung</h5>

                         
  
                 
                   <!-- Bandar Lampung -->
                    <div class="provinsi" onclick="toggleAddress('address_lampung', this)">
                        <h5>Bandar Lampung</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_lampung" class="address" style="display: none;">
                        <p>Jl. Teuku Umar No. 36 Kel. Surabaya, Kec. Kedaton, Kota Bandar Lampung, Lampung. 35141</p>
                        <iframe src="https://maps.google.com/maps?q=-5.3889962,105.2371069&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <!-- end -->
                                                 <!-- NTB -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Nusa Tenggara Barat</h5>

                         
  <!-- Mataram -->
                    <div class="provinsi" onclick="toggleAddress('address_mataram', this)">
                        <h5>Mataram</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_mataram" class="address" style="display: none;">
                        <p>Jl. Brawijaya, Kec.Mataram, kel.Cakranegara, Prov. Nusa Tenggara Barat, Kode pos 83233,</p>
                        <p>Telp : (0370) 574525</p>
                        <iframe src="https://maps.google.com/maps?q=-8.5959193,116.1263882&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- End -->
                                                 <!-- ntt -->  
                                                    <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Nusa Tenggara Timur</h5>

                         
  
                 
              
                    
                    <!-- Kupang -->
                    <div class="provinsi" onclick="toggleAddress('address_kupang', this)">
                        <h5>Kupang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_kupang" class="address" style="display: none;">
                        <p>Jl. W.J. Lalamentik, RT. 23/06 Kel. Oebobo, Kec. Oebobo, Kota Kupang, Nusa Tenggara Timur. 85111</p>
                        <iframe src="https://maps.google.com/maps?q=-10.1687877,123.605706&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <!-- End -->
               

 
    <!-- Riau -->
                                              <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Riau</h5>

                         
  
                 
                   

                    <!-- Batam -->
                    <div class="provinsi" onclick="toggleAddress('address_batam', this)">
                        <h5>Batam</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_batam" class="address" style="display: none;">
                        <p>Grand Niaga Mas Blok B No. 62 Kel. Belian, Kec. Batam Kota, Kota Batam, Kep Riau. 29464</p>
                        <iframe src="https://maps.google.com/maps?q=1.1157838,104.0582251&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Duri -->
                    <div class="provinsi" onclick="toggleAddress('address_duri', this)">
                        <h5>Duri</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>  
                    </div>
                    <div id="address_duri" class="address" style="display: none;">
                        <p>Jl. Hangtuah No. 7 Kel. Duri Barat, Kec. Mandau Kab. Bengkalis, Riau. 28884</p>
                        <iframe src="https://maps.google.com/maps?q=1.2802566,101.1681313&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                     <!-- Pekanbaru -->
                    <div class="provinsi" onclick="toggleAddress('address_pekanbaru', this)">
                        <h5>Pekanbaru</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_pekanbaru" class="address" style="display: none;">
                        <p>Komplek Royal Platinum Jl. S.M. Amin No. 89 HH Kel. Simpang Baru, Kec. Tampan Kota kota Pekanbaru, Riau. 28293</p>
                        <iframe src="https://maps.google.com/maps?q=0.4790406,101.3918459&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- end -->
                                                 <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Sumatera Selatan</h5>

                         
  
                   

                    <!-- Baturaja -->
                    <div class="provinsi" onclick="toggleAddress('address_baturaja', this)">
                        <h5>Baturaja</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_baturaja" class="address" style="display: none;">
                        <p>Jl. Dr. Moh Hatta No. 1067 A, RT. 18/05 Kel. Kemalaraja, Kec. Baturaja, Kab. Ogan Komring Ulu, Sumatera Selatan. 3211</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248.72159537786314!2d104.17396338717869!3d-4.112430708823914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e39af5cf54887e9%3A0x650016a9d1ff4b8f!2sGRATAMA%20FINANCE!5e0!3m2!1sen!2sid!4v1757492599654!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Lubuklinggau -->
                    <div class="provinsi" onclick="toggleAddress('address_lubuklinggau', this)">
                        <h5>Lubuklinggau</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_lubuklinggau" class="address" style="display: none;">
                        <p>Jl. Sultan Mahmud Baddarudin Kel. Tanah Periuk, Kec. Lubuklinggau Selatan II, Kota Lubuklinggau, Sumatera Selatan. 31611</p>
                        <iframe src="https://maps.google.com/maps?q=-3.2791876,102.920049&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Palembang -->
                    <div class="provinsi" onclick="toggleAddress('address_palembang', this)">
                        <h5>Palembang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_palembang" class="address" style="display: none;">
                        <p>Jl. Kebun Bunga No. 1565, RT.57/13 Kel. Kebun Bunga, Kec. Sukarami Kota Palembang, Sumatera Selatan. 30152</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d249.04111564712187!2d104.71977994224578!3d-2.9144225576480403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b73892817ec37%3A0xabc32a9a18c0e4ec!2sGratama%20Finance!5e0!3m2!1sen!2sus!4v1757662333176!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                              
                                                <!-- End -->
                                                 <!-- Sumbar -->
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Sumatera Barat</h5>

                         
  <!-- Bukit Tinggi -->
                    <div class="provinsi" onclick="toggleAddress('address_bukit_tinggi', this)">
                        <h5>Bukit Tinggi</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_bukit_tinggi" class="address" style="display: none;">
                        <p>Jl. Veteran No. 213 A Kel. Kubu Gulai Bancah, Kec. Mandiangin Koto Selayan, Kota Bukittinggi, Sumatera Barat. 26122</p>
                        <iframe src="https://maps.google.com/maps?q=-0.2901695,100.3641552&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                  <div class="provinsi" onclick="toggleAddress('address_padang', this)">
                        <h5>Padang</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_padang" class="address" style="display: none;">
                        <p>Jl. Kis Mangunsarkoro No. 3C Kel. Jati Baru, Kec. Padang Timur, Kota Padang, Sumatera Barat. 25129</p>
                        <iframe src="https://maps.google.com/maps?q=-0.9342018,100.3631127&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    
                </div>
                                                

<div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Sumatera Utara</h5>

                         
  
                 
              
                    
                  
                   <!-- Binjai -->
                    <div class="provinsi" onclick="toggleAddress('address_binjai', this)">
                        <h5>Binjai</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_binjai" class="address" style="display: none;">
                        <p>Jl. Teuku Amir Hamzah No. 382 Kel. Jati Karya, Kec. Binjai Utara, Kota Binjai, Sumatera Utara. 20374</p>
                        <iframe src="https://maps.google.com/maps?q=3.624036253400754, 98.50506881056653&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Medan -->
                    <div class="provinsi" onclick="toggleAddress('address_medan', this)">
                        <h5>Medan</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_medan" class="address" style="display: none;">
                        <p>Jl. Gagak Hitam No. C 90 Kel. Seisikambing B, Kec. Medan Sunggal, Kota Medan, Sumatera Utara. 20122</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.035364858813!2d98.62425307567575!3d3.579348350356111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30312fad63d8b163%3A0xfeedf784cb41028b!2sGRATAMA%20FINANCE!5e0!3m2!1sen!2sus!4v1757662170724!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Pemantang Siantar -->
                    <div class="provinsi" onclick="toggleAddress('address_siantar', this)">
                        <h5>Pemantang Siantar</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_siantar" class="address" style="display: none;">
                        <p>Jl. Handayani No. 4 Kel. Bah Kapul, Kec. Siantar Silatasari, Kota Pemantang Siantar, Sumatera Utara. 21139</p>
                        <iframe src="https://maps.google.com/maps?q=2.9569957,99.0383100&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Rantau Prapat -->
                    <div class="provinsi" onclick="toggleAddress('address_prapat', this)">
                        <h5>Rantau Prapat</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_prapat" class="address" style="display: none;">
                        <p>Jl. SM. Raja Komplek M88 No. 9H Kel. Bakaran Batu, Kec. Rantau Selatan, Kab. Labuhanbatu, Sumatera Utara. 21421</p>
                        <iframe src="https://maps.google.com/maps?q=2.0781123,99.8513182&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- End -->
                                                  <!-- Sulawesi Tengah -->
                                                   <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Sulawesi Tengah</h5>

                         
  
                 
              
                    <!-- Palu -->
                    <div class="provinsi" onclick="toggleAddress('address_palu', this)">
                        <h5>Palu</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_palu" class="address" style="display: none;">
                        <p>JL. Dewi Sartika No. 80 Kel. Patebo, Kec. Palu Selatan, Kota Palu, Sulawesi Tengah. 94114</p>
                        <iframe src="https://maps.google.com/maps?q=-0.935529,119.8966807&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- end -->
                                                 <!-- suteng -->
                                                    <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Sulawesi Tenggara</h5>

                         
  
                 
              
                    
                  
                   <!-- Kendari -->
                    <div class="provinsi" onclick="toggleAddress('address_kendari', this)">
                        <h5>Kendari</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_kendari" class="address" style="display: none;">
                        <p>Jl. Sorumba No. 53 Kel. Wowanggu, Kec. Kadia, Kota Kendari, Sulawesi Tenggara. 93118</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3980.1204080211874!2d122.50265817570941!3d-3.9956570445915887!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d988db366208197%3A0xe94f0eb079fa538d!2sGRATAMA%20FINANCE!5e0!3m2!1sen!2sid!4v1757660463000!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                                                <!-- End -->
                                                    <div class="col-md-6 col-lg-4 mb-4">
                                                    <i class="fa fa-map-marker-alt fa-2x primary float-start me-4"></i>
                                                    <h5 class="fw-bolder">Sulawesi Selatan</h5>

                         
  <!-- Bone -->
                    <div class="provinsi" onclick="toggleAddress('address_bone', this)">
                        <h5>Bone</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_bone" class="address" style="display: none;">
                        <p>Jl. Sukawati Barat No. 17 K Kel. Macege, Kec. Tanete Riattang Barat, Kab. Bone, Sulawesi Selatan. 92732</p>
                        <iframe src="https://maps.google.com/maps?q=-4.5441601,120.3185319&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                 <!-- Makassar -->
                    <div class="provinsi" onclick="toggleAddress('address_makassar', this)">
                        <h5>Makassar</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_makassar" class="address" style="display: none;">
                        <p>Jl. Adiyaksa Lama No. 20 Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan. 90221</p>
                        <iframe src="https://maps.google.com/maps?q=-5.1601724,119.4464177&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Parepare -->
                    <div class="provinsi" onclick="toggleAddress('address_parepare', this)">
                        <h5>Parepare</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_parepare" class="address" style="display: none;">
                        <p>Jl. Agus salim No 172 B, Kel.Ujung Kec.Labukkang, 91111</p>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m1 2!1m3!1d3980.0129277610736!2d119.6216908757094!3d-4.017746644713991!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95bbd8c1974fc9%3A0xa6d72c6829234c6!2sPT.%20Gratama%20Finance%20Parepare!5e0!3m2!1sen!2sid!4v1757667969720!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Palopo -->
                    <div class="provinsi" onclick="toggleAddress('address_palopo', this)">
                        <h5>Palopo</h5>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </div>
                    <div id="address_palopo" class="address" style="display: none;">
                        <p>Jl. Jend. Sudirman (Poros Binturu) Kel. Binturu, Kec. Wara Selatan. Kota Palopo - Sulawesi Selatan 91926</p>
                        <iframe src="https://maps.google.com/maps?q=-3.0172416,120.2054064&z=15&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    
                </div>
                                                <!-- end-->
                                            </div>
                                        </div>

                                        <script>
                                            
function initMap() {
    const map = new google.maps.Map(document.getElementById("map"), {
        center: { lat: -34.397, lng: 150.644 }, // Ganti dengan lokasi yang diinginkan
        zoom: 8,
        mapTypeId: google.maps.MapTypeId.ROADMAP // Jenis peta awal
    });

    // Menambahkan kontrol Pegman ke peta
    map.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(
        new google.maps.StreetViewControl()
    );

    // Atau untuk langsung menampilkan Street View (jika diinginkan):
    /*
    const streetViewPanorama = new google.maps.StreetViewPanorama(
        document.getElementById("map"),
        {
            position: { lat: -34.397, lng: 150.644 }, // Ganti dengan lokasi yang diinginkan
            zoom: 8,
            addressControl: true,
            zoomControl: true,
            mapTypeControl: true,
            streetViewControl: true,
        }
    );
    map.setStreetView(streetViewPanorama);
    */
}
                                            function toggleAddress(addressId) {
                                                const addressElement = document.getElementById(addressId);
                                                if (addressElement.style.display === "none") {
                                                    addressElement.style.display = "block";
                                                } else {
                                                    addressElement.style.display = "none";
                                                }
                                            }

                                            let currentOpen = null; // Variabel untuk melacak elemen yang sedang terbuka

                                            function toggleAddress(id) {                                                             
                                                const addressElement = document.getElementById(id);

                                                if (currentOpen && currentOpen !== addressElement) {
                                                    // Tutup elemen yang sedang terbuka jika berbeda
                                                    currentOpen.style.display = "none";
                                                }

                                                if (addressElement.style.display === "none") {
                                                    // Buka elemen jika sedang tertutup
                                                    addressElement.style.display = "block";
                                                    currentOpen = addressElement; // Update elemen yang sedang terbuka
                                                } else {
                                                    // Tutup elemen jika sedang terbuka
                                                    addressElement.style.display = "none";
                                                    currentOpen = null; // Reset elemen yang terbuka
                                                }
                                            }
                                        </script>


                                        <style>
                                             .navbar .dropdown-item:hover {
    background-color: #cccccc;
  }

                                            .address {
                                                margin-top: 10px;
                                                padding: 10px;
                                                border: 1px solid #ddd;
                                                border-radius: 5px;
                                                background-color: #f9f9f9;
                                            }
                                           .provinsi {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 25px;
        border-bottom: 1px solid black; /* This creates the thin line */

}
.provinsi:last-child {
    border-bottom: none; /* This removes the line from the last item */
}
                                            .provinsi .arrow-icon {
    color: #6c757d;
    transition: transform 0.3s ease-in-out;
}
.provinsi .arrow-icon.rotated {
    transform: rotate(180deg);
}
                                        </style>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- WA -->

<a href="https://wa.me/6287736879970?text=Hello%20there!" class="whatsapp-button" target="_blank">
  <i class="fab fa-whatsapp"></i>
</a>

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
 <a href="https://wa.me/6287736879970?text=Hello%20there!" class="whatsapp-button" target="_blank">
  <i class="fab fa-whatsapp"></i>
</a>
  <style>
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
.footer-top {
    background-image: url('assets/img/194.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 20px 40px;
    position: relative;
    z-index: 1; /* Memastikan konten di atas overlay */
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
.nav-link.active {
    color: #ff4081;
    border-bottom: 4px solid #ff4081;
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootsidemenu@1.0.2/dist/bootsidemenu.min.js"></script>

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
        function toggleAddress(id, element) {
            const currentAddressDiv = document.getElementById(id);
            const currentIcon = element.querySelector('.arrow-icon');
            const isOpening = currentAddressDiv.style.display === "none";

            // Close all other open addresses and reset their icons
            const allAddressDivs = document.querySelectorAll('.address');
            allAddressDivs.forEach(div => {
                if (div.id !== id) {
                    div.style.display = 'none';
                }
            });

            const allProvinsiDivs = document.querySelectorAll('.provinsi');
            allProvinsiDivs.forEach(provinsi => {
                const icon = provinsi.querySelector('.arrow-icon');
                if (icon && icon !== currentIcon) {
                    icon.classList.remove('rotated');
                }
            });

            // Toggle the clicked address
            if (isOpening) {
                currentAddressDiv.style.display = "block";
                currentIcon.classList.add('rotated');
            } else {
                currentAddressDiv.style.display = "none";
                currentIcon.classList.remove('rotated');
            }
        }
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
        document.addEventListener('contextmenu', function (e) {
            if (e.target.tagName === 'IMG') {
                e.preventDefault();
            }
        });
        
    </script>
 
</body>
</head>
</html>