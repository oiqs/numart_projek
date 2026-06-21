<!-- SECTION -->
    <div class="section">
      <!-- container -->
      <div class="container">
        <!-- row -->
        <div class="row">

          <div class="col-md-7">
            <!-- Billing Details -->
            <div class="billing-details">
              <div class="section-title">
                <h3 class="title">Check Out</h3>
              </div>
              <?php
              echo form_open('belanja/checkout');
              $no_order = date('Ymd') . strtoupper(random_string('alnum', 8));
               ?>                
              <div class="col-sm-6">
                      <div class="form-group">
                        <label>Provinsi</label>
                        <select name="provinsi" class="form-control"></select>
                      </div>
                    </div>

                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Kota/Kabupaten</label>
                        <select name="kota" class="form-control">
                        </select>
                      </div>
                    </div>

                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Expedisi</label>
                        <select name="expedisi" class="form-control">
                        </select>
                      </div>
                    </div>

                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Paket</label>
                        <select name="paket" class="form-control">
                        </select>
                      </div>
                    </div>

                    <div class="col-sm-8">
                      <div class="form-group">
                        <label>Alamat</label>
                        <input name="alamat" class="form-control" required>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="form-group">
                        <label>Kode Pos</label>
                        <input name="kode_pos" class="form-control" required>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Nama Penerima</label>
                        <input name="nama_penerima" class="form-control" required>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>No. Telepon Penerima</label>
                        <input name="hp_penerima" class="form-control" required>
                      </div>
                    </div>
            </div>
            <!-- /Billing Details -->
          </div>

          <!-- Order Details -->
          <div class="col-md-5 order-details">
            <div class="section-title text-center">
              <h3 class="title">Your Order</h3>
            </div>
            <div class="order-summary">
              <div class="order-col">
                <div><strong>Barang</strong></div>
                <div><strong>Total</strong></div>
              </div>
              <?php $i = 1; ?>

                  <?php
                   $tot_berat = 0;
                   foreach ($this->cart->contents() as $items) { 
                   $barang = $this->m_home->detail_barang($items['id']);
                   $berat = $items['qty'] * $barang->berat;
                   $tot_berat = $tot_berat + $berat;
                  ?>
              <div class="order-products">
                <div class="order-col">
                  <div><?php echo $items['qty']; ?>x <?php echo $items['name']; ?></div>
                  <div>Rp. <?php echo number_format($items['price'], 0); ?></div>
                </div>
              </div>
              <?php } ?>
              <div class="order-col">
                <div><strong>Berat</strong></div>
                <div><strong class="order-total"><?= $tot_berat ?> Gr.</strong></div>
              </div>
              <div class="order-col">
                <div><strong>Total</strong></div>
                <div><strong class="order-total">
                  <?php
                    if (empty($items)) {
                      echo "Rp. 0";
                    } else {
                      echo "Rp. " . number_format($items['subtotal'], 0);
                    }
                  ?>
                </strong></div>
              </div>
              <div class="order-col">
                <div><strong>Ongkir</strong></div>
                <div><strong class="order-total">Rp. <label id="ongkir"></label></strong></div>
              </div>
              <div class="order-col">
                <div><strong>Total Bayar</strong></div>
                <div><strong class="order-total">Rp. <label id="total_bayar"></label></strong></div>
              </div>

              <!-- Simpan Transaksi -->
              <input name="no_order" value="<?= $no_order ?>" hidden>
              <input name="estimasi" hidden>
              <input name="ongkir" hidden>
              <input name="berat" value="<?= $tot_berat ?> " hidden><br>
              <input name="grand_total" value="<?= $this->cart->total() ?>" hidden>
              <input name="total_bayar" hidden>
              <!-- End Simpan Transaksi -->
              <!-- Simpan Rinci Transaksi -->
              <?php
              $i = 1;
              foreach ($this->cart->contents() as $items) {
                 echo form_hidden('qty' . $i++, $items['qty']);
               } 
               ?>
              <!-- End Simpan Rinci Transaksi -->
            </div>
            <div class="input-checkbox">
            </div>
            <button type="submit" class="primary-btn order-submit">Check Out</button>
          </div>
          <!-- /Order Details -->
        </div>
        <!-- /row -->
      </div>
      <!-- /container -->
      <?php echo form_close() ?>
    </div>
    <!-- /SECTION -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    $.ajax({
        type: "POST",
        url: "<?= base_url('rajaongkir/provinsi') ?>",
        success: function(hasil_provinsi){
            $("select[name=provinsi]").html(hasil_provinsi);
        },
        error:function(xhr){
            console.log(xhr.responseText);
        }
    });

    $("select[name=provinsi]").change(function(){

      var id_provinsi_terpilih = $("option:selected", this).attr("data-id");

      $.ajax({
          type: "POST",
          url: "<?= base_url('rajaongkir/kota') ?>",
          data:{
              id_provinsi:id_provinsi_terpilih
          },
          success:function(hasil_kota){
              $("select[name=kota]").html(hasil_kota);
              $("select[name=expedisi]").html("");
              $("select[name=paket]").html("");
          }
      });

    });

    $("select[name=kota]").change(function(){

        $.ajax({
            type: "POST",
            url: "<?= base_url('rajaongkir/expedisi') ?>",
            success: function(hasil_expedisi){
                $("select[name=expedisi]").html(hasil_expedisi);
            },
            error:function(xhr){
                console.log(xhr.responseText);
            }
        });

    });

    $("select[name=expedisi]").change(function(){

        var expedisi_terpilih = $("select[name=expedisi]").val();
        var id_kota_tujuan = $("select[name=kota] option:selected").attr("data-id");
        var total_berat = <?= $tot_berat ?>;

        $.ajax({
            type: "POST",
            url: "<?= base_url('rajaongkir/paket') ?>",
            data: {
                expedisi: expedisi_terpilih,
                id_kota: id_kota_tujuan,
                berat: total_berat
            },
            success: function(hasil_paket){
                $("select[name=paket]").html(hasil_paket);
            },
            error:function(xhr){
                console.log(xhr.responseText);
            }
        });

    });

    $("select[name=paket]").change(function(){

        var dataongkir = $("option:selected", this).attr("ongkir");
        var estimasi   = $("option:selected", this).attr("estimasi");

        var ongkir = parseInt(dataongkir);
        var total_bayar = ongkir + parseInt(<?= $this->cart->total() ?>);

        $("#ongkir").html(ongkir.toLocaleString('id-ID'));
        $("#total_bayar").html(total_bayar.toLocaleString('id-ID'));

        $("input[name=estimasi]").val(estimasi);
        $("input[name=ongkir]").val(ongkir);
        $("input[name=total_bayar]").val(total_bayar);

    });

});
</script>