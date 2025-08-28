<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - Tasty Food</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: Arial, sans-serif;
        }

        .hero {
            height: 400px;
            background: url('ASET/bg-1.png') no-repeat center center/cover;
            color: white;
            position: relative;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 50px;
        }

        .navbar .logo {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .navbar ul {
            list-style: none;
            display: flex;
        }

        .navbar ul li {
            margin-left: 25px;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .navbar ul li a:hover {
            text-decoration: underline;
        }

        /* Menu toggle button (burger icon) */
  .menu-toggle {
    display: none;
    font-size: 28px;
    color: white;
    cursor: pointer;
    user-select: none;
  }

  /* Responsive styles */
  @media (max-width: 768px) {
    .menu-toggle {
      display: block;
    }

    .nav-links {
      position: fixed;
      top: 70px; 
      right: 0;
      background-color: rgba(0, 0, 0, 0.85);
      flex-direction: column;
      width: 250px;
      padding: 20px;
      gap: 15px;
      border-radius: 8px 0 0 8px;
      transform: translateX(100%);
      transition: transform 0.3s ease-in-out;
      z-index: 999;
    }

    .nav-links.active {
      transform: translateX(0);
    }
  }

        .hero-text {
            position: absolute;
            top: 50%;
            left: 60px;
            font-size: 36px;
            font-weight: bold;
        }

        .hero-text h1 {
            font-size: 42px;
            font-weight: bold;
        }
    

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar ul {
                flex-direction: column;
                margin-top: 10px;
            }

            .navbar ul li {
                margin: 10px 0;
            }

            .hero-text h1 {
                font-size: 32px;
            }
        }

        .contact-section {
            padding: 60px 40px;
            background-color: #fff;
        }

        .contact-section h2 {
            margin-bottom: 30px;
            font-size: 1.6em;
            color: #333;
        }

        .contact-info-section {
            display: flex;
            justify-content: center;
            gap: 30px;
            padding: 40px 20px;
            background-color: #fff;
        }

        .contact-info-section h3 {
          font-size: 20px;
        }

        .info-card {
            text-align: center;
        }

        .info-card img {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
        }

        /* Map Section */
        .map-section {
            background-color: #fff;
            padding: 0 20px 40px 20px;
        }

        .map-section iframe {
            border-radius: 10px;
            width: 100%;
        }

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
    <!-- Hero Section -->
    <section class="hero">
        <nav class="navbar navbar-expand-md navbar-dark bg-transparent">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">TASTY FOOD</a>
                <div class="menu-toggle" onclick="toggleMenu()">☰</div>
                <ul class="nav-links">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('tentang') }}">TENTANG</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/berita') }}">BERITA</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/galeri') }}">GALERI</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/kontak') }}">KONTAK</a></li>
                </ul>
            </div>
        </nav>

        <script>
  function toggleMenu() {
    const navLinks = document.querySelector('.nav-links');
    navLinks.classList.toggle('active');
  }
</script>

        <div class="hero-text">
            <h1>KONTAK KAMI</h1>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
  <div class="container">
    <h2 class="mb-4 fw-bold">KONTAK KAMI</h2>
    <form>
      <div class="row g-3 align-items-stretch">
        
        <!-- Kolom kiri -->
        <div class="col-md-6 d-flex flex-column justify-content-between">
          <input type="text" class="form-control mb-3" placeholder="Subject">
          <input type="text" class="form-control mb-3" placeholder="Name">
          <input type="email" class="form-control" placeholder="Email">
        </div>

        <!-- Kolom kanan -->
        <div class="col-md-6">
          <textarea class="form-control h-100" placeholder="Message"></textarea>
        </div>

        <!-- Tombol -->
        <div class="col-12">
          <button type="submit" class="btn btn-dark w-100">KIRIM</button>
        </div>
      </div>
    </form>
  </div>

    <!-- Contact Info Section -->
    <section class="contact-info-section bg-white py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <img src="ASET/surat-bg.png" alt="Email Icon" width="50" height="50">
                    <h3>EMAIL</h3>
                    <p>tastyfood@gmail.com</p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="ASET/telepon-bg.png" alt="Phone Icon" width="50" height="50">
                    <h3>PHONE</h3>
                    <p>+62 812-3456-7890</p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="ASET/lokasi-bg.png" alt="Location Icon" width="50" height="50">
                    <h3>LOCATION</h3>
                    <p>Kota Bandung, Jawa Barat</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <iframe
            width="1260"
            height="450"
            style="border:0"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyCJkOJ6M1hVKZRk_xwYf5lSfVIILzPpSDM&q=CYBERLABS+-+Jasa+Digital+Marketing">
        </iframe>
    </section>

    <!-- Footer Section -->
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
