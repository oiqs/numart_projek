    <div class="col-md-12">
      <!-- general form elements disabled -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Form Edit Barang</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">

                <?php
                echo validation_errors('<div class="alert alert-warning alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fas fa-exclamation-triangle"></i>', '</h5></div>');
                if (isset($error_upload)) {
                  echo ('<div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fas fa-exclamation-triangle"></i>' . $error_upload . '</h5></div>');
                }

                echo form_open_multipart('barang/edit/' . $barang->id_barang) ?>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input name="nama_barang" class="form-control" placeholder="Nama Barang" value="<?= $barang->nama_barang ?>">
                </div>

                <div class="row">
                  <div class="col-sm-4">
                      <div class="form-group">
                        <label>Kategori</label>
                        <select name="id_kategori" class="form-control">
                          <option value="<?= $barang->id_kategori ?>"><?= $barang->nama_kategori ?></option>
                          <?php foreach ($kategori as $key => $value) { ?>
                            <option value="<?= $value->id_kategori ?>"><?= $value->nama_kategori ?></option>
                          <?php } ?>
                        </select>
                      </div>
                  </div>

                    <div class="col-sm-4">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Harga Barang</label>
                        <input name="harga_barang" class="form-control" placeholder="Harga Barang" value="<?= $barang->harga_barang ?>">
                      </div>
                    </div>

                <div class="col-sm-4">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Berat (Gr)</label>
                        <input type="number" name="berat" min="0" class="form-control" placeholder="Berat Dalam Satuan Gram" value="<?= $barang->berat ?>">
                      </div>
                    </div>

                <div class="col-sm-4">
                      <!-- text input -->
                      <div class="form-group">
                        <label>stok</label>
                        <input type="number" name="stok" min="0" class="form-control" placeholder="Stok" value="<?= $barang->stok ?>">
                      </div>
                </div>

                <div class="col-sm-8">
                    <label>Deskripsi Barang</label>
                    <textarea name="deskripsi_barang" class="form-control" rows="3" placeholder="Deskripsi Barang"><?= $barang->deskripsi_barang ?></textarea>
                  </div>

                </div>

                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Gambar Barang</label>
                        <input type="file" name="gambar_barang" class="form-control" id="preview_gambar">
                      </div>
                    </div>

                    <div class="col-sm-6">
                      <div class="form-group">
                        <img src="<?= base_url('assets/gambar/'.$barang->gambar_barang) ?>" style="padding-top: 33px;" id="gambar_load" width="450px">
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    <a href="<?= base_url('barang') ?>" class="btn btn-success btn-sm">Kembali</a>
                  </div>

                  <?php echo form_close() ?>
              </div>
            </div>
    </div>

    <script>
      function bacaGambar(input) {
        if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function(e) {
            $('#gambar_load').attr('src', e.target.result);
          }
          reader.readAsDataURL(input.files[0]);
        }
      }

      $("#preview_gambar").change(function() {
        bacaGambar(this);
      })
    </script>