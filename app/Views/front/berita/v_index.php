<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= esc($judul ?? 'Berita') ?> - <?= esc($setting['nama_desa'] ?? 'Desa') ?></title>

  <!-- Favicons -->
  <link href="<?= base_url('template/assets/img/favicon.png') ?>" rel="icon">
  <link href="<?= base_url('template/assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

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
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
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
            <li><a href="<?= base_url('berita') ?>" class="active">Berita</a></li>
            <li><a href="<?= base_url('lembaga') ?>">Lembaga</a></li>
            <li><a href="<?= base_url('Auth/Login') ?>">Login</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>
  </header>

  <main class="main">

    <section id="berita-list" class="section">
      <div class="container" data-aos="fade-up">
        <div class="row">
          <div class="col-12">
            <h2 class="section-title mb-4">Berita Terbaru</h2>
            <?php if (!empty($berita) && is_array($berita)): ?>
              <?php foreach ($berita as $item): ?>
                <article class="card mb-4">
                  <div class="row g-0 align-items-center">
                    <?php if (!empty($item['foto'])): ?>
                      <div class="col-md-4">
                        <img src="<?= base_url('foto/berita/' . $item['foto']) ?>" alt="<?= esc($item['judul_berita']) ?>" class="img-fluid rounded-start" style="width:100%; height:200px; object-fit:cover;">
                      </div>
                      <div class="col-md-8">
                        <div class="card-body">
                          <h3 class="card-title"><a href="<?= base_url('berita/' . $item['id_berita']) ?>"><?= esc($item['judul_berita']) ?></a></h3>
                          <?php
                            $postDate = !empty($item['tgl_postingan']) ? $item['tgl_postingan'] : ($item['created_at'] ?? null);
                          ?>
                          <?php if (!empty($postDate)): ?>
                            <p class="text-muted small mb-2"><?= date('d M Y', strtotime($postDate)) ?></p>
                          <?php endif; ?>
                          <p class="card-text"><?= word_limiter(strip_tags($item['deskripsi']), 30) ?></p>
                          <a href="<?= base_url('front/berita/detail/' . $item['id_berita']) ?>" class="btn btn-primary">Baca Selengkapnya</a>
                        </div>
                      </div>
                    <?php else: ?>
                      <div class="col-12">
                        <div class="card-body">
                          <h3 class="card-title"><a href="<?= base_url('berita/' . $item['id_berita']) ?>"><?= esc($item['judul_berita']) ?></a></h3>
                          <?php
                            $postDate = !empty($item['tgl_postingan']) ? $item['tgl_postingan'] : ($item['created_at'] ?? null);
                          ?>
                          <?php if (!empty($postDate)): ?>
                            <p class="text-muted small mb-2"><?= date('d M Y', strtotime($postDate)) ?></p>
                          <?php endif; ?>
                          <p class="card-text"><?= word_limiter(strip_tags($item['deskripsi']), 30) ?></p>
                          <a href="<?= base_url('berita/' . $item['id_berita']) ?>" class="btn btn-primary">Baca Selengkapnya</a>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </article>
              <?php endforeach; ?>

              <?php if (!empty($pager)): ?>
                <div class="d-flex justify-content-center mt-4">
                  <?= $pager->links() ?>
                </div>
              <?php endif; ?>

            <?php else: ?>
              <p>Tidak ada berita tersedia.</p>
            <?php endif; ?>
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

  <!-- Vendor JS Files -->
  <script src="<?= base_url('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/php-email-form/validate.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/aos/aos.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/purecounter/purecounter_vanilla.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/waypoints/noframework.waypoints.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') ?>"></script>
  <script src="<?= base_url('template/assets/vendor/isotope-layout/isotope.pkgd.min.js') ?>"></script>

  <!-- Main JS File -->
  <script src="<?= base_url('template/assets/js/main.js') ?>"></script>

</body>

</html>