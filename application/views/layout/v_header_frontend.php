<body>
		<!-- HEADER -->
		<header>
			<!-- TOP HEADER -->
			<div id="top-header">
				<div class="container">
					<ul class="header-links pull-left">
						<li style="padding-right: 10px;"><a href="<?= base_url('pesanan_saya') ?>"><i class="fa fa-shopping-cart"></i> Pesanan Saya</a></li>
					</ul>
					<ul class="header-links pull-left">
						<li style="padding-right: 10px;"><a href="<?= base_url('pengaduan_saya') ?>"><i class="fa fa-comments"></i> Pengaduan Saya</a></li>
					</ul>
					<?php if ($this->session->userdata('email') == "") { ?>
					<ul class="header-links pull-right" style="padding-left: 10px">
						<li><a href="<?= base_url('pelanggan/login') ?>"><i class="fa fa-user-o"></i> Akun Saya</a></li>
					</ul>
					 <?php } else { ?>
					<ul class="header-links pull-right" style="padding-left: 10px">
						<li><a href="<?= base_url('pelanggan/logout') ?>"><i class="fa fa-user-o"></i> <?= $this->session->userdata('nama_pelanggan') ?></a></li>
					</ul>
					<?php } ?>
					<ul class="header-links pull-right">
						<li><a href="<?= base_url('pengaduan/komplain') ?>"><i class="fa fa-comments"></i> Pengaduan</a></li>
					</ul>
				</div>
			</div>
			<!-- /TOP HEADER -->

		<!-- MAIN HEADER -->
		<div id="header">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- LOGO -->
					<div class="col-md-3">
						<div class="header-logo">
						<a href="<?= base_url('home') ?>" class="logo">
								<img src="<?=base_url('assets/shop/')?>/img/NU.png" style=" width: 130px;" alt="">
							</a>
						</div>
					</div>
					<!-- /LOGO -->

					<!-- SEARCH BAR -->
					<div class="col-md-6">
						<div class="header-search">
							<form action="<?= site_url('home/search') ?>" method="post">
								<input class="input" type="text" name="keyword" placeholder="Cari Disini!">
								<button class="search-btn"><i class="fa fa-search"></i></button>
							</form>
						</div>
					</div>
					<!-- /SEARCH BAR -->

		<!-- ACCOUNT -->
		<div class="col-md-3 clearfix">
			<div class="header-ctn">

				<!-- Cart -->
				<div class="dropdown">
					<?php 
					        $keranjang = $this->cart->contents();
					        $jml_item = 0;
					        foreach ($keranjang as $key => $value) {
					          $jml_item = $jml_item + $value['qty'];
					        }
					?>
					<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
						<i class="fa fa-shopping-cart"></i>
						<div class="qty"><?= $jml_item ?></div>
					</a>
					<?php if (empty($keranjang)) { ?>
		            <div class="cart-dropdown">
						<p class="text-center">Keranjang Belanja Kosong</p>
					</div>
		            <?php } else { 
		            foreach ($keranjang as $key => $value) { 
		                $barang = $this->m_home->detail_barang($value['id'])
		            ?>
					<div class="cart-dropdown">
						<div class="cart-list">
							<div class="product-widget">
								<div class="product-img">
									<img src="<?= base_url('assets/shop/img/' . $barang->gambar_barang) ?>" alt="">
								</div>
								<div class="product-body">
									<h3 class="product-name"><a href="#"><?= $value['name']; ?></a></h3>
									<h4 class="product-price"><span class="qty"><?= $value['qty'] ?> x </span>RP. Rp. <?= number_format($value['price'], 0) ?></h4>
								</div>
							</div>
						</div>
						<div class="cart-summary">
							<small><?= $value['qty'] ?> Item(s) Dipilih</small>
							<h5>SUBTOTAL: Rp. <?= $this->cart->format_number($value['subtotal']); ?></h5>
						</div>
						<div class="cart-btns">
							<a href="<?= base_url('belanja') ?>">View Cart</a>
							<a href="<?= base_url('belanja/checkout') ?>">Checkout  <i class="fa fa-arrow-circle-right"></i></a>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
				</div>

				<div class="dropdown">
					<?php 
					        $keranjang = $this->cart->contents();
					        $jml_item = 0;
					        foreach ($keranjang as $key => $value) {
					          $jml_item = $jml_item + $value['qty'];
					        }
					?>
					<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
						<i class="w-px-40 h-auto rounded-circle"></i>
						<div class="qty"><?= $jml_item ?></div>
					</a>
					<?php if (empty($keranjang)) { ?>
		            <div class="cart-dropdown">
						<p class="text-center">Keranjang Belanja Kosong</p>
					</div>
		            <?php } else { 
		            foreach ($keranjang as $key => $value) { 
		                $barang = $this->m_home->detail_barang($value['id'])
		            ?>
					<div class="cart-dropdown">
						<div class="cart-list">
							<div class="product-widget">
								<div class="product-img">
									<img src="<?= base_url('assets/shop/img/' . $barang->gambar_barang) ?>" alt="">
								</div>
								<div class="product-body">
									<h3 class="product-name"><a href="#"><?= $value['name']; ?></a></h3>
									<h4 class="product-price"><span class="qty"><?= $value['qty'] ?> x </span>RP. Rp. <?= number_format($value['price'], 0) ?></h4>
								</div>
							</div>
						</div>
						<div class="cart-summary">
							<small><?= $value['qty'] ?> Item(s) Dipilih</small>
							<h5>SUBTOTAL: Rp. <?= $this->cart->format_number($value['subtotal']); ?></h5>
						</div>
						<div class="cart-btns">
							<a href="<?= base_url('belanja') ?>">View Cart</a>
							<a href="<?= base_url('belanja/checkout') ?>">Checkout  <i class="fa fa-arrow-circle-right"></i></a>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
				</div>
				<!-- /Cart -->

				<!-- Menu Toogle -->
				<div class="menu-toggle">
					<a href="#">
						<i class="fa fa-bars"></i>
						<span>Menu</span>
					</a>
				</div>
				<!-- /Menu Toogle -->
			</div>
		</div>
		<!-- /ACCOUNT -->
					</div>
					<!-- row -->
				</div>
				<!-- container -->
			</div>
			<!-- /MAIN HEADER -->
		</header>
		<!-- /HEADER -->

		<!-- NAVIGATION -->
		<nav id="navigation">
			<!-- container -->
			<div class="container">
				<!-- responsive-nav -->
				<div id="responsive-nav">
					<!-- NAV -->
					<ul class="main-nav nav navbar-nav">
						<li <?php if ($this->uri->segment(1) == 'home') { echo 'active'; } ?>>
							<a href="<?= base_url('home') ?>">Home</a></li>
					<?php foreach ($kategori as $key => $value) { ?>
                		<li><a href="<?= base_url('home/kategori/' . $value->id_kategori)?>" class="dropdown-item"> <?= $value->nama_kategori ?> </a></li>
              		<?php } ?>
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->