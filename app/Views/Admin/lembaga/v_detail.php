<div class="col-md-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= $judul ?></h3>
            <div class="card-tools">
                <a href="<?= base_url('admin/lembaga') ?>" class="btn btn-flat btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <?php if (!empty($lembaga['foto_lembaga'])): ?>
                        <img src="<?= base_url('foto/lembaga/' . $lembaga['foto_lembaga']) ?>" alt="<?= esc($lembaga['nama_lembaga']) ?>" class="img-fluid img-thumbnail" style="max-height:300px; object-fit:cover;">
                    <?php else: ?>
                        <div class="border p-4">Tidak ada foto</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <h3><?= esc($lembaga['nama_lembaga']) ?></h3>
                    <p><strong>Ketua:</strong> <?= esc($lembaga['nama_ketua']) ?></p>
                    <p><strong>Periode:</strong> <?= esc($lembaga['periode_ketua']) ?></p>
                    <hr>
                    <div>
                        <?= $lembaga['deskripsi_lembaga'] ?? '' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
