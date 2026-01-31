<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= esc($judul ?? 'Detail Berita') ?> - <?= esc($setting['nama_desa'] ?? 'Desa') ?></title>

  <!-- Favicons -->
  <link href="<?= base_url('template/assets/img/favicon.png') ?>" rel="icon">
  <link href="<?= base_url('template/assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('template/assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/aos/aos.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/swiper/swiper-bundle.min.css') ?>" rel="stylesheet">
  <!-- Main CSS File -->
  <link href="<?= base_url('template/assets/css/main.css') ?>" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header sticky-top">
    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"> <span><?= $setting['email'] ?? '' ?></span></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span><?= $setting['no_telp'] ?? '' ?></span></i>
          <i class="bi bi-clock d-flex align-items-center ms-4"><span><?= $setting['operasional'] ?></span></i>
        </div>
      </div>
    </div>

    <div class="branding d-flex align-items-cente">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="<?= base_url() ?>" class="logo d-flex align-items-center">
          <h1 class="sitename"><?= esc($setting['nama_desa'] ?? 'CoreBiz') ?></h1>
        </a>
        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="<?= base_url() ?>">Home</a></li>
            <li><a href="<?= base_url('berita') ?>">Berita</a></li>
            <li><a href="<?= base_url('lembaga') ?>">Lembaga</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>
  </header>

  <main class="main">

    <section id="berita-detail" class="section">
      <div class="container" data-aos="fade-up">
        <div class="row">
          <div class="col-12">
            <article class="card">
              <div class="card-body">
                <?php if (!empty($detail['foto'])): ?>
                  <div class="text-center mb-3">
                    <img src="<?= base_url('foto/berita/' . $detail['foto']) ?>" alt="<?= esc($detail['judul_berita']) ?>" class="img-fluid rounded d-block mx-auto" style="width:60%; max-width:320px; max-height:320px; object-fit:cover;">
                  </div>
                <?php endif; ?>
                <h2><?= esc($detail['judul_berita']) ?></h2>
                <p class="text-muted">Tanggal Posting: <?= esc($detail['tgl_postingan']) ?> | Dibuat: <?= (!empty($detail['created_at']) ? date('d-m-Y H:i', strtotime($detail['created_at'])) : '-') ?></p>
                <div class="mt-3">
                  <?= $detail['deskripsi'] ?? '' ?>
                </div>
                <a href="<?= base_url('berita') ?>" class="btn btn-secondary mt-3">Kembali</a>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

  </main>
  <footer id="footer" class="footer light-background">
    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="<?= base_url() ?>" class="d-flex align-items-center">
            <span class="sitename"><?= esc($setting['nama_desa'] ?? 'CoreBiz') ?></span>
          </a>
        </div>

        <div class="col-lg-4 col-md-12">
          <h4>Follow Us</h4>
          <div class="social-links d-flex">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename"><?= esc($setting['nama_desa'] ?? 'ErnProject') ?></strong> <span>All Rights Reserved</span></p>
    </div>

  </footer>

  <script src="<?= base_url('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/aos/aos.js') ?>"></script>
  <script src="<?= base_url('template/assets/js/main.js') ?>"></script>

</body>

</html>