<?php // Partial: Lembaga list - expects $lembaga array ?>
<section id="lembaga" class="lembaga section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Lembaga Desa</h2>
    <p>Daftar lembaga yang ada di desa</p>
  </div>
  <div class="container" data-aos="fade-up">
    <div class="row">
      <?php if (!empty($lembaga) && is_array($lembaga)): ?>
        <?php foreach ($lembaga as $item): ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100">
              <?php if (!empty($item['foto_lembaga'])): ?>
                <img src="<?= base_url('foto/lembaga/' . $item['foto_lembaga']) ?>" class="card-img-top" alt="<?= esc($item['nama_lembaga']) ?>" style="height:200px; object-fit:cover;">
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?= esc($item['nama_lembaga']) ?></h5>
                <p class="text-muted">Ketua: <?= esc($item['nama_ketua']) ?> | Periode: <?= esc($item['periode_ketua']) ?></p>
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
