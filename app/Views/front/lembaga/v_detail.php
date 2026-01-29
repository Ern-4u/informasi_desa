<div class="container" data-aos="fade-up">
  <div class="row">
    <div class="col-12">
      <article class="card">
        <div class="card-body">
          <?php if (!empty($detail['foto_lembaga'])): ?>
            <img src="<?= base_url('foto/lembaga/' . $detail['foto_lembaga']) ?>" alt="<?= esc($detail['nama_lembaga']) ?>" class="img-fluid mb-3" style="width:100%; max-height:400px; object-fit:cover;">
          <?php endif; ?>
          <h2><?= esc($detail['nama_lembaga']) ?></h2>
          <p class="text-muted">Ketua: <?= esc($detail['nama_ketua']) ?> | Periode: <?= esc($detail['periode_ketua']) ?></p>
          <div class="mt-3">
            <?= $detail['deskripsi'] ?? '' ?>
          </div>
          <a href="<?= base_url('lembaga') ?>" class="btn btn-secondary mt-3">Kembali</a>
        </div>
      </article>
    </div>
  </div>
</div>
