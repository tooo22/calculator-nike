<?php
require_once __DIR__ . '/config/database.php';
db();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Nike Premium Collection — Temukan koleksi sneaker terbaik dengan teknologi terdepan dan desain ikonik.">
  <title>NIKE — Premium Catalog</title>
  <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;900&family=Anton&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <!-- ======== CURSOR GLOW ======== -->
  <div class="cursor-glow" id="cursorGlow"></div>

  <!-- ======== FLOATING PARTICLES ======== -->
  <div class="particles" id="particles"></div>

  <!-- ======== NAVBAR ======== -->
  <nav class="navbar" id="navbar">
    <div class="logo">NIK<span>E</span></div>
    <div class="nav-links">
      <a href="#">Men</a>
      <a href="#">Women</a>
      <a href="#">Kids</a>
      <a href="#">Sale</a>
      <a href="#" class="nav-cta" onclick="showQRIS(); return false;">Beli Sekarang</a>
    </div>
    <button class="mobile-menu" id="mobileMenu" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </nav>

  <!-- ======== HERO ======== -->
  <header class="hero" id="hero">
    <div class="hero-bg"></div>
    <div class="hero-orbs">
      <div class="orb orb-1"></div>
      <div class="orb orb-2"></div>
      <div class="orb orb-3"></div>
    </div>
    <div class="hero-grid-overlay"></div>

    <div class="hero-content">
      <div class="hero-badge">
        <span class="dot"></span>
        Koleksi Terbaru 2025
      </div>
      <h1 class="headline">
        <span class="headline-line">AIR MAX</span>
        <span class="line-accent">SCULPTED</span>
      </h1>
      <p class="hero-sub">Inovasi tanpa batas. Dirancang untuk mereka yang tidak pernah berhenti bergerak. Rasakan perbedaannya.</p>
      <div class="hero-buttons">
        <button class="cta-btn" onclick="triggerPurchase()">
          <span class="btn-content">Jelajahi Koleksi</span>
          <span class="btn-shine"></span>
        </button>
        <button class="cta-outline" onclick="document.getElementById('catalog').scrollIntoView({behavior:'smooth'})">
          <span>Lihat Semua</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
        </button>
      </div>
    </div>

    <!-- 3D SHOE IMAGE -->
    <div class="hero-shoe" id="heroShoe">
      <div class="shoe-glow"></div>
      <img src="assets/hero_shoe_3d.png" alt="Nike Air Max 3D" class="shoe-3d" />
      <div class="shoe-shadow"></div>
    </div>

    <div class="hero-stats">
      <div class="stat" data-count="200">
        <div class="stat-number"><span class="counter">0</span>+</div>
        <div class="stat-label">Model Tersedia</div>
      </div>
      <div class="stat" data-count="50">
        <div class="stat-number"><span class="counter">0</span>K</div>
        <div class="stat-label">Pelanggan Puas</div>
      </div>
      <div class="stat">
        <div class="stat-number">4.9★</div>
        <div class="stat-label">Rating Toko</div>
      </div>
    </div>

    <div class="scroll-indicator">
      <div class="scroll-line"></div>
      <span>Scroll</span>
    </div>
  </header>

  <!-- ======== MARQUEE ======== -->
  <div class="marquee-strip">
    <div class="marquee-track">
      <span>AIR MAX</span><span class="dot-sep">●</span>
      <span>JUST DO IT</span><span class="dot-sep">●</span>
      <span>AIR FORCE 1</span><span class="dot-sep">●</span>
      <span>PEGASUS 40</span><span class="dot-sep">●</span>
      <span>BLAZER MID</span><span class="dot-sep">●</span>
      <span>AIR ZOOM</span><span class="dot-sep">●</span>
      <span>REVOLUTION</span><span class="dot-sep">●</span>
      <span>AIR MAX</span><span class="dot-sep">●</span>
      <span>JUST DO IT</span><span class="dot-sep">●</span>
      <span>AIR FORCE 1</span><span class="dot-sep">●</span>
      <span>PEGASUS 40</span><span class="dot-sep">●</span>
      <span>BLAZER MID</span><span class="dot-sep">●</span>
    </div>
  </div>

  <!-- ======== STATUS BAR ======== -->
  <div class="container" style="padding-top: 60px; padding-bottom: 0;">
    <div class="status-bar" id="paymentStatus">
      <span class="icon">🔒</span>
      <span>Memeriksa status lisensi...</span>
    </div>
  </div>

  <!-- ======== CATALOG ======== -->
  <main class="container" id="catalog">
    <div class="catalog-header reveal">
      <div>
        <div class="section-label">Koleksi Premium</div>
        <div class="section-title">Pilihan Terbaik</div>
        <div class="section-sub">Sneaker ikonik dengan teknologi terdepan, nyaman dipakai sepanjang hari.</div>
      </div>
      <div class="catalog-filters">
        <button class="filter-btn active">Semua</button>
        <button class="filter-btn">Running</button>
        <button class="filter-btn">Lifestyle</button>
        <button class="filter-btn">Sport</button>
      </div>
    </div>

    <section class="product-catalog">
      <?php
        $products = [
          ['name' => 'Air Force 1', 'price' => 'Rp 1.500.000', 'category' => 'Lifestyle', 'desc' => 'Ikon gaya jalanan sejak 1982, tampil percaya diri setiap hari.', 'badge' => 'Bestseller', 'img' => 'assets/shoe_airforce1_3d.png', 'rating' => '4.9'],
          ['name' => 'Air Max 90', 'price' => 'Rp 1.800.000', 'category' => 'Running', 'desc' => 'Cushioning legendaris Air Max untuk kenyamanan sepanjang hari.', 'badge' => 'New', 'img' => 'assets/shoe_airmax90_3d.png', 'rating' => '4.8'],
          ['name' => 'Revolution 6', 'price' => 'Rp 900.000', 'category' => 'Running', 'desc' => 'Sepatu lari ringan yang responsif untuk setiap langkahmu.', 'badge' => '', 'img' => 'assets/shoe_revolution_3d.png', 'rating' => '4.7'],
          ['name' => 'Pegasus 40', 'price' => 'Rp 1.900.000', 'category' => 'Running', 'desc' => 'Performa tinggi untuk pelari serius dengan foam ReactX terbaru.', 'badge' => 'Hot', 'img' => 'assets/shoe_pegasus_3d.png', 'rating' => '4.9'],
          ['name' => 'Blazer Mid', 'price' => 'Rp 1.600.000', 'category' => 'Lifestyle', 'desc' => 'Desain klasik basket yang cocok dipadukan dengan outfit apa saja.', 'badge' => '', 'img' => 'assets/shoe_blazer_3d.png', 'rating' => '4.6'],
          ['name' => 'Air Zoom', 'price' => 'Rp 2.100.000', 'category' => 'Sport', 'desc' => 'Teknologi Zoom Air generasi terbaru untuk akselerasi maksimal.', 'badge' => 'Limited', 'img' => 'assets/shoe_blazer_3d.png', 'rating' => '4.8'],
        ];

        $delay = 0;
        foreach ($products as $p) {
          $badge = $p['badge'] ? '<div class="card-badge">'.$p['badge'].'</div>' : '';
          $stars = str_repeat('★', floor(floatval($p['rating'])));
          echo '
          <div class="product-card reveal" style="transition-delay: '.$delay.'ms">
            '.$badge.'
            <div class="card-wishlist" title="Simpan ke wishlist">♡</div>
            <div class="img-wrapper">
              <div class="img-glow"></div>
              <img src="'.$p['img'].'" alt="'.$p['name'].'" loading="lazy">
            </div>
            <div class="card-info">
              <div class="card-category">'.$p['category'].'</div>
              <h3>'.$p['name'].'</h3>
              <div class="card-rating">
                <span class="stars">'.$stars.'</span>
                <span class="rating-num">'.$p['rating'].'</span>
              </div>
              <p class="card-desc">'.$p['desc'].'</p>
              <div class="card-footer">
                <span class="price">'.$p['price'].'</span>
                <button class="buy-btn" onclick="triggerPurchase()">
                  <span>Beli</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
              </div>
            </div>
          </div>';
          $delay += 100;
        }
      ?>
    </section>
  </main>

  <!-- ======== FEATURES STRIP ======== -->
  <div class="features-strip">
    <div class="feature-item reveal">
      <div class="feature-icon-wrap">
        <div class="feature-icon">🚚</div>
      </div>
      <div class="feature-name">Gratis Ongkir</div>
      <div class="feature-text">Pengiriman gratis ke seluruh Indonesia untuk pembelian di atas Rp 500.000.</div>
    </div>
    <div class="feature-item reveal" style="transition-delay:100ms">
      <div class="feature-icon-wrap">
        <div class="feature-icon">✅</div>
      </div>
      <div class="feature-name">100% Original</div>
      <div class="feature-text">Semua produk bergaransi keaslian langsung dari distributor resmi Nike.</div>
    </div>
    <div class="feature-item reveal" style="transition-delay:200ms">
      <div class="feature-icon-wrap">
        <div class="feature-icon">🔄</div>
      </div>
      <div class="feature-name">Retur 30 Hari</div>
      <div class="feature-text">Tidak cocok? Kembalikan dalam 30 hari dan kami proses tanpa pertanyaan.</div>
    </div>
    <div class="feature-item reveal" style="transition-delay:300ms">
      <div class="feature-icon-wrap">
        <div class="feature-icon">🔐</div>
      </div>
      <div class="feature-name">Pembayaran Aman</div>
      <div class="feature-text">Transaksi terenkripsi SSL. Dukung QRIS, transfer bank, dan e-wallet.</div>
    </div>
  </div>

  <!-- ======== FOOTER ======== -->
  <footer class="site-footer">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="logo footer-logo">NIK<span>E</span></div>
        <p class="footer-tagline">Just Do It. Inovasi tanpa batas untuk para pejuang.</p>
      </div>
      <div class="footer-links">
        <div class="footer-col">
          <h4>Produk</h4>
          <a href="#">Sepatu Pria</a>
          <a href="#">Sepatu Wanita</a>
          <a href="#">Sepatu Anak</a>
          <a href="#">Aksesoris</a>
        </div>
        <div class="footer-col">
          <h4>Bantuan</h4>
          <a href="#">FAQ</a>
          <a href="#">Pengiriman</a>
          <a href="#">Pengembalian</a>
          <a href="#">Kontak</a>
        </div>
        <div class="footer-col">
          <h4>Ikuti Kami</h4>
          <a href="#">Instagram</a>
          <a href="#">Twitter</a>
          <a href="#">YouTube</a>
          <a href="#">TikTok</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2025 NIKE, Inc. All rights reserved.</span>
      <span>Kebijakan Privasi · Syarat & Ketentuan · Hubungi Kami</span>
    </div>
  </footer>

  <!-- ======== POPUP LISENSI ======== -->
  <div class="popup" id="popup">
    <div class="qris-box">
      <button class="close" onclick="closeQRIS()">✕</button>
      <div class="modal-icon">🔑</div>
      <h2>Aktivasi Akses</h2>
      <p>Scan QRIS di bawah untuk menyelesaikan pembayaran, lalu masukkan license key yang dikirimkan ke WhatsApp kamu.</p>
      <img src="assets/qris.jpg" class="qris-img" alt="QRIS Payment" />
      <div class="modal-divider">atau masukkan key</div>
      <input class="license-input" id="licenseKeyInput" placeholder="Masukkan License Key" autocomplete="off" />
      <button class="bayar" onclick="activateLicense()">Aktifkan Akses</button>
    </div>
  </div>

  <script src="script.js"></script>
  <script>
    function triggerPurchase() { calculateOrPay(); }

    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
      });
    });

    // Wishlist toggle
    document.querySelectorAll('.card-wishlist').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.stopPropagation();
        this.textContent = this.textContent === '♡' ? '♥' : '♡';
        this.style.color = this.textContent === '♥' ? '#ff3d00' : '';
        this.classList.toggle('active');
      });
    });

    // Scroll reveal
    const revealEls = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
    }, { threshold: 0.1 });
    revealEls.forEach(el => observer.observe(el));

    // Counter animation
    function animateCounters() {
      document.querySelectorAll('.counter').forEach(counter => {
        const parent = counter.closest('.stat');
        const target = parent ? parseInt(parent.dataset.count) : 0;
        if (!target) return;
        let current = 0;
        const step = target / 60;
        const timer = setInterval(() => {
          current += step;
          if (current >= target) { current = target; clearInterval(timer); }
          counter.textContent = Math.floor(current);
        }, 25);
      });
    }

    // Parallax hero shoe on mouse move
    const heroShoe = document.getElementById('heroShoe');
    const hero = document.getElementById('hero');
    if (hero && heroShoe) {
      hero.addEventListener('mousemove', (e) => {
        const rect = hero.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        heroShoe.style.transform = `translate(${x * 30}px, ${y * 20}px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg)`;
      });
      hero.addEventListener('mouseleave', () => {
        heroShoe.style.transform = '';
      });
    }

    // Cursor glow
    const cursorGlow = document.getElementById('cursorGlow');
    if (cursorGlow) {
      document.addEventListener('mousemove', (e) => {
        cursorGlow.style.left = e.clientX + 'px';
        cursorGlow.style.top = e.clientY + 'px';
      });
    }

    // Floating particles
    function createParticles() {
      const container = document.getElementById('particles');
      if (!container) return;
      for (let i = 0; i < 40; i++) {
        const p = document.createElement('div');
        p.classList.add('particle');
        p.style.left = Math.random() * 100 + '%';
        p.style.top = Math.random() * 100 + '%';
        p.style.width = p.style.height = Math.random() * 3 + 1 + 'px';
        p.style.animationDuration = Math.random() * 20 + 10 + 's';
        p.style.animationDelay = Math.random() * 10 + 's';
        p.style.opacity = Math.random() * 0.5 + 0.1;
        container.appendChild(p);
      }
    }
    createParticles();

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      if (navbar) {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
      }
    });

    // Mobile menu toggle
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenu) {
      mobileMenu.addEventListener('click', () => {
        document.querySelector('.nav-links').classList.toggle('open');
        mobileMenu.classList.toggle('active');
      });
    }

    // Start counter animation when stats come into view
    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          animateCounters();
          statsObserver.disconnect();
        }
      });
    }, { threshold: 0.5 });
    const statsSection = document.querySelector('.hero-stats');
    if (statsSection) statsObserver.observe(statsSection);

    // Product card 3D tilt effect
    document.querySelectorAll('.product-card').forEach(card => {
      card.addEventListener('mousemove', function(e) {
        const rect = this.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width;
        const y = (e.clientY - rect.top) / rect.height;
        const rotateX = (y - 0.5) * -10;
        const rotateY = (x - 0.5) * 10;
        this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`;
      });
      card.addEventListener('mouseleave', function() {
        this.style.transform = '';
      });
    });
  </script>
</body>
</html>
