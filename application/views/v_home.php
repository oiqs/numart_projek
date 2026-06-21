<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->

		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
		<!-- section title -->
		<div class="col-md-12">
			<div class="section-title">
				<h3 class="title">Produk</h3>
			</div>
		</div>
		<!-- /section title -->

		<!-- Products tab & slick -->
		<div id="slick-nav-1" class="products-slick-nav"></div>
		<div class="col-md-12">
			<div class="row">
				<div class="products-tabs">
				<!-- tab -->
				<div id="tab1" class="tab-pane active">
					<div class="products-slick" data-nav="#slick-nav-1">
						<?php  foreach ($barang as $key => $value) { ?>
						<!-- product -->
						<div class="product">
							<?php
				              echo form_open('belanja/add');
				              echo form_hidden('id', $value->id_barang);
				              echo form_hidden('qty', 1);
				              echo form_hidden('price', $value->harga_barang);
				              echo form_hidden('name', $value->nama_barang);
				              echo form_hidden('redirect_page', str_replace('index.php/', '', current_url())); 
				            ?>
							<div class="product-img">
								<img src="<?= base_url('assets/shop/img/' . $value->gambar_barang) ?>" alt="">
								<div class="product-label">
								</div>
							</div>
							<div class="product-body">
								<p class="product-category"><?= $value->nama_kategori ?></p>
								<h3 class="product-name"><a href="#"><?= $value->nama_barang?></a></h3>
								<h4 class="product-price">RP. <?= number_format($value->harga_barang) ?> <del class="product-old-price"></del></h4>
								<div class="product-rating">
								</div>
								<div class="product-btns">
									<a class="quick-view" href="<?= base_url('home/detail_barang/' . $value->id_barang) ?>"><i class="fa fa-eye"  href="<?= base_url('home/detail_barang') ?>"></i><span class="tooltipp">Lihat</span></a>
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
				</div>
				<!-- /tab -->
				</div>
			</div>
		</div>
		<!-- Products tab & slick -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->

		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
		<!-- section title -->
		<!-- <div class="col-md-12">
			<div class="section-title">
				<h3 class="title">Produk</h3>
			</div>
		</div> -->
		<!-- /section title -->

		<!-- Products tab & slick -->
		<div id="slick-nav-1" class="products-slick-nav"></div>
		<div class="col-md-12">
			<div class="row">
				<div class="products-tabs">
				<!-- tab -->
				<div id="tab2" class="tab-pane fade in active">
					<div class="products-slick" data-nav="#slick-nav-2">
						<?php  foreach ($barang as $key => $value) { ?>
						<!-- product -->
						<div class="product">
							<?php
				              echo form_open('belanja/add');
				              echo form_hidden('id', $value->id_barang);
				              echo form_hidden('qty', 1);
				              echo form_hidden('price', $value->harga_barang);
				              echo form_hidden('name', $value->nama_barang);
				              echo form_hidden('redirect_page', str_replace('index.php/', '', current_url())); 
				            ?>
							<div class="product-img">
								<img src="<?= base_url('assets/shop/img/' . $value->gambar_barang) ?>" alt="">
								<div class="product-label">
								</div>
							</div>
							<div class="product-body">
								<p class="product-category"><?= $value->nama_kategori ?></p>
								<h3 class="product-name"><a href="#"><?= $value->nama_barang?></a></h3>
								<h4 class="product-price">RP. <?= number_format($value->harga_barang) ?> <del class="product-old-price"></del></h4>
								<div class="product-rating">
								</div>
								<div class="product-btns">
									<a class="quick-view" href="<?= base_url('home/detail_barang/' . $value->id_barang) ?>"><i class="fa fa-eye"  href="<?= base_url('home/detail_barang') ?>"></i><span class="tooltipp">Lihat</span></a>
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
				</div>
				<!-- /tab -->
				</div>
			</div>
		</div>
		<!-- Products tab & slick -->
				</div>
				<!-- /row -->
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

		

		

		