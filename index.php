<?php
$articles = [];
$databaseError = false;

try {
    require __DIR__ . "/koneksi.php";
    $articleResult = $dbConnection->query(
        "SELECT id, judul, isi, gambar, tanggal, username
         FROM article
         ORDER BY tanggal DESC"
    );
    while ($article = $articleResult->fetch_assoc()) {
        $articles[] = $article;
    }
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    $databaseError = true;
}

function articleImage(string $imageName): string
{
    if (str_starts_with($imageName, "assets/") || str_starts_with($imageName, "img/")) {
        return $imageName;
    }

    if (is_file(__DIR__ . "/img/" . $imageName)) {
        return "img/" . $imageName;
    }

    return "assets/" . $imageName;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f2e9">
  <title>My Little Universe</title>
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico?v=2" sizes="64x64">
  <link rel="icon" type="image/svg+xml" href="assets/icon_casey.svg?v=2" sizes="any">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <style>
    :root {
      --cream: #f7f4ec;
      --paper: #fffdf8;
      --ink: #26312b;
      --muted: #718078;
      --sage: #7d927d;
      --sage-dark: #526858;
      --sage-light: #dfe7dc;
      --peach: #dfb79a;
      --line: rgba(38,49,43,.11);
      --shadow: 0 18px 45px rgba(70,82,72,.10);
    }

    html { scroll-behavior: smooth; scroll-padding-top: 88px; }
    body {
      margin: 0;
      background: var(--cream);
      color: var(--ink);
      font-family: "DM Sans", sans-serif;
      transition: .25s;
    }
    body.dark {
      --cream: #1d2521;
      --paper: #25302a;
      --ink: #edf1e9;
      --muted: #b5bfb5;
      --sage-light: #344338;
      --line: rgba(255,255,255,.10);
      --shadow: 0 18px 45px rgba(0,0,0,.20);
    }

    .navbar {
      height: 72px;
      background: rgba(247,244,236,.92);
      border-bottom: 1px solid var(--line);
      backdrop-filter: blur(14px);
    }
    .dark .navbar { background: rgba(29,37,33,.92); }
    .navbar-brand {
      color: var(--ink);
      font-family: "Playfair Display", serif;
      font-weight: 800;
    }
    .brand-mark { width: 34px; height: 34px; }
    .nav-link:hover, .nav-link:focus { color: var(--sage) !important; }
    .nav-link {
      margin: 0 4px;
      color: var(--muted);
      font-size: .88rem;
      font-weight: 700;
    }
    .theme-btn {
      width: 40px;
      height: 40px;
      margin-left: 10px;
      border: 1px solid var(--line);
      border-radius: 50%;
      background: var(--paper);
      color: var(--ink);
    }

    .hero {
      min-height: 650px;
      padding: 85px 0;
      display: flex;
      align-items: center;
      background: radial-gradient(circle at 90% 20%, rgba(223,183,154,.18), transparent 24%), var(--cream);
    }
    .hero-kicker, .section-kicker {
      color: var(--sage);
      font-size: .72rem;
      font-weight: 800;
      letter-spacing: .18em;
      text-transform: uppercase;
    }
    .hero-kicker::before, .section-kicker::before {
      content: "";
      width: 34px;
      height: 1px;
      margin-right: 10px;
      display: inline-block;
      vertical-align: middle;
      background: currentColor;
    }
    .text-center .section-kicker::after {
      content: "";
      width: 34px;
      height: 1px;
      margin-left: 10px;
      display: inline-block;
      vertical-align: middle;
      background: currentColor;
    }
    .hero h1, .section-title, footer h2 {
      font-family: "Playfair Display", serif;
    }
    .hero h1 {
      max-width: 680px;
      font-size: clamp(3.2rem,7vw,5.8rem);
      line-height: .98;
      letter-spacing: -.055em;
    }
    .hero h1 span { color: var(--sage); font-style: italic; font-weight: 600; }
    .hero .text-wrap > p {
      max-width: 590px;
      color: var(--muted);
      font-size: 1.05rem;
      line-height: 1.85;
    }
    .hero-photo {
      width: 320px;
      max-width: 100%;
      height: 480px;
      border: 10px solid var(--paper);
      border-radius: 240px 240px 28px 28px;
      object-fit: cover;
      object-position: 42% center;
      box-shadow: var(--shadow);
    }
    .date-pill {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 10px 14px;
      border: 1px solid var(--line);
      border-radius: 999px;
      background: var(--paper);
      color: var(--muted);
      font-size: .78rem;
      font-weight: 700;
    }
    .date-pill i { color: var(--sage); }
    .btn-sage {
      padding: 13px 20px;
      border: 0;
      border-radius: 999px;
      background: var(--sage-dark);
      color: #fff;
      font-size: .86rem;
      font-weight: 800;
      box-shadow: 0 10px 24px rgba(82,104,88,.20);
    }
    .btn-sage:hover, .btn-sage:focus {
      background: var(--ink);
      color: #fff;
      transform: translateY(-2px);
    }

    #article, #schedule {
      padding: 110px 0;
      background: var(--paper);
    }
    .soft-section { padding: 110px 0; background: var(--cream); }
    .section-title {
      font-size: clamp(2.2rem,4vw,3.5rem);
      letter-spacing: -.035em;
    }
    .section-intro {
      max-width: 650px;
      margin: 0 auto;
      color: var(--muted);
      line-height: 1.8;
    }
    .story-card {
      height: 100%;
      overflow: hidden;
      border: 1px solid var(--line);
      border-radius: 18px;
      background: var(--paper);
      transition: .25s;
    }
    .story-card:hover { transform: translateY(-7px); box-shadow: var(--shadow); }
    .story-card img {
      height: auto;
    }
    .card-body { padding: 24px; }
    .tag {
      display: inline-block;
      margin-bottom: 12px;
      color: var(--sage-dark);
      font-size: .68rem;
      font-weight: 800;
      letter-spacing: .12em;
    }
    .story-card h3 {
      min-height: 58px;
      margin-bottom: 10px;
      font-family: "Playfair Display", serif;
      font-size: 1.35rem;
      line-height: 1.25;
    }
    .story-card p {
      color: var(--muted);
      font-size: .92rem;
      line-height: 1.7;
    }

    .gallery-frame {
      max-width: 420px;
      height: auto;
      margin: 0 auto;
      position: relative;
      overflow: hidden;
      border: 10px solid var(--paper);
      border-radius: 24px;
      box-shadow: var(--shadow);
    }
    .gallery-frame img { width: 100%; height: auto; display: block; transition: opacity .2s; }
    .gallery-caption {
      position: absolute;
      right: 18px;
      bottom: 18px;
      left: 18px;
      max-width: 360px;
      padding: 18px 20px;
      border: 1px solid rgba(255,255,255,.25);
      border-radius: 14px;
      background: rgba(38,49,43,.78);
      color: #fff;
      backdrop-filter: blur(10px);
    }
    .gallery-caption h3 { font-family: "Playfair Display", serif; font-size: 1.3rem; }
    .gallery-caption p { color: rgba(255,255,255,.78); font-size: .86rem; }
    .gallery-controls { margin-top: 22px; display: flex; justify-content: center; gap: 10px; }
    .gallery-controls button {
      width: 46px;
      height: 46px;
      border: 1px solid var(--line);
      border-radius: 50%;
      background: var(--paper);
      color: var(--ink);
    }
    .gallery-controls button:hover { background: var(--sage-dark); color: #fff; }

    .day-card {
      height: 100%;
      min-height: 270px;
      overflow: hidden;
      border: 1px solid var(--line);
      border-radius: 16px;
      background: var(--cream);
    }
    .day-head {
      padding: 16px 20px;
      background: var(--sage-light);
      color: var(--sage-dark);
      font-size: .78rem;
      font-weight: 900;
      letter-spacing: .12em;
    }
    .day-card ul { margin: 0; padding: 20px 20px 20px 42px; }
    .day-card li { margin-bottom: 16px; color: var(--ink); font-size: .92rem; font-weight: 800; }
    .day-card li::marker { color: var(--peach); }
    .day-card small {
      margin-top: 4px;
      display: block;
      color: var(--muted);
      font-weight: 500;
      line-height: 1.5;
    }
    .profile-img {
      width: auto;
      max-width: 100%;
      height: 450px;
      border: 10px solid var(--paper);
      border-radius: 180px 180px 24px 24px;
      object-fit: contain;
      box-shadow: var(--shadow);
    }
    .profile-note { max-width: 560px; color: var(--muted); line-height: 1.85; }
    #aboutme h4 { font-family: "Playfair Display", serif; font-size: 1.6rem; }

    footer {
      padding: 90px 0 35px;
      background: #34443a;
      color: #edf1e9;
    }
    footer h2 { font-size: clamp(2.2rem,5vw,3.8rem); }
    .social { display: flex; justify-content: center; gap: 12px; }
    .social a {
      width: 44px;
      height: 44px;
      display: grid;
      place-items: center;
      border: 1px solid rgba(255,255,255,.16);
      border-radius: 50%;
      color: #edf1e9;
      text-decoration: none;
      transition: .2s;
    }
    .social a:hover {
      border-color: var(--peach);
      background: var(--peach);
      color: #34443a;
      transform: translateY(-3px);
    }

    @media (max-width: 991.98px) {
      .navbar { height: auto; }
      .navbar-collapse {
        margin-top: 10px;
        padding: 14px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: var(--paper);
      }
      .navbar-nav { align-items: flex-start !important; }
      .theme-btn { margin: 8px 0 0; }
      .hero { padding: 65px 0; }
      .hero-photo { height: 420px; }
    }
    @media (max-width: 575.98px) {
      .hero { min-height: auto; padding: 50px 0 70px; }
      .hero h1 { font-size: 3.15rem; }
      .hero-photo { width: 240px; height: 340px; }
      #article, #schedule, .soft-section { padding: 75px 0; }
      .date-pill { max-width: 100%; flex-wrap: wrap; }
      .gallery-caption { right: 10px; bottom: 10px; left: 10px; }
    }
  </style>
  </head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#"><img class="brand-mark me-2" src="assets/icon_casey.svg?v=2" alt="" aria-hidden="true">little universe.</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#article">Stories</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Moments</a></li>
        <li class="nav-item"><a class="nav-link" href="#schedule">My Week</a></li>
        <li class="nav-item"><a class="nav-link" href="#aboutme">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#footer">Connect</a></li>
        <li class="nav-item"><a class="nav-link" href="login/login.php">Login</a></li>
        <li class="nav-item"><button class="theme-btn" id="themeToggle" aria-label="Ganti tema"><i class="bi bi-moon-stars-fill"></i></button></li>
      </ul>
    </div>
  </div>
</nav>

<header id="hero" class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7 text-wrap">
        <div class="hero-kicker mb-3">A little space to grow</div>
        <h1 class="fw-bold mb-4">Finding magic in <span>ordinary</span> days.</h1>
        <p class="mb-4">Selamat datang di ruang kecilku. Tempat menyimpan cerita, merayakan hal sederhana, mencoba hal baru, dan bertumbuh pelan-pelan menjadi versi diri yang lebih baik.</p>
        <div class="date-pill"><i class="bi bi-calendar-heart"></i><span id="tanggal"></span><span>·</span><i class="bi bi-clock"></i><span id="jam"></span></div>
        <div class="mt-4"><a href="#article" class="btn btn-sage">Explore my space <i class="bi bi-arrow-down-right ms-2"></i></a></div>
      </div>
      <div class="col-lg-5 text-center"><img class="hero-photo" src="assets/5.jpeg" alt="Foto Casey saat berkunjung ke kastil"></div>
    </div>
  </div>
</header>

<section id="article">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-kicker mb-2">Notes from my days</div>
      <h2 class="section-title fw-bold mb-3">Little stories, big feelings.</h2>
      <p class="section-intro">Beberapa hal yang sedang kupelajari, sukai, dan ingin kuingat. Karena setiap hari selalu punya cerita kecilnya sendiri.</p>
    </div>
    <?php if ($databaseError): ?>
      <div class="alert alert-danger text-center">
        Database belum siap. Aktifkan MySQL Laragon dan impor <code>database.sql</code>.
      </div>
    <?php elseif ($articles): ?>
      <div class="mx-auto mb-4" style="max-width: 520px;">
        <div class="input-group">
          <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
          <input type="search" class="form-control" id="articleSearch" placeholder="Cari judul atau isi artikel..." autocomplete="off" aria-label="Cari artikel">
          <button class="btn btn-sage" id="articleSearchButton" type="button">Cari</button>
        </div>
      </div>
      <div id="articleResults">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <?php foreach ($articles as $article): ?>
            <div class="col">
              <article class="story-card">
                <img src="<?= htmlspecialchars(articleImage($article["gambar"]), ENT_QUOTES, "UTF-8") ?>" class="w-100" alt="<?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?>">
                <div class="card-body">
                  <span class="tag">ARTIKEL</span>
                  <h3><?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?></h3>
                  <p><?= htmlspecialchars(mb_strimwidth($article["isi"], 0, 150, "...", "UTF-8"), ENT_QUOTES, "UTF-8") ?></p>
                  <small class="text-secondary"><?= htmlspecialchars(date("d M Y", strtotime($article["tanggal"])), ENT_QUOTES, "UTF-8") ?> · <?= htmlspecialchars($article["username"], ENT_QUOTES, "UTF-8") ?></small>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-secondary text-center">Belum ada artikel pada database.</div>
    <?php endif; ?>
  </div>
</section>

<section id="gallery" class="soft-section">
  <div class="container text-center">
    <div class="section-kicker mb-2">A few things worth remembering</div>
    <h2 class="section-title fw-bold mb-3">A gallery of little moments.</h2>
    <p class="section-intro mb-5">Potongan suasana yang mengingatkanku untuk selalu menemukan keindahan di sekitar.</p>
    <div class="gallery-frame">
      <img id="galleryImage" src="assets/10.jpeg" alt="Casey menikmati perjalanan mendaki">
      <div class="gallery-caption text-start"><h3 id="galleryTitle" class="mb-1">Mendaki di antara awan</h3><p id="galleryText" class="mb-0">Satu langkah demi satu langkah, menikmati perjalanan.</p></div>
    </div>
    <div class="gallery-controls"><button id="prevSlide" aria-label="Foto sebelumnya"><i class="bi bi-arrow-left"></i></button><button id="nextSlide" aria-label="Foto berikutnya"><i class="bi bi-arrow-right"></i></button></div>
  </div>
</section>

<section id="schedule">
  <div class="container">
    <div class="text-center mb-5"><div class="section-kicker mb-2">Jadwal kuliah · Semester Ganjil 2026/2027</div><h2 class="section-title fw-bold mb-3">Jadwal kuliahku.</h2><p class="section-intro">Jadwal mata kuliah berdasarkan KRS semester ini.</p></div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
      <div class="col"><div class="day-card"><div class="day-head">SENIN</div><ul><li>Rekayasa Perangkat Lunak<small>09.30–12.00 · H.4.10</small></li></ul></div></div>
      <div class="col"><div class="day-card"><div class="day-head">SELASA</div><ul><li>Pendidikan Kewarganegaraan<small>08.40–10.20 · Kulino</small></li><li>Logika Informatika<small>12.30–15.00 · H.3.1</small></li></ul></div></div>
      <div class="col"><div class="day-card"><div class="day-head">RABU</div><ul><li>Sistem Operasi<small>09.30–12.00 · H.4.1</small></li><li>Pemrograman Berbasis Web<small>14.10–15.50 · D.2.K</small></li></ul></div></div>
      <div class="col"><div class="day-card"><div class="day-head">KAMIS</div><ul><li>Basis Data<small>07.00–08.40 · H.5.2</small></li><li>Probabilitas dan Statistik<small>12.30–15.00 · H.4.2</small></li></ul></div></div>
      <div class="col"><div class="day-card"><div class="day-head">JUMAT</div><ul><li>Basis Data<small>10.20–12.00 · D.3.M</small></li><li>Kriptografi<small>12.30–15.00 · Kulino</small></li></ul></div></div>
      <div class="col"><div class="day-card"><div class="day-head">SABTU — MINGGU</div><ul><li>Tidak ada jadwal kuliah<small>Waktu luang untuk istirahat dan kegiatan lainnya</small></li></ul></div></div>
    </div>
  </div>
</section>

<section id="aboutme" class="soft-section">
  <div class="container">
    <div class="row align-items-center justify-content-center g-4">
      <div class="col-md-5 text-center"><img class="profile-img" src="assets/4.jpeg" alt="Foto Casey di taman bunga"></div>
      <div class="col-md-6">
        <div class="section-kicker mb-2">The person behind this space</div>
        <h2 class="section-title fw-bold mb-3">Hello, nice to meet you!</h2>
        <h4 class="mb-3">Aku <span style="color:#b47e5e">Casey Seagle</span>.</h4>
        <p class="profile-note">Seseorang yang sedang terus belajar, bertumbuh, dan mengumpulkan cerita. Aku suka hal-hal sederhana, ide kreatif, tempat baru, dan momen yang membuat hidup terasa lebih berarti.</p>
        <p class="profile-note">Website ini adalah ruang kecil untuk menyimpan perjalanan, hal yang kusukai, dan berbagai target yang ingin kucapai. Terima kasih sudah mampir!</p>
        <div class="mt-4"><span class="tag me-2">CURIOUS MIND</span><span class="tag me-2">CREATIVE SOUL</span><span class="tag">ALWAYS GROWING</span></div>
      </div>
    </div>
  </div>
</section>

<footer id="footer" class="text-center">
  <div class="container">
    <div class="section-kicker mb-2" style="color:#c7d4c1">Let's stay connected</div>
    <h2 class="mb-3">Until the next little story.</h2>
    <p class="mb-4" style="color:#c6d0c4">Temukan aku di sudut internet lainnya.</p>
    <div class="social mb-4">
      <a href="https://www.instagram.com/ccsysgl/" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
      <a href="https://www.tiktok.com/@scsoww" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
      <a href="mailto:cadangan1728@gmail.com" aria-label="Email"><i class="bi bi-envelope"></i></a>
    </div>
    <div style="color:#c6d0c4">Made with <i class="bi bi-heart-fill" style="color:#d6a98c"></i> by Casey Seagle · © <span id="year"></span></div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>