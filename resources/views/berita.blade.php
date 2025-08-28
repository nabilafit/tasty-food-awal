<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - Berita</title>
    <style>
        /* Bagian Navigasi */
    * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        a {
            text-decoration: none;
        }

        header .hero {
            background: url('ASET/bg-1.png') no-repeat center center/cover;
            height: 400px;
            position: relative;
            color: white;
        }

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
            background: transparent;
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

        /* Hamburger Toggle */
.menu-toggle {
    display: none;
    font-size: 28px;
    color: white;
    cursor: pointer;
}

/* Responsive Nav */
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

    .nav-links {
        transition: all 0.3s ease;
    }

    .menu-toggle {
        display: block;
    }
}


        .hero-text {
        position: absolute;
        top: 50%;
        left: 60px;
        transform: translateY(-50%);
        font-size: 36px;
        font-weight: bold;
        color: white;
        text-shadow: 2px 2px 5px rgba(0,0,0,0.6);
    }

        .hero-text h1 {
          font-size: 40px;
          font-weight: bold;
    }

    /* Bagian Masakah Nusantara */
main {
    padding: 60px;
    background-color: #f9f9f9;
}

.card-section {
    display: flex;
    align-items: flex-start;
    gap: 40px;
    flex-direction: row; 
    justify-content: center;
    flex-wrap: nowrap;
}

.card-section img {
        width: 500px;
        height: 430px;
        border-radius: 12px;
        object-fit: cover;
}

.article-text {
    flex: 1;
    max-width: 500px;
}

.article-text h2 {
    margin-bottom: 20px;
    font-size: 22px;
    font-weight: bold;
}

.article-text p {
    margin-bottom: 15px;
}

.article-text button {
    padding: 10px 20px;
    background-color: black;
    color: white;
    border: none;
    cursor: pointer;
}

@media (max-width: 768px) {
    .card-section {
        flex-direction: row; /* tetap sejajar */
        flex-wrap: wrap;     /* supaya bisa turun kalau sempit */
        justify-content: center;
        align-items: flex-start;
        gap: 20px;
    }

    .card-section img {
        width: 100%;
        max-width: 300px;
        height: auto;
    }

    .article-text {
        max-width: 300px;
        padding: 0 10px;
        text-align: left;
    }
}
/* Bagian berita lainnya */
.berita-lainnya {
    padding: 60px 30px;
}

.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    max-width: 1200px;
    margin: 0 auto;
    align-items: stretch;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.card img {
    width: 100%;
    aspect-ratio: 12 / 8;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
}

.card h3 {
    font-size: 16px;
    margin-bottom: 10px;
}

.card p {
    font-size: 14px;
    margin-bottom: 10px;
    flex-grow: 1;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

.card a {
    font-size: 13px;
    color: orange;
    text-decoration: none;
    margin-right: 5px;
}

.card .read-more-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: auto; 
}

@media (max-width: 768px) {
    .cards-container {
        grid-template-columns: 1fr; /* Tampil 1 kolom di mobile */
    }
}

    /* bagian Footer */
        footer {
            background: #111;
            color: white;
            padding: 40px 60px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
        }

        footer h3 {
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 18px;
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

<header>
    <div class="hero">
        <div class="navbar">
            <div class="logo">TASTY FOOD</div>
            <div class="menu-toggle" onclick="toggleMenu()">☰</div>
            <ul class="nav-links">
                 <li><a href="{{ url('/') }}">HOME</a></li>
                 <li><a href="{{ url('tentang') }}">TENTANG</a></li>
                 <li><a href="{{ url('/berita') }}">BERITA</a></li>
                 <li><a href="{{ url('/galeri') }}">GALERI</a></li>
                 <li><a href="{{ url('/kontak') }}">KONTAK</a></li>
           </ul>
        </div>

        <script>
  function toggleMenu() {
    document.querySelector('.nav-links').classList.toggle('show');
  }
</script>

        <div class="hero-text">BERITA KAMI</div>
    </div>
</header>
    </section>

    <main>
  <div class="card-section">
    <img src="{{('ASET/galeri-3.jpg')}}" alt="Makanan Khas Nusantara">
    <div class="article-text">
      <h2>APA SAJA MAKANAN KHAS NUSANTARA?</h2>
      <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
      </p>
      <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
      </p>
      <button>BACA SELENGKAPNYA</button>
    </div>
  </div>
</main>

<section class="berita-lainnya">
    <h2>BERITA LAINNYA</h2>
    <div class="cards-container">
        <div class="card">
            <img src="{{('ASET/berita-1.jpg')}}" alt="Deskripsi gambar 1">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
        <div class="card">
            <img src="{{('ASET/berita-2.jpg')}}" alt="Deskripsi gambar 2">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
        <div class="card">
            <img src="{{('ASET/berita-3.jpg')}}" alt="Deskripsi gambar 3">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
        <div class="card">
            <img src="{{('ASET/berita-6.jpg')}}" alt="Deskripsi gambar 4">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
        
        <div class="card">
            <img src="{{('ASET/berita-1.jpg')}}" alt="Deskripsi gambar 5">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
        <div class="card">
            <img src="{{('ASET/berita-2.jpg')}}" alt="Deskripsi gambar 6">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
        <div class="card">
            <img src="{{('ASET/berita-3.jpg')}}" alt="Deskripsi gambar 7">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
        <div class="card">
            <img src="{{('ASET/berita-6.jpg')}}" alt="Deskripsi gambar 8">
            <h3>LOREM IPSUM</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, ...</p>
            <a href="#">Baca selengkapnya</a>
            <span>...</span>
        </div>
    </div>
</section>


 <footer>
  <div class="about">
    <h3>Tasty Food</h3>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
    <div class="social">
        <img src="{{('ASET/facebook-1.png')}}">
        <img src="{{('ASET/twitter-1.png')}}">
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
  <div>
      <h4>Contact Info</h4>
     <p><img src="{{('ASET/surat-2.png')}}"> tastyfood@gmail.com</p>
      <p><img src="{{('ASET/call-1.png')}}"> +62 812 3456 7890</p>
      <p><img src="{{('ASET/place-1.png')}}"> Kota Bandung, Jawa Barat</p>
    </div>
  </footer>
</body>
</html>

  