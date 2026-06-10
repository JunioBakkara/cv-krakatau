<?php
require_once __DIR__ . '/config/functions.php';

// Tautan tombol pemesanan: arahkan ke katalog bila sudah login customer,
// dashboard bila admin, atau halaman login bila belum masuk.
if (is_login()) {
    $order_link = user_role() === 'admin' ? 'admin/dashboard.php' : 'customer/produk.php';
    $dash_link  = user_role() === 'admin' ? 'admin/dashboard.php' : 'customer/dashboard.php';
} else {
    $order_link = 'login.php';
    $dash_link  = 'login.php';
}

// Eligibilitas testimoni: hanya customer yang login DAN memiliki minimal satu
// pesanan dengan pembayaran berstatus 'Pembayaran Diterima'.
$bisa_testimoni  = false;
$nama_user_login = '';
if (is_login() && user_role() === 'customer') {
    $uid_t = (int) current_user()['id'];
    $nama_user_login = current_user()['nama'];
    $st = mysqli_prepare($conn, "SELECT COUNT(*) AS n FROM pesanan WHERE user_id=? AND status_pembayaran='Pembayaran Diterima'");
    mysqli_stmt_bind_param($st, 'i', $uid_t);
    mysqli_stmt_execute($st);
    $rn = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    mysqli_stmt_close($st);
    $bisa_testimoni = ((int) $rn['n']) > 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CV. Krakatau — Percetakan Profesional</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav id="navbar">
  <a href="#" class="nav-logo">
    <div class="nav-logo-icon">
      <img src="assets/Images/logohd.jpeg" alt="Logo CV. Krakatau" class="nav-logo-img"/>
    </div>
    <div>
      <div class="nav-logo-text">CV. Krakatau</div>
      <div class="nav-logo-sub">Percetakan Profesional</div>
    </div>
  </a>

  <ul class="nav-links">
    <li><a href="#about">Tentang Kami</a></li>
    <li><a href="#services">Layanan</a></li>
    <li><a href="<?= $order_link ?>">Produk</a></li>
    <li><a href="tracking.php">Lacak Pesanan</a></li>
    <li><a href="#testimonials">Testimoni</a></li>
    <li><a href="#contact">Kontak</a></li>
  </ul>

  <?php if (is_login()): ?>
    <div class="nav-auth">
      <a href="<?= $dash_link ?>" class="nav-cta">Dashboard</a>
      <a href="logout.php" class="nav-link-plain">Logout</a>
    </div>
  <?php else: ?>
    <div class="nav-auth">
      <a href="login.php" class="nav-link-plain">Login</a>
      <a href="register.php" class="nav-cta">Daftar</a>
    </div>
  <?php endif; ?>

  <button class="hamburger" id="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <a href="#about" onclick="closeMobile()">Tentang Kami</a>
  <a href="#services" onclick="closeMobile()">Layanan</a>
  <a href="<?= $order_link ?>" onclick="closeMobile()">Produk</a>
  <a href="tracking.php" onclick="closeMobile()">Lacak Pesanan</a>
  <a href="#testimonials" onclick="closeMobile()">Testimoni</a>
  <a href="#contact" onclick="closeMobile()">Kontak</a>
  <?php if (is_login()): ?>
    <a href="<?= $dash_link ?>" class="cta" onclick="closeMobile()">Dashboard</a>
    <a href="logout.php" onclick="closeMobile()">Logout</a>
  <?php else: ?>
    <a href="login.php" onclick="closeMobile()">Login</a>
    <a href="register.php" class="cta" onclick="closeMobile()">Daftar</a>
  <?php endif; ?>
</div>

<!-- HERO -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-lines"></div>
  <div class="hero-content">
    <div class="hero-badge"><span></span> Percetakan Terpercaya Sejak 2015</div>
    <h1 class="hero-title">
      Cetak <em>Berkualitas,</em><br>
      Tampil <span class="line-red">Memukau</span>
    </h1>
    <p class="hero-desc">CV. Krakatau hadir sebagai mitra percetakan profesional Anda — dari kartu nama hingga spanduk besar, kami mencetak setiap impian bisnis Anda dengan presisi dan keindahan.</p>
    <div class="hero-actions">
      <a href="#services" class="btn-primary">Lihat Layanan</a>
      <a href="<?= $order_link ?>" class="btn-outline">Pesan Online Sekarang</a>
    </div>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num">11<span>+</span></div>
        <div class="stat-label">Tahun Pengalaman</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">2<span>K+</span></div>
        <div class="stat-label">Klien Puas</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">50<span>+</span></div>
        <div class="stat-label">Jenis Produk</div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ABOUT -->
<section id="about">
  <div class="about-grid">
    <div class="about-visual reveal">
      <div class="about-img-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color:var(--gold)">
          <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M5 7h14M5 10h10M5 13h7"/>
        </svg>
        <div style="position:absolute;top:1.5rem;left:1.5rem;display:flex;gap:.5rem;">
          <div style="width:10px;height:10px;border-radius:50%;background:#b52b2b;opacity:.8;"></div>
          <div style="width:10px;height:10px;border-radius:50%;background:var(--gold);opacity:.8;"></div>
          <div style="width:10px;height:10px;border-radius:50%;background:#4caf50;opacity:.8;"></div>
        </div>
      </div>
      <div class="about-badge-float">11<small>Tahun</small></div>
    </div>

    <div class="about-text reveal">
      <div class="section-tag">Tentang Kami</div>
      <h2 class="section-title">Kami Adalah <em>Pilihan Terbaik</em> untuk Percetakan Anda</h2>
      <p class="section-body">CV. Krakatau berdiri sejak tahun 2015, melayani berbagai kebutuhan percetakan dengan standar kualitas tinggi. Kami berkomitmen menghadirkan hasil cetak terbaik menggunakan teknologi terkini dan bahan premium.</p>
      <p class="section-body" style="margin-top:.8rem;">Dengan tim berpengalaman dan peralatan canggih, kami siap mewujudkan visi desain Anda menjadi produk nyata yang memukau — tepat waktu, tepat mutu.</p>
      <div class="about-values">
        <div class="value-chip"><div class="value-chip-icon">🏆</div><div class="value-chip-label">Kualitas Terjamin</div><div class="value-chip-desc">Standar ISO dalam setiap produksi</div></div>
        <div class="value-chip"><div class="value-chip-icon">⚡</div><div class="value-chip-label">Pengerjaan Cepat</div><div class="value-chip-desc">Tepat waktu sesuai deadline</div></div>
        <div class="value-chip"><div class="value-chip-icon">💰</div><div class="value-chip-label">Harga Kompetitif</div><div class="value-chip-desc">Terjangkau tanpa kompromi mutu</div></div>
        <div class="value-chip"><div class="value-chip-icon">🤝</div><div class="value-chip-label">Layanan Ramah</div><div class="value-chip-desc">Konsultasi gratis &amp; responsif</div></div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- SERVICES -->
<section id="services">
  <div class="services-header reveal">
    <div class="section-tag">Layanan Kami</div>
    <h2 class="section-title">Layanan Yang Kami <em>Tawarkan</em></h2>
    <p class="section-body">Digital Printing | Spanduk &amp; Banner | Brosur | Stempel | Kartu Nama | Packaging | dll</p>
  </div>

  <div class="svc-grid reveal">
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/browser.png" alt="Cetak Brosur" class="svc-img"/></div>
      <div class="svc-label">Cetak Brosur</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/buku.png" alt="Buku" class="svc-img"/></div>
      <div class="svc-label">Buku</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/kalender.png" alt="Kalender" class="svc-img"/></div>
      <div class="svc-label">Kalender</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/kartu-nama.png" alt="Kartu Nama" class="svc-img"/></div>
      <div class="svc-label">Kartu Nama</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/katalog.png" alt="Katalog" class="svc-img"/></div>
      <div class="svc-label">Katalog</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/map.png" alt="Map" class="svc-img"/></div>
      <div class="svc-label">Map</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/nota.png" alt="Nota" class="svc-img"/></div>
      <div class="svc-label">Nota</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/paper-bag.png" alt="Paper Bag" class="svc-img"/></div>
      <div class="svc-label">Paper Bag</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/spanduk.png" alt="Spanduk" class="svc-img"/></div>
      <div class="svc-label">Spanduk</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/stempel.png" alt="Stempel" class="svc-img"/></div>
      <div class="svc-label">Stempel</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/surat-yasin.png" alt="Surat Yasin" class="svc-img"/></div>
      <div class="svc-label">Surat Yasin</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
    <div class="svc-card">
      <div class="svc-img-wrap"><img src="assets/Images/undangan.png" alt="Undangan" class="svc-img"/></div>
      <div class="svc-label">Undangan</div>
      <a href="<?= $order_link ?>" class="svc-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pesan Sekarang
      </a>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- PROCESS -->
<section id="process">
  <div class="reveal">
    <div class="section-tag">Cara Kerja</div>
    <h2 class="section-title">Proses <em>Mudah</em> &amp; Transparan</h2>
    <p class="section-body" style="max-width:520px;">Kami merancang alur kerja yang sederhana agar Anda mendapatkan produk cetak terbaik tanpa kerumitan.</p>
  </div>
  <div class="process-steps reveal">
    <div class="process-step"><div class="step-num">01</div><div class="step-title">Konsultasi</div><div class="step-desc">Diskusikan kebutuhan cetak Anda dengan tim kami via WhatsApp, telepon, atau kunjungi langsung kantor kami.</div></div>
    <div class="process-step"><div class="step-num">02</div><div class="step-title">Desain &amp; Proof</div><div class="step-desc">Tim desainer kami mempersiapkan layout dan mengirimkan proof digital untuk persetujuan sebelum cetak.</div></div>
    <div class="process-step"><div class="step-num">03</div><div class="step-title">Produksi</div><div class="step-desc">Proses cetak menggunakan mesin modern dengan quality control ketat di setiap tahap produksi.</div></div>
    <div class="process-step"><div class="step-num">04</div><div class="step-title">Finishing</div><div class="step-desc">Pemotongan, laminasi, dan finishing sesuai spesifikasi untuk hasil yang sempurna dan profesional.</div></div>
    <div class="process-step"><div class="step-num">05</div><div class="step-title">Pengiriman</div><div class="step-desc">Produk dikemas dengan aman dan dikirim tepat waktu ke lokasi Anda atau bisa diambil langsung.</div></div>
  </div>
</section>

<div class="divider"></div>

<!-- PORTFOLIO -->
<section id="portfolio">
  <div class="portfolio-header reveal">
    <div>
      <div class="section-tag">Portofolio</div>
      <h2 class="section-title">Karya <em>Terbaik</em> Kami</h2>
    </div>
    <a href="<?= $order_link ?>" class="btn-outline" style="white-space:nowrap;">Pesan Sekarang</a>
  </div>
  <div class="portfolio-grid reveal">
    <div class="p-card p-card-1">
      <img src="assets/Images/browser.png" alt="Cetak Brosur" class="p-card-img"/>
      <div class="p-card-overlay"><div class="p-card-label">Cetak Brosur</div><span>Offset &amp; Digital Printing</span></div>
    </div>
    <div class="p-card p-card-2">
      <img src="assets/Images/spanduk.png" alt="Spanduk Banner" class="p-card-img"/>
      <div class="p-card-overlay"><div class="p-card-label">Spanduk / Banner</div><span>Flexi Korea 340gsm</span></div>
    </div>
    <div class="p-card p-card-3">
      <img src="assets/Images/stempel.png" alt="Stempel " class="p-card-img"/>
      <div class="p-card-overlay"><div class="p-card-label">Stempel Otomatis</div><span>Custom berbagai ukuran</span></div>
    </div>
    <div class="p-card p-card-4">
      <img src="assets/Images/buku.png" alt="Buku" class="p-card-img"/>
      <div class="p-card-overlay"><div class="p-card-label">Buku</div><span>Custom berbagai ukuran</span></div>
    </div>
    <div class="p-card p-card-5">
      <img src="assets/Images/katalog.png" alt="Katalog" class="p-card-img"/>
      <div class="p-card-overlay"><div class="p-card-label">Katalog</div><span>Custom berbagai ukuran</span></div>
    </div>
    <div class="p-card p-card-6">
      <img src="assets/Images/undangan.png" alt="Undangan" class="p-card-img"/>
      <div class="p-card-overlay"><div class="p-card-label">Undangan</div><span>Custom berbagai ukuran</span></div>
    </div>
</div>
</section>

<div class="divider"></div>

<!-- TESTIMONIALS -->
<section id="testimonials">
  <div class="reveal">
    <div class="section-tag">Testimoni</div>
    <h2 class="section-title">
      Apa Kata <em>Klien</em> Kami
    </h2>
  </div>

  <div class="testi-grid">
    <?php include 'testimoni.php'; ?>
  </div>
  <section id="testimoni-form">
    <h2>Kirim Testimoni</h2>
<?php if ($bisa_testimoni): ?>
    <p id="warningTesti" style="background:#e7f6ec;color:#15803d;border:1px solid #bbf7d0;">
      Pembayaran pesanan Anda telah diterima. Silakan bagikan pengalaman Anda bersama CV. Krakatau.
    </p>
    <form id="formTestimoni" action="simpan_testimoni.php" method="POST" autocomplete="off">
        <input type="text" name="nama" value="<?= e($nama_user_login) ?>" readonly>
        <textarea name="komentar" placeholder="Tulis komentar..." required autocomplete="off"></textarea>
        <select name="rating" required>
            <option value="">Pilih Rating</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="2">⭐⭐</option>
            <option value="1">⭐</option>
        </select>
        <button type="submit">Kirim Testimoni</button>
    </form>
<?php elseif (is_login() && user_role() === 'customer'): ?>
    <p id="warningTesti">
      Anda dapat memberikan testimoni setelah memiliki pesanan yang pembayarannya telah <strong>diverifikasi &amp; diterima</strong> oleh admin.
    </p>
    <div style="text-align:center;margin-top:1rem;">
      <a href="customer/produk.php" class="btn-primary">Pesan Produk Sekarang</a>
    </div>
<?php else: ?>
    <p id="warningTesti">
      Hanya pelanggan yang telah melakukan pemesanan dan menyelesaikan pembayaran yang dapat mengirim testimoni. Silakan login terlebih dahulu.
    </p>
    <div style="text-align:center;margin-top:1rem;">
      <a href="login.php" class="btn-primary">Login</a>
    </div>
<?php endif; ?>
  </section>

<div class="divider"></div>

<!-- CONTACT -->
<section id="contact">
  <div class="reveal">
    <div class="section-tag">Kontak</div>
    <h2 class="section-title" style="color:var(--cream);">Siap <em>Berkolaborasi?</em></h2>
    <p class="section-body" style="color:rgba(232,240,251,.6);">Hubungi kami sekarang dan dapatkan konsultasi gratis serta penawaran terbaik untuk kebutuhan percetakan Anda.</p>
  </div>
  <div class="contact-grid">
    <div class="contact-info reveal">
      <div class="contact-item">
        <div class="contact-icon">📍</div>
        <div>
          <div class="contact-label">Alamat</div>
          <div class="contact-val">Jl. Mawar No. 50A, Pisangan, Kec. Ciputat Timur,<br>Kota Tangerang Selatan, Banten 15419</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">📞</div>
        <div><div class="contact-label">Telepon / WhatsApp</div><div class="contact-val">08151868526</div></div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">✉️</div>
        <div><div class="contact-label">Email</div><div class="contact-val">cvkrakatau@gmail.com</div></div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">🕐</div>
        <div><div class="contact-label">Jam Operasional</div><div class="contact-val">Senin – Sabtu: 08.00 – 17.00 WIB</div></div>
      </div>

      <!-- ══ GOOGLE MAPS EMBED ══ -->
      <div class="map-box">
        <div class="map-embed-wrap">
          <iframe
            src="https://maps.google.com/maps?q=Jl.+Mawar+No.+50A+Pisangan+Ciputat+Timur+Tangerang+Selatan+Banten+15419+Indonesia&output=embed&z=17"
            width="100%" height="100%"
            style="border:0;display:block;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Lokasi CV. Krakatau Percetakan">
          </iframe>
        </div>
        <a
          href="https://www.google.com/maps/search/?api=1&query=Jl.+Mawar+No.+50A+Pisangan+Ciputat+Timur+Tangerang+Selatan+Banten+15419+Indonesia"
          target="_blank"
          rel="noopener noreferrer"
          class="map-open-btn">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
            <circle cx="12" cy="10" r="3"/>
          </svg>
          Buka di Google Maps &amp; Dapatkan Petunjuk Arah
        </a>
      </div>
    </div>

    <div class="contact-form-area reveal">
      <form onsubmit="handleSubmit(event)">
        <div class="form-row">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" placeholder="Nama Anda" required>
          </div>
          <div class="form-group">
            <label>Nomor WhatsApp</label>
            <input type="tel" placeholder="+62 8xx-xxxx-xxxx" required>
          </div>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" placeholder="email@domain.com">
        </div>
        <div class="form-group">
          <label>Layanan yang Diminati</label>
          <select>
            <option>Pilih layanan...</option>
            <option>Cetak Brosur</option>
            <option>Buku</option>
            <option>Kalender</option>
            <option>Kartu Nama</option>
            <option>Katalog</option>
            <option>Map</option>
            <option>Nota</option>
            <option>Paper Bag</option>
            <option>Spanduk / Banner</option>
            <option>Stempel Otomatis</option>
            <option>Surat Yasin</option>
            <option>Undangan</option>
            <option>Lainnya</option>
          </select>
        </div>
        <div class="form-group">
          <label>Pesan / Keterangan</label>
          <textarea placeholder="Ceritakan kebutuhan cetak Anda..."></textarea>
        </div>
        <button type="submit" class="btn-send">Kirim Pesan →</button>
      </form>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-divider"></div>
  <div class="footer-inner">
    <div class="footer-logo">CV. <em>Krakatau</em></div>
    <div class="footer-copy">© 2026 CV. Krakatau. Semua hak dilindungi undang-undang.</div>
    <div class="footer-links">
      <a href="#about">Tentang</a>
      <a href="#services">Layanan</a>
      <a href="#contact">Kontak</a>
    </div>
  </div>
</footer>

<!-- TOAST -->
<div id="toast" style="position:fixed;bottom:2rem;right:2rem;background:#1d6fd8;color:white;padding:.8rem 1.5rem;border-radius:6px;font-weight:600;font-size:.9rem;transform:translateY(100px);opacity:0;transition:all .4s;z-index:9999;box-shadow:0 8px 24px rgba(29,111,216,.4);">✓ Pesan berhasil dikirim!</div>

<script src="assets/js/script.js"></script>
</body>
</html>