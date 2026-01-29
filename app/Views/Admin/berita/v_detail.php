<div class="col-md-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= $judul ?></h3>
            <div class="card-tools">
                <a href="<?= base_url('admin/Berita') ?>" class="btn btn-flat btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <?php if (!empty($berita['foto'])): ?>
                        <img src="<?= base_url('foto/berita/' . $berita['foto']) ?>" alt="<?= esc($berita['judul_berita']) ?>" class="img-fluid img-thumbnail" style="max-height:300px; object-fit:cover;">
                    <?php else: ?>
                        <div class="border p-4">Tidak ada foto</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <h3><?= esc($berita['judul_berita']) ?></h3>
                    <p><strong>Tanggal Posting:</strong> <?= esc($berita['tgl_postingan']) ?></p>
                    <hr>
                    <div>
                        <?= $berita['deskripsi'] ?? '' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
