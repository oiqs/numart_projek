<!-- SECTION -->
    <div class="section">
      <!-- container -->
      <div class="container">
        <!-- Products tab & slick -->
    <div class="col-md-12">
      <div class="row">
        <div class="products-tabs">
        <!-- tab -->
        <div id="tab1" class="tab-pane active">
            <?php if (!empty($barang)): ?>
          <div class="products-slick" data-nav="#slick-nav-1">
            <?php  foreach ($barang as $item) { ?>     
            <!-- product -->
            <div class="product">
              <?php
                echo form_open('belanja/add');
                echo form_hidden('id', $item->id_barang);
                echo form_hidden('qty', 1);
                echo form_hidden('price', $item->harga_barang);
                echo form_hidden('name', $item->nama_barang);
                echo form_hidden('redirect_page', str_replace('index.php/', '', current_url())); 
              ?>
              <div class="product-img">
                <img src="<?= base_url('assets/shop/img/' . $item->gambar_barang) ?>" alt="">
                <div class="product-label">
                  <span class="sale">-30%</span>
                  <span class="new">NEW</span>
                </div>
              </div>
              <div class="product-body">
                <p class="product-category"><?= $item->nama_kategori ?></p>
                <h3 class="product-name"><a href="#"><?= $item->nama_barang?></a></h3>
                <h4 class="product-price">RP. <?= number_format($item->harga_barang) ?> <del class="product-old-price"></del></h4>
                <div class="product-rating">
                </div>
                <div class="product-btns">
                  <a class="quick-view" href="<?= base_url('home/detail_barang/' . $item->id_barang) ?>"><i class="fa fa-eye"  href="<?= base_url('home/detail_barang') ?>"></i><span class="tooltipp">Lihat</span></a>
                </div>
                <div class="add-to-cart">
                  <button type="submit" class="add-to-cart-btn swalDefaultSuccess"><i class="fa fa-shopping-cart"></i> add to cart</button>
                </div>
              </div>
              <?php echo form_close() ?>
            </div>
            <!-- /product -->
            <?php } ?>
          </div>
      <?php endif; ?>
          <div id="slick-nav-1" class="products-slick-nav"></div>
        </div>
        <!-- /tab -->
        </div>
      </div>
    </div>
    <!-- Products tab & slick -->
      </div>
      <!-- /container -->
    </div>
    <!-- /SECTION -->

<script src="<?= base_url('assets/shop/') ?>plugins/sweetalert2/sweetalert2.min.js"></script> 
<script type="text/javascript"> 
   $(function() {
    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });

    $('.swalDefaultSuccess').click(function() {
      Toast.fire({
        icon: 'success',
        title: 'Barang Berhasil Ditambahkan ke Keranjang !!!'
      })
    });
  });
</script>    