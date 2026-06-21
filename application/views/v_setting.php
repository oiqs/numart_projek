<div class="col-md-12">
    <!-- general form elements disabled -->
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Setting Website</h3>
          </div>
              <!-- /.card-header -->
            <div class="card-body">

            <?php 

            echo validation_errors('<div class="alert alert-warning alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fas fa-exclamation-triangle"></i>', '</h5></div>');

            if ($this->session->flashdata('pesan')) {
                   echo '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fas fa-check"></i>';
                   echo $this->session->flashdata('pesan');
                   echo '</h5></div>'; 
                 }



            echo form_open('admin/setting'); ?>

              <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Provinsi</label>
                        <select name="provinsi" class="form-control"></select>
                      </div>
                    </div>

                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Kota</label>
                        <select name="lokasi" class="form-control">
                          <option value="<?= $setting->lokasi ?>">
                            <?= $setting->lokasi ?>
                          </option>
                        </select>
                        </div>
                    </div>

                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Nama Toko</label>
                        <input type="text" name="nama_toko" class="form-control" value="<?= $setting->nama_toko ?>" required >
                      </div>
                    </div>

                     <div class="col-sm-6">
                      <div class="form-group">
                        <label>No Telpon</label>
                        <input type="text" name="no_telpon" class="form-control" value="<?= $setting->no_telpon ?>" required>
                      </div>
                    </div>
                </div>

                  <div class="form-group">
                        <label>Alamat Toko</label>
                        <input type="text" name="alamat" class="form-control" value="<?= $setting->alamat ?>" required>
                  </div>
                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    <a href="<?= base_url('admin') ?>" class="btn btn-success btn-sm">Kembali</a>
                  </div>
                  

            <?php echo form_close(); ?>
      </div>
    </div>
</div>


<script>
$(document).ready(function(){

    $.ajax({
        type: "POST",
        url: "<?= base_url('rajaongkir/provinsi')?>",
        success: function(res){
            $("select[name=provinsi]").html(res);
        }
    });

    $("select[name=provinsi]").change(function(){

        var id_provinsi = $("option:selected", this).attr("id_provinsi");

        $.ajax({
            type: "POST",
            url: "<?= base_url('rajaongkir/kota')?>",
            data: {id_provinsi:id_provinsi},
            success: function(res){
                $("select[name=lokasi]").html(res);
            }
        });

    });

});
</script>