<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= $setting['header'] ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="<?= base_url('template/assets/img/favicon.png') ?>" rel="icon">
  <link href="<?= base_url('template/assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('template/assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/aos/aos.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('template/assets/vendor/swiper/swiper-bundle.min.css') ?>" rel="stylesheet">
  <!-- Main CSS File -->
  <link href="<?= base_url('template/assets/css/main.css') ?>" rel="stylesheet">

  <!-- =======================================================
  * Template Name: CoreBiz
  * Template URL: https://bootstrapmade.com/corebiz-bootstrap-business-template/
  * Updated: Aug 30 2025 with Bootstrap v5.3.8
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"> <span><?= $setting['email'] ?></span></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span><?= $setting['no_telp'] ?></span></i>
          <i class="bi bi-clock d-flex align-items-center ms-4"><span><?= $setting['operasional'] ?></span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="<?= $setting['twiter'] ?>" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="<?= $setting['facebook'] ?>" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="<?= $setting['instagram'] ?>" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="<?= $setting['linkedin'] ?>" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <img src="<?= base_url('foto/logo/'.$setting['logo_desa']) ?>" alt="Logo Desa">
          <h1 class="sitename"><?= $setting['header'] ?></h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#main" class="active">Home</a></li>
            <li><a href="#sambutan">Sambutan</a></li>
            <li><a href="#visimisi">Visi Misi</a></li>
            <li><a href="#organisasi">Struktur</a></li>
            <li><a href="#lembaga">Lembaga</a></li>
            <li><a href="#berita">Berita</a></li>
            <li><a href="#faq">F.A.Q</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="<?= base_url('Auth/Login') ?>">Login</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>

    </div>

  </header>

  <main class="main">

    <!-- Main Section -->
    <section id="main" class="hero section">

      <div class="hero-content">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
              <div class="hero-image">
                <img src="<?= base_url('foto/desa/'.$setting['foto_desa']) ?>" alt="Corporate Business" class="img-fluid">
                <div class="floating-card" data-aos="fade-up" data-aos-delay="300">
                  <div class="card-content">
                    <div class="map-embed">
                      <iframe
                        src="https://maps.google.com/maps?q=<?= urlencode($setting['alamat'] ?? '') ?>&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        style="border:0;width:100%;height:100%" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <div class="content">
                <h1>Sistem Informasi Desa <?= $setting['nama_desa'] ?></h1>
                <p>
                  Selamat datang di Sistem Informasi Desa Langkap, platform digital yang dirancang untuk memudahkan akses informasi dan layanan bagi warga desa. Temukan berbagai fitur yang membantu Anda terhubung dengan komunitas, mendapatkan berita terbaru, serta mengakses layanan publik dengan mudah dan efisien.
                </p>
              </div>
            </div>
        </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- sambutan Section -->
    <section id="sambutan" class="hero section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kepala Desa <?= $setting['nama_desa'] ?></h2>
        <p>Sambutan dari Pimpinan Desa</p>
      </div><!-- End Section Title -->

      <div class="hero-content">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="200">
              <div class="hero-image hero-image--kades">
                <img src="<?= base_url('foto/kades/'. $setting['foto_kades']) ?>" alt="Corporate Business" class="img-fluid">
                <div class="floating-card" data-aos="fade-up" data-aos-delay="300">
                  <div class="card-content">
                    <div class="metric">
                      <span class="number"><?= $setting['nama_kades'] ?></span>
                      <span class="label">Kepala Desa <?= $setting['nama_desa'] ?></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
              <div class="content">
                <h1>Sambutan Kepala Desa <?= $setting['nama_desa'] ?></h1>
                <p>
                  <?= $setting['sambutan'] ?>
                </p>
              </div>
            </div>
        </div>
        </div>
      </div>

    </section><!-- /About Section -->

    <!-- visimisi Section -->
    <section id="visimisi" class="pricing section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Visi Misi</h2>
        <p>Visi & Misi Desa Langkap</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">

          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
            <article class="price-card h-100">
              <div class="card-head">
                <i class="bi bi-eye"></i>
                <h3 class="title">Visi Desa</h3>           
              </div>
              <div class="card-body">
                <p><?= $setting['visi'] ?></p>
              </div>
            </article><!-- End Card -->
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
            <article class="price-card h-100">
              <div class="card-head">
                <i class="bi bi-bullseye"></i>
                <h3 class="title">Misi Desa</h3>           
              </div>
              <div class="card-body">
                <span><?= $setting['misi'] ?></span>
              </div>
            </article><!-- End Card -->
          </div>
        </div>
      </div>
    </section><!-- /Pricing Section -->

    <!-- Struktur Organisasi -->
    <section id="organisasi" class="about section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Struktur Organisasi Desa</h2>
        <p>Struktur Organisasi Desa Langkap</p>
      </div>
      <!-- End Section Title -->
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-center">
          <div class="col-lg-12" data-aos="fade-up" data-aos-delay="200">
            <div class="image-container">
              <img src="<?= base_url('foto/struktur_organisasi/' . $setting['organisasi']) ?>" alt="Kepala Desa Langkap" class="img-fluid rounded">
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /Struktur Organisasi -->

    <section id="lembaga" class="lembaga section">
        <div class="container section-title" data-aos="fade-up">
          <h2>Lembaga Desa</h2>
          <p>Daftar lembaga yang ada di desa</p>
        </div>
        <div class="container" data-aos="fade-up">
          <div class="row">
            <?php if (!empty($lembaga) && is_array($lembaga)): ?>
              <?php foreach ($lembaga as $item): ?>
                <div class="col-lg-3 col-md-4 mb-4">
                  <div class="card h-100">
                    <?php if (!empty($item['foto_lembaga'])): ?>
                      <img src="<?= base_url('foto/lembaga/' . $item['foto_lembaga']) ?>" class="card-img-top" alt="<?= esc($item['nama_lembaga']) ?>" style="height:200px; object-fit:cover;">
                    <?php endif; ?>
                    <div class="card-body">
                      <h5 class="card-title"><?= esc($item['nama_lembaga']) ?></h5>
                      <p class="text-muted">Ketua: <?= esc($item['nama_ketua']) ?> </p>
                      <p class="text-muted"> Periode: <?= esc($item['periode_ketua']) ?></p>
                      <a href="<?= base_url('lembaga/' . $item['id_lembaga']) ?>" class="btn btn-outline-primary">Lihat Detail</a>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="col-12"><p class="text-muted">Belum ada lembaga terdaftar.</p></div>
            <?php endif; ?>
          </div>
        </div>
      </section>

    <!-- Berita Section -->
    <section id="berita" class="team section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Berita Terbaru</h2>
        <p>Berita dan Informasi Terbaru dari Desa</p>
        <a href="<?= base_url('Front/Berita') ?>" class="btn-secondary glightbox">Lihat Semua Berita</a>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <?php if (!empty($detail)): ?>
            <div class="col-12">
              <article class="card">
                <div class="card-body">
                  <?php if (!empty($detail['foto'])): ?>
                    <img src="<?= base_url('foto/berita/' . $detail['foto']) ?>" alt="<?= esc($detail['judul_berita']) ?>" class="img-fluid mb-3" style="width:100%; max-height:400px; object-fit:cover;">
                  <?php endif; ?>
                  <h2><?= esc($detail['judul_berita']) ?></h2>
                  <p class="text-muted">Tanggal Posting: <?= esc($detail['tgl_postingan']) ?> | Dibuat: <?= (!empty($detail['created_at']) ? date('d-m-Y H:i', strtotime($detail['created_at'])) : '-') ?></p>
                  <div class="mt-3">
                    <?= $detail['deskripsi'] ?? '' ?>
                  </div>
                  <a href="<?= base_url('/') ?>" class="btn btn-secondary mt-3">Kembali</a>
                </div>
              </article>
            </div>
          <?php else: ?>
            <?php if (!empty($berita) && is_array($berita)): ?>
              <?php foreach ($berita as $item): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                  <article class="team-member card h-100">
                    <div class="card-body">
                      <?php if (!empty($item['foto'])): ?>
                        <img src="<?= base_url('foto/berita/' . $item['foto']) ?>" alt="<?= esc($item['judul_berita']) ?>" class="img-fluid mb-3" style="width:100%; height:200px; object-fit:cover;">
                      <?php endif; ?>
                      <h5 class="card-title"><?= esc($item['judul_berita']) ?></h5>
                      <p class="card-text text-muted"><?= esc($item['tgl_postingan']) ?></p>
                      <p><?= word_limiter(strip_tags($item['deskripsi'] ?? ''), 30) ?></p>
                      <a href="<?= base_url('berita/' . $item['id_berita']) ?>" class="btn btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                  </article>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="col-12">
                <p class="text-muted">Belum ada berita.</p>
              </div>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>

    </section><!-- /Berita Section -->

      

    <!-- Faq Section -->
    <section id="faq" class="faq section light-background">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Pembuatan Surat</h2>
        <p>Bagaimana Membuat Surat Pengantar dan Keterangan?</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row justify-content-center">
          <div class="col-lg-9">

            <div class="faq-wrapper">

              <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="150">
                <div class="faq-header">
                  <span class="faq-number">01</span>
                  <h4>Persyaratan</h4>
                  <div class="faq-toggle">
                    <i class="bi bi-plus"></i>
                    <i class="bi bi-dash"></i>
                  </div>
                </div>
                <div class="faq-content">
                  <div class="content-inner">
                    <p>
                      Untuk membuat surat pengantar atau keterangan di Desa Langkap, Anda perlu memenuhi beberapa persyaratan berikut:
                      <ul>
                        <li>Membawa Surat pengantar dari RT yang sudah di tandatangani ketua RT dan ketua RW</li>
                        <li>Fotokopi Kartu Keluarga (KK).</li>
                        <li>Fotokopi Kartu Tanda Penduduk (KTP) atau identitas resmi lainnya.</li>
                        <li>Dokumen pendukung lainnya sesuai dengan jenis surat yang akan dibuat (misalnya, surat nikah, surat kematian, dll.).</li>
                      </ul>
                    </p>
                  </div>
                </div>
              </div><!-- End FAQ Item -->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                <div class="faq-header">
                  <span class="faq-number">02</span>
                  <h4>Datang ke Balai Desa Membawa persyaratan</h4>
                  <div class="faq-toggle">
                    <i class="bi bi-plus"></i>
                    <i class="bi bi-dash"></i>
                  </div>
                </div>
                <div class="faq-content">
                  <div class="content-inner">
                    <p>
                      Kunjungi Balai Desa Langkap pada jam operasional pelayanan. Serahkan semua persyaratan yang telah Anda siapkan kepada petugas administrasi desa.
                    </p>
                  </div>
                </div>
              </div><!-- End FAQ Item -->

            </div>

          </div>
        </div>

      </div>
    </section><!-- /Faq Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Need Help? Contact Us</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-stretch">

          <div class="col-lg-12 order-lg-2 order-1" data-aos="fade-left" data-aos-delay="300">
            <div class="contact-sidebar">
              <div class="contact-header">
                <h3>Kontak Kami</h3>
                <p>
                  Jika Anda memiliki pertanyaan atau membutuhkan bantuan lebih lanjut, jangan ragu untuk menghubungi kami melalui informasi di bawah ini.
                </p>
              </div>

              <div class="contact-methods">
                <div class="contact-method" data-aos="fade-in" data-aos-delay="350">
                  <div class="contact-icon">
                    <i class="bi bi-geo-alt"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Alamat</span>
                    <p><?= $setting['alamat'] ?></p>
                  </div>
                </div>

                <div class="contact-method" data-aos="fade-in" data-aos-delay="400">
                  <div class="contact-icon">
                    <i class="bi bi-envelope"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Email</span>
                    <p><?= $setting['email'] ?></p>
                  </div>
                </div>

                <div class="contact-method" data-aos="fade-in" data-aos-delay="450">
                  <div class="contact-icon">
                    <i class="bi bi-telephone"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Telepon</span>
                    <p><?= $setting['no_telp'] ?></p>
                  </div>
                </div>

                <div class="contact-method" data-aos="fade-in" data-aos-delay="500">
                  <div class="contact-icon">
                    <i class="bi bi-clock"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Jam Operasional</span>
                    <p><?= $setting['operasional'] ?></p>
                  </div>
                </div>
              </div>

              <div class="connect-section" data-aos="fade-up" data-aos-delay="550">
                <span class="connect-label">Connect with us</span>
                <div class="social-links">
                  <a href="<?= $setting['twiter'] ?>" class="social-link">
                    <i class="bi bi-twitter-x"></i>
                  </a>
                  <a href="<?= $setting['instagram'] ?>" class="social-link">
                    <i class="bi bi-instagram"></i>
                  </a>
                  <a href="<?= $setting['facebook'] ?>" class="social-link">
                    <i class="bi bi-facebook"></i>
                  </a>
                  <a href="<?= $setting['linkedin'] ?>" class="social-link">
                    <i class="bi bi-linkedin"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer light-background">
    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-6 col-md-6 footer-about">
          <a href="index.html" class="d-flex align-items-center">
            <span class="sitename"><?= $setting['header'] ?></span>
          </a>
          <div class="footer-contact pt-3">
            <p><?= $setting['alamat'] ?></p>
            <p class="mt-3"><strong>Phone:</strong> <span><?= $setting['no_telp'] ?></span></p>
            <p><strong>Email:</strong> <span><?= $setting['email'] ?></span></p>
          </div>
        </div>
        <div class="col-lg-6 col-md-12">
          <h4>Follow Us</h4>
          <p>
            Silahkan ikuti media sosial kami untuk mendapatkan informasi terbaru dan pembaruan dari Desa Langkap.
          </p>
          <div class="social-links d-flex">
            <a href="<?= $setting['twiter'] ?>"><i class="bi bi-twitter-x"></i></a>
            <a href="<?= $setting['facebook'] ?>"><i class="bi bi-facebook"></i></a>
            <a href="<?= $setting['instagram'] ?>"><i class="bi bi-instagram"></i></a>
            <a href="<?= $setting['linkedin'] ?>"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">ErnProject</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
  </div>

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