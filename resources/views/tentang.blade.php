<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Tasty Food</title>
    <style> 
    * { 
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body { 
      font-family: Arial, sans-serif;
      background: #fff;
      color: #111;
      line-height: 1.6;
    }

    /* NAVBAR */
    nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 60px;
      background: transparent;
      position: absolute;
      width: 100%;
      top: 0;
      z-index: 1000;
    }

    nav h2 {
      font-size: 24px;
      font-weight: 800;
      color: #fff;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 30px;
    }

    nav ul li {
      font-size: 16px;
      font-weight: 500;
    }

    nav ul li a {
      text-decoration: none;
      color: white;
      transition: 0.3s;
    }

    nav ul li a:hover {
      color: orange;
    }

    /* ===== TOGGLE (hamburger) ===== */
    .menu-toggle {
      display: none;
      font-size: 30px;
      color: white;
      cursor: pointer;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      nav {
        padding: 15px 30px;
      }

      nav ul {
        display: none;
        flex-direction: column;
        background: rgba(0,0,0,0.9);
        position: absolute;
        top: 70px;
        right: 20px;
        width: 200px;
        padding: 15px;
        border-radius: 8px;

        /* animasi */
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease;
      }

      nav ul.show {
        display: flex;
        max-height: 400px;
      }

      .menu-toggle {
        display: block;
      }
    }


    /* Hero section */
    .hero-tentang {
      background: url('ASET/bg-1.png') no-repeat center center/cover;
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      text-align: center;

    }

    .hero-tentang h1 {
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        top: 50%;
        left: 60px;
        z-index: 2;
        position: absolute;   
    }

    /* Tentang Section */
    .tentang-container {
    display: flex;
    gap: 40px;
    padding: 60px 80px;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    background-color: #f9f9f9;
}

.tentang-text {
    flex: 1;
    min-width: 280px;
    max-width: 600px;
}

.tentang-text h2 {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 15px;
}

.tentang-text p {
    color: #333;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 10px;
}

.tentang-img {
    flex: 1;
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.tentang-img img {
    width: 190px;
    height: 260x;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}


    /* Visi Misi */
    .visi-misi {
    background-color: #fff;
    padding: 80px 100px;
    display: flex;
    flex-direction: column;
    gap: 60px;
    margin-top: 50px;
  }

  .visi-misi-item {
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
  }

  .visi-misi-item.reverse {
    flex-direction: row-reverse;
  }

  .visi-misi-images {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    flex: 1;
    justify-content: flex-start;
  }

  .visi-images img {
    width: 200px;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  .misi-images img {
    width: 350px;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  .visi-misi-text {
    flex: 1;
    min-width: 280px;
  }

  .visi-misi-text h2 {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 10px;
  }

  .visi-misi-text p {
    font-size: 20px;
    line-height: 1.7;
    color: #333;
  }

  @media (max-width: 768px) {
    .visi-misi-item, .visi-misi-item.reverse {
      flex-direction: column;
      text-align: center;
    }
  }

    /* Footer */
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


  <div class="hero-tentang">
    <h1>TENTANG KAMI</h1>
  </div>

  <section class="tentang-container">
    <div class="tentang-text">
      <h2>TASTY FOOD</h2>
      <p style="font-weight: bold;" >Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel uctus ex. Fusce sit amet viverra ante.</p>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel uctus ex. Fusce sit amet viverra ante.</p>
    </div>
    <div class="tentang-img">
      <img src="{{('ASET/galeri-1.jpg')}}" alt="">
      <img src="{{('ASET/berita-2.jpg')}}" alt="">
    </div>
  </section>

  <section class="visi-misi">
  <!-- VISI -->
  <div class="visi-misi-item">
    <div class="visi-images">
      <img src="ASET/berita-5.jpg" alt="Foto Visi 1">
      <img src="ASET/tentang-2.jpg" alt="Foto Visi 2">
    </div>
    <div class="visi-misi-text">
      <h2>VISI</h2>
      <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus. 
        Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus et suscipit. 
        Curabitur facilisis lectus vitae eros malesuada eleifend. Mauris eget tellus odio. 
        Phasellus vestibulum turpis ac sem commodo, at posuere eros consequat.
      </p>
    </div>
  </div>

  <!-- MISI -->
  <div class="visi-misi-item reverse">
    <div class="misi-images">
      <img src="ASET/berita-1.jpg" alt="Foto Misi">
    </div>
    <div class="visi-misi-text">
      <h2>MISI</h2>
      <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus. 
        Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus et suscipit. 
        Curabitur facilisis lectus vitae eros malesuada eleifend. Mauris eget tellus odio. 
        Phasellus vestibulum turpis ac sem commodo, at posuere eros consequat.
      </p>
    </div>
  </div>
</section>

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
