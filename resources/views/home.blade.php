<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tasty Food</title>
  <style>
 /* Responsive */
@media (max-width: 768px) {
  .berita-wrapper {
    flex-direction: column;
  }
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  line-height: 1.6;
  background: #fff;
  color: #111;
}

/* NAVIGASI */
nav {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 40px;
  padding: 15px 40px;
  background: transparent;
  position: relative;
  z-index: 1000;
}

nav h2 {
  font-size: 24px;
  font-weight: 800;
}

nav ul {
  list-style: none;
  display: flex;
  gap: 30px;
}

nav ul li a {
  text-decoration: none;
  color: black;
  font-weight: 400;
  font-size: 13px;
}

/* Hamburger default hidden */
.hamburger {
  display: none;
  font-size: 26px;
  cursor: pointer;
  margin-left: auto; /* dorong ke kanan */
}


/* HEADER */
header {
  display: flex;
  align-items: center;
  padding: 100px 60px;
  background: #f5f5f5;
  gap: 60px;
  position: relative;
  overflow: hidden;
  margin-top: -90px;
}

header .left {
  flex: 1;
  padding-right: 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding-top: 90px;
}

header .left h3 {
  font-size: 32px;
  color: #111;
  font-weight: 400;
  margin-bottom: 10px;
  position: relative;
  padding-top: 20px;
}

header .left h3::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100px;
  height: 2px;
  background: #111;
}

header .left h1 {
  font-size: 50px;
  font-weight: 800;
  margin-bottom: 20px;
  margin-top: 0;
}

header .left p {
  font-size: 16px;
  max-width: 500px;
  color: #333;
  line-height: 1.8;
  margin-bottom: 30px;
}

header .left .btn {
  background: black;
  color: white;
  padding: 14px 30px;
  text-decoration: none;
  font-weight: bold;
  display: inline-block;
  text-align: center;
  width: fit-content;
  min-width: 150px;
}

header .right {
  flex: 1;
  display: flex;
  justify-content: flex-end;
  align-items: flex-start;
  position: relative;
  overflow: visible;
  height: 100%;
}

header .right img {
  width: 750px;
  max-width: none;
  height: auto;
  object-fit: cover;
  object-position: top right;
  position: absolute;
  right: -250px;
  top: -500px;
  z-index: 1;
}

/* RESPONSIVE */
@media (max-width: 992px) {
  nav {
    padding: 20px 30px;
  }

 /* Default (desktop) */
.menu-toggle {
      display: none;
      font-size: 28px;
      cursor: pointer;
    }

/* Mobile */
 @media (max-width: 768px) {
  nav ul {
      display: none;
      flex-direction: column;
      background:  white;
      position: absolute;
      top: 60px;
      right: 10px;
      width: 200px;
      padding: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

nav ul.show {
    display: flex;
   }

.menu-toggle {
    display: block;
   }
 }

header {
  flex-direction: column; 
  padding: 80px 30px;
  text-align: center;
  gap: 40px;
}

header .left {
  padding: 0;
  align-items: center;
}

header .left h1 {
  font-size: 36px;
}

header .left h3 {
  font-size: 24px;
}

header .left p {
  max-width: 100%;
}

header .right {
  justify-content: center;
}

header .right img {
  position: relative; 
  right: 0;
  top: 0;
  width: 100%;
  max-width: 400px;
  }
}

@media (max-width: 768px) {
header {
  flex-direction: column;
  padding: 60px 20px;
  gap: 30px;
}

header .right {
  order: -1; 
  justify-content: center;
  align-items: center;
  width: 100%;
  position: relative;
  height: auto;
}

header .right img {
  position: relative; 
  right: 0;
  top: 0;
  width: 100%;   
  max-width: 400px; 
  height: auto;
}

header .left {
  order: 2; 
  padding: 0;
  text-align: center;
}

header .left h1 {
  font-size: 32px;
}

header .left h3 {
  font-size: 20px;
}

header .left p {
  font-size: 14px;
  max-width: 100%;
  margin: 0 auto 20px auto;
}

header .left .btn {
  margin: 0 auto;
  }
}

/* TENTANG */
.tentang-kami {
  text-align: center;
}

.content-tentang {
  padding: 80px 20px 40px;
  max-width: 800px;
  margin: 0 auto;
}

.content-tentang h2 {
  font-size: 24px;
  font-weight: 800;
  margin-bottom: 20px;
}

.content-tentang p {
  max-width: 550px;
  justify-content: center;
  margin: auto;
  font-size: 16px;
  color: #444;
  line-height: 1.8;
  margin-bottom: 15px;
}

.garis {
  width: 60px;
  height: 2px;
  background-color: #111;
  margin: 0 auto;
}

.bg-card {
  background: url('ASET/bg-1.png') no-repeat center center / cover;
  padding: 90px 80px;
}

.card-container {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}

.card {
  background: #fff;
  width: 220px;
  padding: 80px 20px 30px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  position: relative;
  text-align: center;
}

.card img {
  width: 150px;
  height: 150px;
  border-radius: 50%;
  object-fit: cover;
  position: absolute;
  top: -60px;
  left: 50%;
  transform: translateX(-50%);
 
}

.card h4 {
  font-size: 20px;
  font-weight: bold;
  margin-top: 20px;
  margin-bottom: 10px;
}

.card p {
  font-size: 13px;
  color: #444;
  line-height: 1.5;
}

/* BERITA */
.berita-kami {
  padding: 40px;
  background-color: #f5f5f5;
}

.berita-kami h2 {
  text-align: center;
  font-size: 28px;
  margin-bottom: 40px;
  font-weight: bold;
}

.berita-wrapper {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

/* Card besar */
.berita-besar {
  flex: 2;
  background: #f9f9f9;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
}

.berita-besar img {
  width: 120%;
  height: 240px;
  object-fit: cover;
}

.isi-besar {
  padding: 50px;
}

.isi-besar h3 {
  font-size: 20px;
  margin-bottom: 10px;
}

.isi-besar p {
  font-size: 14px;
  margin-bottom: 40px;
}

.isi-besar a {
  text-decoration: none;
  color:rgb(235, 146, 68);
  font-weight: bold;
}

/* Wrapper card kecil */
.berita-kecil-wrapper {
  flex: 3;
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

.berita-kecil {
  background: white;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  overflow: hidden;
  text-align: center;
  padding-bottom: 10px;
}

.berita-kecil img {
  width: 100%;
  height: 120px;
  object-fit: cover;
}

.berita-kecil p {
  font-size: 15px;
  margin: 8px 5px;
}

.berita-kecil a {
  text-decoration: none;
  color:rgb(235, 146, 68);
  font-weight: bold;
}

/* Responsive */
@media (max-width: 768px) {
  .berita-wrapper {
    flex-direction: column;
  }

  .berita-kecil-wrapper {
    grid-template-columns: 1fr 1fr;
  }
}

.center-text {
  text-align: center;
  margin-bottom: 40px; 
}

.center-text h2 {
  font-size: 28px;
  font-weight: bold;
  display: inline-block; 
  margin: 0 auto;       
}

/* GALERI */
.gallery-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(200px, 1fr));
  gap: 20px;
  justify-content: center;
  max-width: 1000px;
  margin: 0 auto;
}

.gallery-grid img {
  width: 100%;
  height: 20rem;
  object-fit: cover;
  border-radius: 10px;
}

.hidden {
  opacity: 0;
  transform: scale(0.95);
  pointer-events: none;
  position: absolute;
}

.btn-center {
  display: flex;
  justify-content: center;
  margin-top: 60px;
  margin-bottom: 60px;
}

.btn-center a {
  background: black;
  color: white;
  padding: 12px 28px;
  text-decoration: none;
  font-weight: bold;
}

/*  RESPONSIVE */
@media (max-width: 992px) {
  .gallery-grid {
    grid-template-columns: repeat(2, 1fr); /* Tablet: 2 kolom */
  }
}

/* Default (desktop) */
.menu-toggle {
      display: none;
      font-size: 28px;
      cursor: pointer;
    }

    /* Mobile */
    @media (max-width: 768px) {
      nav ul {
        display: none;
        flex-direction: column;
        background:  white;
        position: absolute;
        top: 60px;
        right: 10px;
        width: 200px;
        padding: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      }

      nav ul.show {
        display: flex;
      }

      .menu-toggle {
        display: block;
      }
    }

@media (max-width: 600px) {
  .gallery-grid {
    grid-template-columns: 1fr; /* HP: 1 kolom */
  }

  .gallery-grid img {
    height: auto; /* biar proporsional di layar kecil */
  }

  .btn-center a {
    padding: 10px 20px;
    font-size: 14px;
  }
}

/* FOOTER */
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

    /* --- RESPONSIVE --- */

/* Tablet */
@media (max-width: 992px) {
  .hero {
    flex-direction: column;
    text-align: center;
  }
  .hero img {
    max-width: 80%;
    margin: auto;
  }
  .menu .card,
  .berita .card,
  .galeri .card {
    width: 100%;
  }
}
</style>
</head>
<body>
<nav>
    <h2>TASTY FOOD</h2>
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>
    <ul id="menu">
        <li><a href="{{ url('/') }}">HOME</a></li>
        <li><a href="{{ url('tentang') }}">TENTANG</a></li>
        <li><a href="{{ url('/berita') }}">BERITA</a></li>
        <li><a href="{{ url('/galeri') }}">GALERI</a></li>
        <li><a href="{{ url('/kontak') }}">KONTAK</a></li>
    </ul>
</nav>

<script>
    function toggleMenu() {
      document.getElementById("menu").classList.toggle("show");
    }
  </script>

  <header>
    <div class="left">
      <h3>HEALTHY</h3>
      <h1>TASTY FOOD</h1>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare,
       augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.</p>
      <a href="{{ url('/tentang') }}" class="btn">TENTANG KAMI</a>
    </div>
    <div class="right">
      <img src="{{('ASET/img-4-2000x2000.png')}}" alt="Healthy Food">
    </div>
  </header>

  <section class="tentang-kami">
    <div class="content-tentang">
      <h2>TENTANG KAMI</h2>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare,
      augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus.
      Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
    </p>
    <div class="garis"></div>
    </div>

    <div class="bg-card">
      <div class="card-container">
        <div class="card">
        <img src="{{('ASET/img-1.png')}}" alt="" />
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
      </div>
      <div class="card">
        <img src="{{('ASET/img-2.png')}}" alt="" />
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
      </div>
      <div class="card">
        <img src="{{('ASET/img-3.png')}}" alt=""/>
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
      </div>
      <div class="card">
        <img src="{{('ASET/berita-4.png')}}" alt ="" > 
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
      </div>
    </div>
  </section>

  <section class="berita-kami">
  <h2>BERITA KAMI</h2>
  <div class="berita-wrapper">
    <!-- Card besar -->
    <div class="berita-besar">
      <img src="{{('ASET/berita-5.jpg')}}" alt="Berita Utama">
      <div class="isi-besar">
        <h3>LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPSCING ELIT.</h3>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus. Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus et suscipit. Curabitur facilisis lectus vitae
          eros malesuada eleifend. Mauris eget tellus odio. Phasellus vestibulum turpic ac sem commodo, at posuere eros consequat. </p>
          <a href="#">Baca selengkapnya</a>
      </div>
    </div>


    <div class="berita-kecil-wrapper">
      <div class="berita-kecil">
        <img src="{{('ASET/berita-1.jpg')}}" alt="Berita 1">
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
        <a href="#">Baca selengkapnya</a>
      </div>
      <div class="berita-kecil">
        <img src="{{('ASET/berita-2.jpg')}}" alt="Berita 2">
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
        <a href="#">Baca selengkapnya</a>
      </div>
      <div class="berita-kecil">
        <img src="{{('ASET/berita-3.jpg')}}" alt="Berita 3">
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
        <a href="#">Baca selengkapnya</a>
      </div>
      <div class="berita-kecil">
        <img src="{{('ASET/berita-6.jpg')}}" alt="Berita 4">
        <h4>LOREM IPSUM</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,</p>
        <a href="#">Baca selengkapnya</a>
      </div>
    </div>
  </div>
</section>

  <section>
    <div class="center-text">
      <h2>GALERI KAMI</h2>
    </div>
    <div class="gallery-grid">
    <!-- Gambar awal -->
    <img src="ASET/galeri-1.jpg">
    <img src="ASET/galeri-2.jpg">
    <img src="ASET/galeri-3.jpg">
    <img src="ASET/galeri-4.jpg">
    <img src="ASET/galeri-5.jpg">
    <img src="ASET/galeri-6.jpg">

    <!-- Gambar tambahan, awalnya disembunyikan -->
    <img src="ASET/galeri-7.jpg" class="hidden">
    <img src="ASET/galeri-8.jpg" class="hidden">
    <img src="ASET/galeri-9.jpg" class="hidden">
    <img src="ASET/galeri-10.jpg" class="hidden">
    <img src="ASET/galeri-1.jpg" class="hidden">
    <img src="ASET/galeri-2.jpg" class="hidden">
  </div>

  <div class="btn-center">
    <a href="javascript:void(0)" id="lihat-lebih">LIHAT LEBIH BANYAK</a>
  </div>
  </section>

  <script>
document.getElementById("lihat-lebih").addEventListener("click", function() {
    let hiddenImages = document.querySelectorAll(".gallery-grid .hidden");

    if (hiddenImages.length > 0) {
        hiddenImages.forEach(function(img) {
            img.classList.remove("hidden");
        });
        this.textContent = "SEMBUNYIKAN GAMBAR";
    } else {
        document.querySelectorAll(".gallery-grid img:nth-child(n+7)").forEach(function(img) {
            img.classList.add("hidden");
        });
        this.textContent = "LIHAT LEBIH BANYAK";
    }
});
</script>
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
</body>
</html>

  