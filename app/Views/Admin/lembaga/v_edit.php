<div class="col-md-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= $judul ?></h3>
            <div class="card-tools">
                <a href="<?= base_url('admin/Lembaga') ?>" class="btn btn-flat btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <?php 
            session();
            $validation = \Config\Services::validation();
            $validationErrors = session()->getFlashdata('validation_errors') ?? [];
            $oldInput = session()->getFlashdata('old_input') ?? [];
            ?>
            
            <!-- Alert untuk error validasi -->
            <?php if (!empty($validationErrors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="alert-heading">
                        <i class="fas fa-exclamation-triangle"></i> Validasi Gagal
                    </h5>
                    <hr>
                    <ul class="mb-0">
                        <?php foreach ($validationErrors as $field => $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/lembaga/update/' . $lembaga['id_lembaga']) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label for="nama_lembaga">Nama Lembaga</label>
                    <input type="text" class="form-control <?= !empty($validationErrors['nama_lembaga']) ? 'is-invalid' : '' ?>" 
                           id="nama_lembaga" name="nama_lembaga" 
                           placeholder="Masukkan Nama Lembaga" 
                           value="<?= !empty($oldInput['nama_lembaga']) ? $oldInput['nama_lembaga'] : $lembaga['nama_lembaga'] ?>" required>
                    <?php if (!empty($validationErrors['nama_lembaga'])): ?>
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle"></i> <?= $validationErrors['nama_lembaga'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title">
                        Deskripsi Lembaga
                        </h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <textarea class="summernote" name="deskripsi_lembaga">
                        <?= !empty($oldInput['deskripsi_lembaga']) ? $oldInput['deskripsi_lembaga'] : ($lembaga['deskripsi_lembaga'] ?? '') ?>
                        </textarea>
                    </div>
                    <!-- /.card-body -->
                    </div>
                </div>
                <!-- /.col-->
                </div>

                <div class="form-group">
                    <label for="nama_ketua">Nama Ketua</label>
                    <input type="text" class="form-control <?= !empty($validationErrors['nama_ketua']) ? 'is-invalid' : '' ?>" 
                           id="nama_ketua" name="nama_ketua" 
                           placeholder="Masukkan Nama Ketua" 
                           value="<?= !empty($oldInput['nama_ketua']) ? $oldInput['nama_ketua'] : $lembaga['nama_ketua'] ?>" required>
                    <?php if (!empty($validationErrors['nama_ketua'])): ?>
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle"></i> <?= $validationErrors['nama_ketua'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="periode_ketua">Periode Ketua</label>
                    <input type="text" class="form-control <?= !empty($validationErrors['periode_ketua']) ? 'is-invalid' : '' ?>" 
                           id="periode_ketua" name="periode_ketua" 
                           placeholder="Masukkan Periode Ketua" 
                           value="<?= !empty($oldInput['periode_ketua']) ? $oldInput['periode_ketua'] : $lembaga['periode_ketua'] ?>" required>
                    <?php if (!empty($validationErrors['periode_ketua'])): ?>
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle"></i> <?= $validationErrors['periode_ketua'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Foto Lembaga -->
                <div class="form-group">
                    <label for="foto_lembaga">Foto Lembaga (Biarkan kosong jika tidak ingin mengubah)</label>
                    
                    <!-- Tampilkan foto lama -->
                    <?php if (!empty($lembaga['foto_lembaga'])): ?>
                        <div class="mb-3">
                            <label class="d-block mb-2">Foto Saat Ini:</label>
                            <img src="<?= base_url('foto/lembaga/' . $lembaga['foto_lembaga']) ?>" 
                                 alt="<?= $lembaga['nama_lembaga'] ?>" 
                                 style="max-width: 200px; max-height: 200px; object-fit: cover;" 
                                 class="img-thumbnail">
                        </div>
                    <?php endif; ?>
                    
                    <div class="custom-file">
                        <input type="file" class="custom-file-input <?= !empty($validationErrors['foto_lembaga']) ? 'is-invalid' : '' ?>" 
                               id="foto_lembaga" name="foto_lembaga" accept="image/jpg,image/jpeg,image/gif,image/png" 
                               onchange="previewImage(event)">
                        <label class="custom-file-label" for="foto_lembaga">Pilih file (Kosongkan jika tidak ingin mengubah)</label>
                    </div>
                    <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF. Ukuran maksimal: 5MB</small>
                    <?php if (!empty($validationErrors['foto_lembaga'])): ?>
                        <div class="invalid-feedback d-block">
                            <i class="fas fa-exclamation-circle"></i> <?= $validationErrors['foto_lembaga'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Preview Foto Baru -->
                <div class="form-group">
                    <label>Preview Foto Baru</label>
                    <div class="text-center">
                        <img id="preview" src="#" alt="Preview" style="display:none; max-width: 300px; max-height: 300px; margin-top: 10px;">
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="<?= base_url('admin/Lembaga') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    const fileName = file?.name || 'Pilih file (Kosongkan jika tidak ingin mengubah)';
    
    // Update file label
    document.querySelector('.custom-file-label').textContent = fileName;
    
    // Show preview
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}
</script>