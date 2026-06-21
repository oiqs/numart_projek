<div class="col-sm-12">
               <?php 
                if ($this->session->flashdata('pesan')) {
                   echo '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fas fa-check"></i>';
                   echo $this->session->flashdata('pesan');
                   echo '</h5></div>';

                 } ?>
            <div class="card card-primary card-outline card-outline-tabs">
              <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-four-home-tab" data-toggle="pill" href="#custom-tabs-four-home" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">Pengaduan Masuk</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-profile-tab" data-toggle="pill" href="#custom-tabs-four-profile" role="tab" aria-controls="custom-tabs-four-profile" aria-selected="false">Diproses</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-messages-tab" data-toggle="pill" href="#custom-tabs-four-messages" role="tab" aria-controls="custom-tabs-four-messages" aria-selected="false">DiKirim</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-four-settings-tab" data-toggle="pill" href="#custom-tabs-four-settings" role="tab" aria-controls="custom-tabs-four-settings" aria-selected="false">Selesai</a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                  <div class="tab-pane fade show active" id="custom-tabs-four-home" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">
                     <table class="table">
                        <tr>
                           <th class="text-center">Nama</th>
                           <th class="text-center">E-mail</th>
                           <th class="text-center">Judul</th>
                           <th class="text-center">Status</th>
                           <th class="text-center">Tanggal Pengaduan</th>
                           <th class="text-center">Action</th>
                        </tr>
                        <?php foreach ($pengaduan as $key => $value) { ?>
                        <tr>
                           <td class="text-center"><?= $value->nama_pengadu ?></td>
                           <td class="text-center"><?= $value->email_pengadu ?></td>
                           <td class="text-center"><?= $value->judul ?></td>
                           <td class="text-center">
                              <?php if ($value->status == 1) { ?>
                                 <span class="badge badge-warning">Belum Di Proses</span>
                              <?php } else { ?>
                                 <span class="badge badge-success">Sedang Di Proses</span>
                                 <br>
                                 <span class="badge badge-primary">Menunggu Verifikasi</span>
                              <?php } ?>
                           </td>
                           <td class="text-center"><?= $value->tanggal_pengaduan ?></td>
                           <td class="text-center">
                              <button class="btn btn-sm btn-block btn-success" data-toggle="modal" data-target="#cek<?= $value->id_pengaduan ?>">Detail</button>
                              <?php if ($value->status == 1) { ?>
                                 <a href="<?= base_url('admin/pengaduan_diproses/' . $value->id_pengaduan) ?>" class="btn btn-sm btn-block btn-primary">Proses</a>
                              <?php } ?>
                           </td>
                        </tr>
                     <?php } ?>
                     </table>
                  </div>
            <div class="tab-pane fade" id="custom-tabs-four-profile"role="tabpanel" aria-labelledby="custom-tabs-four-profile-tab">
              <table class="table">
                  <tr>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Judul</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                  </tr>
                <?php foreach ($pengaduan_diproses as $key => $value) { ?>
                <tr>
                  <td class="text-center"><?= $value->nama_pengadu ?></td>
                  <td class="text-center"><?= $value->email_pengadu ?></td>
                  <td class="text-center"><?= $value->judul ?></td>
                  <td class="text-center">
                  <?php if ($value->status == 1) { ?>
                    <span class="badge badge-warning">Belum Di Proses</span>
                  <?php } else { ?>
                    <span class="badge badge-success">Sedang Di Proses</span>
                  <?php } ?>
                  </td>
                  <td class="text-center">
                    <?php if ($value->status == 2) { ?>
                      <button href="<?= base_url('admin/pengaduan_dikirim/' . $value->id_pengaduan) ?>" class="btn btn-sm btn-block btn-primary" data-toggle="modal" data-target="#kirim<?= $value->id_pengaduan ?>"><i class="fa fa-paper-plane"></i> Kirim</button>
                    <?php } ?>
                  </td>
                </tr>
                <?php } ?>
              </table>
            </div>
            <div class="tab-pane fade" id="custom-tabs-four-messages" role="tabpanel" aria-labelledby="custom-tabs-four-messages-tab">
                <table class="table">
                    <tr>
                      <th class="text-center">Nama</th>
                      <th class="text-center">Email</th>
                      <th class="text-center">Judul</th>
                      <th class="text-center">Tanggapan</th>
                      <th class="text-center">Status</th>
                      <th class="text-center">Tanggal</th>
                    </tr>
                    <?php foreach ($pengaduan_dikirim as $key => $value) { ?>
                    <tr>
                      <td class="text-center"><?= $value->nama_pengadu ?></td>
                      <td class="text-center"><?= $value->email_pengadu ?></td>
                      <td class="text-center"><?= $value->judul ?></td>
                      <td class="text-center"><?= $value->respon ?></td>
                      <td class="text-center">
                        <span class="badge badge-success">Di Kirim</span>
                      </td>
                      <td class="text-center">
                        <?= $value->tanggal_pengaduan ?>
                      </td>
                    </tr>
                     <?php } ?>
                </table>
            </div>
            <div class="tab-pane fade" id="custom-tabs-four-settings" role="tabpanel" aria-labelledby="custom-tabs-four-settings-tab">
                     <table class="table">
                        <tr>
                          <th class="text-center">Nama</th>
                          <th class="text-center">Email</th>
                          <th class="text-center">Judul</th>
                          <th class="text-center">Tanggapan</th>
                          <th class="text-center">Status</th>
                          <th class="text-center">Tanggal</th>
                        </tr>
                        <?php foreach ($pengaduan_selesai as $key => $value) { ?>
                        <tr>
                          <td class="text-center"><?= $value->nama_pengadu ?></td>
                          <td class="text-center"><?= $value->email_pengadu ?></td>
                          <td class="text-center"><?= $value->judul ?></td>
                          <td class="text-center"><?= $value->respon ?></td>
                          <td class="text-center">
                            <span class="badge badge-success">Di Terima</span>
                          </td>
                          <td class="text-center">
                            <?= $value->tanggal_pengaduan ?>
                          </td>
                        </tr>
                     <?php } ?>
                     </table>
                  </div>
          </div>
        </div>
        <!-- /.card -->
      </div>
    </div>


      <?php foreach ($pengaduan as $key => $value) { ?>
      <!-- Cek Bukti Pembayaran -->

      <div class="modal fade" id="cek<?= $value->id_pengaduan ?>">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title"><?= $value->tanggal_pengaduan ?></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <table class="table">
                 <tr>
                    <th>Nama Pengadu</th>
                    <th>:</th>
                    <td><?= $value->nama_pengadu ?></td>
                 </tr>
                 <tr>
                    <th>Email Pengadu</th>
                    <th>:</th>
                    <td><?= $value->email_pengadu ?></td>
                 </tr>
                 <tr>
                    <th>Judul</th>
                    <th>:</th>
                    <td><?= $value->judul ?></td>
                 </tr>
                 <tr>
                    <th>Deskripsi</th>
                    <th>:</th>
                    <td><?= $value->deskripsi ?></td>
                 </tr>
              </table>
              <img class="img-fluid pad" src="<?= base_url('assets/foto/' . $value->foto) ?>">
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
      <?php } ?>

      <?php foreach ($pengaduan_diproses as $key => $value) { ?>
      <div class="modal fade" id="kirim<?= $value->id_pengaduan ?>">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title"><?= $value->tanggal_pengaduan ?></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <?php echo form_open('admin/pengaduan_dikirim/' . $value->id_pengaduan) ?>
              <table class="table">
                 <tr>
                    <th>Expedisi</th>
                    <th>:</th>
                    <td><?= $value->nama_pengadu ?></td>
                 </tr>
                 <tr>
                    <th>Paket</th>
                    <th>:</th>
                    <td><?= $value->email_pengadu ?></td>
                 </tr>
                 <tr>
                    <th>Ongkir</th>
                    <th>:</th>
                    <td><?= $value->judul ?></td>
                 </tr>
                 <tr>
                    <th>Ongkir</th>
                    <th>:</th>
                    <td><?= $value->deskripsi ?></td>
                 </tr>
                 <tr>
                    <th>Tanggapan Petugas</th>
                    <th>:</th>
                    <td>
                      <textarea name="respon" class="form-control" rows="3" placeholder="Deskripsi"></textarea>
                    </td>
                 </tr>
              </table>
              <img class="img-fluid pad" src="<?= base_url('assets/foto/' . $value->foto) ?>">
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
            <?php echo form_close(); ?>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
      <?php } ?>