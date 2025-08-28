<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kami - Tasty Food</title>

   <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
   * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Arial', sans-serif;
    }
    a {
      text-decoration: none;
    }

    /* Hero Section */
    header .hero {
      background: url('ASET/bg-1.png') no-repeat center center/cover;
      height: 400px;
      display: flex;
      justify-content: flex-start;
      align-items: center;
      position: relative;
      color: white;
      padding-left: 80px;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 60px;
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 10;
    }
    .logo {
      color: white;
      font-weight: bold;
      font-size: 18px;
    }
    .nav-links {
      display: flex;
      gap: 20px;
    }
    .nav-links li {
      list-style: none;
    }
    .nav-links a {
      color: white;
      font-weight: bold;
    }

    /* Hamburger */
    .menu-toggle {
      display: none;
      font-size: 28px;
      color: white;
      cursor: pointer;
    }

    @media (max-width:768px){
      .nav-links {
        display: none;
        flex-direction: column;
        background: rgba(0,0,0,0.95);
        position: absolute;
        top: 70px;
        right: 30px;
        width: 200px;
        padding: 15px;
        border-radius: 10px;
      }
      .nav-links.show {
        display: flex;
      }
      .menu-toggle {
        display: block;
      }
    }

    /* Hero Text (judul tengah) */
    .hero-text {
      position: absolute;
      top: 50%;
      left: 20%;
      transform: translateY(-50%);
      font-size: 50px;
      font-weight: bold;
      color: white;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.6);
    }

    /* Responsive navbar */
    @media(max-width:768px){
      .nav-links {
        display:none;
        flex-direction:column;
        background-color:rgba(0,0,0,0.95);
        position:absolute;
        top:70px;
        right:30px;
        width:200px;
        padding:15px;
        border-radius:10px;
      }
      .nav-links.show {display:flex;}
      .menu-toggle {display:block;}
      .hero-text {font-size:24px; left:20px;}
    }

/* Bagian Slide */
.slider-section {
      background-color: #f2f2f2;
      padding: 40px 0;
    }

    .carousel-inner img {
      width: 100%;
      height: auto;
      max-height: 400px; 
      object-fit: cover;
      border-radius: 16px;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(255, 255, 255, 0.8);
      border-radius: 50%;
      padding: 10px;
    }
        /* Bagian Galeri */
.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
    gap: 15px;
    padding: 20px;
}

.gallery img {
    width: 100%;
    height: 250px;    
    border-radius: 10px;
    object-fit: cover;     
}
        
        /* Bagian Footer */
        footer {
      background: #111;
      color: white;
      padding: 40px 60px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
    }
    footer h3 {
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 10px;
    }
    footer p {
      font-size: 14px;
      line-height: 1.6;
    }
    footer a {
      color: #ccc;
      text-decoration: none;
      display: block;
      margin: 4px 0;
    }
    footer a:hover {
      color: orange;
    }
    footer .social {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }
    footer .social img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
    }
    footer .contact-info p {
      margin: 5px 0;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

   /* Default (Desktop) */
.nav-links {
  display: flex;
  gap: 20px;
  align-items: flex-start;
}

.nav-links li {
  list-style: none;
}

.nav-links a {
  color: white;
  font-weight: bold;
  display: block;
  padding: 8px 0;
  text-decoration: none;
}

/* Mobile */
@media (max-width: 768px) {
  .nav-links {
    display: none;
    flex-direction: column;
    background-color: rgba(0, 0, 0, 0.95);
    position: absolute;
    top: 70px;
    right: 30px;
    width: 200px;
    padding: 15px;
    border-radius: 10px;
    z-index: 999;
  }

  .nav-links.show {
    display: flex;
  }

  .nav-links li {
    margin: 10px 0;
  }
}
    </style>
</head>
<body>
<header>
<div class="hero">
    <div class="navbar">
      <div class="logo">TASTY FOOD</div>
      <div class="menu-toggle" onclick="toggleMenu()">☰</div>
      <nav>
      <ul class="nav-links">
           <li><a href="{{ url('/') }}">HOME</a>
           <li><a href="{{ url('/tentang') }}">TENTANG</a>
           <li><a href="{{ url('/berita') }}">BERITA</a>
           <li><a href="{{ url('/galeri') }}">GALERI</a>
           <li><a href="{{ url('/kontak') }}">KONTAK</a>
       </ul>
        </nav>
    </div>
    <div class="hero-text">GALERI KAMI</div>
</header>

<script>
  function toggleMenu(){
    document.querySelector('.nav-links').classList.toggle('show');
  }
</script>

<section class="slider-section text-center">
    <div class="container">
      <h2 class="mb-4">GALERI KAMI</h2>
      <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="ASET/galeri-2.jpg" class="d-block w-100" alt="Gambar 1">
          </div>
          <div class="carousel-item">
            <img src="ASET/galeri-5.jpg" class="d-block w-100" alt="Gambar 2">
          </div>
          <div class="carousel-item">
            <img src="ASET/galeri-3.jpg" class="d-block w-100" alt="Gambar 3">
          </div>
        </div>
        <!-- Tombol Previous -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Sebelumnya</span>
        </button>
        <!-- Tombol Next -->
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Selanjutnya</span>
        </button>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

    <div class="gallery">
        <img src="{{('ASET/galeri-7.jpg')}}" alt="1">
        <img src="{{('ASET/galeri-8.jpg')}}" alt="2">
        <img src="{{('ASET/galeri-9.jpg')}}" alt="3">
        <img src="{{('ASET/galeri-10.jpg')}}" alt="4">
        <img src="{{('ASET/galeri-1.jpg')}}" alt="5">
        <img src="{{('ASET/galeri-3.jpg')}}" alt="6">
        <img src="{{('ASET/berita-5.jpg')}}" alt="7">
        <img src="{{('ASET/berita-3.jpg')}}" alt="8">
        <img src="{{('ASET/berita-6.jpg')}}" alt="9">
        <img src="{{('ASET/berita-2.jpg')}}" alt="10">
        <img src="{{('ASET/berita-1.jpg')}}" alt="11">
        <img src="{{('ASET/galeri-6.jpg')}}" alt="12">
    </div>

    <footer>
    <div class="about">
      <h3>Tasty Food</h3>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
      <div class="social">
        <img src="ASET/facebook-1.png" alt="Facebook">
        <img src="ASET/twitter-1.png" alt="Twitter">
      </div>
    </div>
    <div class="links">
      <h3>Useful Links</h3>
      <a href="#">Blog</a>
      <a href="#">Hewan</a>
      <a href="#">Galeri</a>
      <a href="#">Testimoni</a>
    </div>
    <div class="privacy">
      <h3>Privacy</h3>
      <a href="#">Karir</a>
      <a href="#">Tentang Kami</a>
      <a href="#">Kontak Kami</a>
      <a href="#">Servis</a>
    </div>
    <div class="contact-info">
      <h4>Contact Info</h4>
      <p><img src="ASET/surat-2.png"> tastyfood@gmail.com</p>
      <p><img src="ASET/call-1.png"> +62 812 3456 7890</p>
      <p><img src="ASET/place-1.png"> Kota Bandung, Jawa Barat</p>
    </div>
  </footer>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>