<div class="col-md-12">
    <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title"><?= $judul ?></h3>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
              <?php 
              session();
              $validation = \Config\Services::validation();
              ?>
              <?php echo form_open_multipart('admin/setting/update_sambutan') ?>
                 <div class="row">
                    <div class="col-sm-12">
                    <div class="form-group">
                      <label>Nama Kades</label>
                      <input type="text" name="nama_kades" value="<?= $setting['nama_kades'] ?? '' ?>" placeholder="Nama Kades" class="form-control <?= isset(session('errors')['nama_kades']) ? 'is-invalid' : '' ?>">
                      <div class="invalid-feedback">
                          <?= session('errors')['nama_kades'] ?? '' ?>
                      </div>
                    </div>
                 </div>
                </div>
               
                <div class="row">
                  <div class="col-sm-3">
                    <div class="form-group">
                      <div class="form-group">
                        <label class="mt-3">Foto Kades</label>
                        <div>
                        <img type="image" src="<?= base_url('uploads/foto/'. ($setting['foto_kades'] ?? '')) ?>" width="250px">
                        </div>
                        <label> Ganti Foto Kades</label>
                        <input type="file" name="foto_kades" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto pimpinan.</small>
                    </div>
                    </div>
                  </div>    
                </div>
                <div class="row">
              <div class="col-md-12">
                <div class="card card-outline card-info">
                  <div class="card-header">
                    <h3 class="card-title">
                      Sambutan Kades
                    </h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <textarea class="summernote" name="sambutan">
                      <?= $setting['sambutan'] ?? '' ?>
                    </textarea>
                  </div>
                  <!-- /.card-body -->
                </div>
              </div>
              <!-- /.col-->
            </div>

            <button class="btn btn-primary btn-flat" type="submit">Simpan</button>
            <a href="<?= base_url('admin/setting/logo') ?>"class="btn btn-success btn-flat">Kembali</a>

              <?php echo form_close() ?>

        </div>
    </div>
</div>