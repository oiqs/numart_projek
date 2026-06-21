<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- Product main img -->
					<div class="col-md-5 col-md-push-2">
						<div id="product-main-img">
								<img src="<?= base_url('assets/shop/img/' . $barang->gambar_barang)?>" alt="">
						</div>
					</div>
					<!-- /Product main img -->

					<!-- Product thumb imgs -->
					<div class="col-md-2  col-md-pull-5">
						<div id="product-imgs">
							<div class="product-preview">
								<img src="<?= base_url('assets/shop/img/' . $barang->gambar_barang)?>" alt="">
							</div>
						</div>
					</div>
					<!-- /Product thumb imgs -->

					<!-- Product details -->
					<div class="col-md-5">
						<div class="product-details">
							<h2 class="product-name"><?= $barang->nama_barang ?></h2>
							<div>
								<h3 class="product-price">Rp. <?= number_format($barang->harga_barang) ?></h3>
								<!-- <span class="product-available">In Stock</span> -->
							</div>
							<p><?= $barang->deskripsi_barang ?></p>

							<?php 
				                echo form_open('belanja/add'); 
				                echo form_hidden('id', $barang->id_barang);
				                echo form_hidden('price', $barang->harga_barang);
				                echo form_hidden('name', $barang->nama_barang);
				                echo form_hidden('redirect_page', str_replace('index.php/', '', current_url())); 
				            ?>
							<div class="add-to-cart">
								<div class="qty-label">
									Qty
									<div class="input-number">
					                  <input type="number" name="qty" class="form-control" value="1" min="1">
					                </div>
								</div>
								<button class="add-to-cart-btn swalDefaultSuccess"><i class="fa fa-shopping-cart"></i> Tambahkan ke Keranjang</button>
							</div>

							<ul class="product-btns">
								
							</ul>

							
							<?php echo form_close(); ?>
						</div>
					</div>
					<!-- /Product details -->

					<!-- Product tab -->
					<div class="col-md-12">
						<div id="product-tab">
							<!-- product tab nav -->
							<ul class="tab-nav">
								<li class="active"><a data-toggle="tab" href="#tab1">Deskripsi</a></li>
							</ul>
							<!-- /product tab nav -->

							<!-- product tab content -->
							<div class="tab-content">
								<!-- tab1  -->
								<div id="tab1" class="tab-pane fade in active">
									<div class="row">
										<div class="col-md-12">
											<p><?= $barang->deskripsi_barang ?></p>
										</div>
									</div>
								</div>
								<!-- /tab1  -->
							</div>
							<!-- /product tab content  -->
						</div>
					</div>
					<!-- /product tab -->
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