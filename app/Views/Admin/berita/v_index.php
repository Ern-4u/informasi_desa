
<div class="col-md-12">
            <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title"><?= $judul ?></h3>

                <div class="card-tools">
                  <a href="<?= base_url('admin/berita/input') ?>" class="btn btn-flat btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah
                    </a>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <?php
                //notif insert data
                if(session()->getFlashdata('insert')){
                  echo '<div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-check"></i>';
                  echo session()->getFlashdata('insert');
                  echo '</h5></div>';
                }

                 //notif update data
                 if(session()->getFlashdata('delete')){
                  echo '<div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-check"></i>';
                  echo session()->getFlashdata('delete');
                  echo '</h5></div>';
                }

                ?>
              <table class="table table-bordered table-sm">
                <tr class="text-center">
                    <th width="50px">No</th>
                    <th width="80px">Foto</th>
                    <th>Judul Berita</th>
                    <th>Tanggal Postingan</th>
                    <th>Tanggal Dibuat</th>
                    <th width="150px">Aksi</th>
                </tr>
                <?php $no = 1;
                foreach ($berita as $key => $value) { ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center">
                            <?php if (!empty($value['foto'])): ?>
                                <img src="<?= base_url('foto/berita/' . $value['foto']) ?>"
                                     alt="<?= $value['judul_berita'] ?>"
                                     style="max-width: 70px; max-height: 70px; object-fit: cover;" 
                                     class="img-thumbnail">
                            <?php else: ?>
                                <span class="badge badge-secondary">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $value['judul_berita'] ?></td>
                        <td><?= $value['tgl_postingan'] ?></td>
                        <td>
                          <?php if (!empty($value['created_at'])) : ?>
                          <?= date('d-m-Y H:i', strtotime($value['created_at'])) ?>
                          <?php else : ?>
                              <span class="text-muted">Data kosong</span>
                          <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a class="btn btn-flat btn-warning btn-sm" href="<?= base_url('Admin/Berita/edit/'.$value['id_berita']) ?>"><i class="fas fa-pencil-alt"></i></a>
                            <a class="btn btn-flat btn-danger btn-sm" onclick="return confirm('Yakin Hapus Data ?')" href="<?= base_url('Admin/Berita/delete/'.$value['id_berita']) ?>"><i class="fas fa-trash"></i></a>
                            <a  class="btn btn-flat btn-success btn-sm" href="<?= base_url('Admin/Berita/Detail/'.$value['id_berita']) ?>"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
              
            </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
