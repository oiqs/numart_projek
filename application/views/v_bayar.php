<div class="row">
   <div class="col-sm-6" style="padding-left: 57px">
      <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title" style="padding-left: 20px; padding-top: 20px;">No Rekening Toko</h3>
              </div>
              <div class="card-body" style="padding-left: 20px;">
               <p>Silahkan Transfer Uang Ke No Rekening Di Bawah Ini Sebesar : <h2 class="text-primary">Rp. <?= number_format($pesanan->total_bayar, 0) ?>.-</h2></p><br>
               <table class="table">
                 <tr class="text-center">
                   <th>Bank</th>
                   <th>No Rekening</th>
                   
                 </tr>
                 <?php foreach ($rekening as $key => $value) { ?>
                    <tr>
                      <td><?= $value->nama_bank ?></td>
                      <td><?= $value->no_rek ?></td>
                      
                    </tr>
                 <?php } ?>
               </table> 
              </div>
      </div>
    </div>
    <div class="col-sm-6">
      <div class="card card-primary">
              <div class="card-header" style="padding-top: 20px;">
                <h3 class="card-title">Upload Bukti Pembayaran</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <?php
              echo form_open_multipart('pesanan_saya/bayar/' . $pesanan->id_transaksi); 
               ?>
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Atas Nama</label>
                    <input name="atas_nama" class="form-control" id="exampleInputEmail1" placeholder="Atas Nama" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Nama Bank</label>
                    <input name="nama_bank" class="form-control" placeholder="Nama Bank" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">No Rekening</label>
                    <input name="no_rek" class="form-control" placeholder="No Rekening" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputFile">Bukti Bayar</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" name="bukti_bayar" class="form-control" required>
                      </div>
                      
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer" style="padding-bottom: 20px;">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <a href="<?= base_url('pesanan_saya') ?>" class="btn btn-success">Kembali</a>
                </div>

                <?php
                  echo form_close(); 
                ?>
            </div>
    </div> 
</div>