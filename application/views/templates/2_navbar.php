<body>
		<!-- HEADER -->
		<header>
			<!-- TOP HEADER -->
			<div id="top-header">
				<div class="container">
					<ul class="header-links pull-left">
					</ul>
					<ul class="header-links pull-right">
						<li><a href="#"><i class="fa fa-user-o"></i> Akun Saya</a></li>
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
						<a href="<?= base_url('shop') ?>" class="logo">
								<img src="<?=base_url('assets/shop/')?>/img/NU.png" style=" width: 130px;" alt="">
							</a>
						</div>
					</div>
					<!-- /LOGO -->

					<!-- SEARCH BAR -->
					<div class="col-md-6">
						<div class="header-search">
							<form>
								<select class="input-select">
									<option value="0">Kategori</option>
									<option value="1">Elektronik</option>
									<option value="1">Pakaian</option>
									<option value="1">Makanan</option>
									<option value="1">Aksesoris</option>
								</select>
								<input class="input" placeholder="Cari Disini!">
								<button class="search-btn">Cari</button>
							</form>
						</div>
					</div>
					<!-- /SEARCH BAR -->

		<!-- ACCOUNT -->
		<div class="col-md-3 clearfix">
			<div class="header-ctn">
				<!-- Wishlist -->
			<div class="dropdown">
				<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
					<i class="fa fa-heart"></i>
					<span>Disukai</span>
					<div class="qty">2</div>
				</a>
				<div class="cart-dropdown">
						<div class="cart-list">
							<div class="product-widget">
								<div class="product-img">
									<img src="<?=base_url('assets/shop/')?>./img/shop01.jpg" alt="">
								</div>
								<div class="product-body">
									<h3 class="product-name"><a href="#">Keripik Kentang</a></h3>
									<h4 class="product-price"><span class="qty">1x</span>RP. 15.000,00</h4>
								</div>
								<button class="delete"><i class="fa fa-close"></i></button>
							</div>

							<div class="product-widget">
								<div class="product-img">
									<img src="<?=base_url('assets/shop/')?>./img/shop02.jpg" alt="">
								</div>
								<div class="product-body">
									<h3 class="product-name"><a href="#">Jam Tangan</a></h3>
									<h4 class="product-price"><span class="qty">2x</span>RP. 75.000,00</h4>
								</div>
								<button class="delete"><i class="fa fa-close"></i></button>
							</div>
						</div>
					</div>
			</div>
				<!-- /Wishlist -->

				<!-- Cart -->
				<div class="dropdown">
					<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
						<i class="fa fa-shopping-cart"></i>
						<span>Keranjang</span>
						<div class="qty">2</div>
					</a>
					<div class="cart-dropdown">
						<div class="cart-list">
							<div class="product-widget">
								<div class="product-img">
									<img src="<?=base_url('assets/shop/')?>./img/shop01.jpg" alt="">
								</div>
								<div class="product-body">
									<h3 class="product-name"><a href="#">Keripik Kentang</a></h3>
									<h4 class="product-price"><span class="qty">1x</span>RP. 15.000,00</h4>
								</div>
								<button class="delete"><i class="fa fa-close"></i></button>
							</div>

							<div class="product-widget">
								<div class="product-img">
									<img src="<?=base_url('assets/shop/')?>./img/shop02.jpg" alt="">
								</div>
								<div class="product-body">
									<h3 class="product-name"><a href="#">Jam Tangan</a></h3>
									<h4 class="product-price"><span class="qty">3x</span>RP. 75.000,00</h4>
								</div>
								<button class="delete"><i class="fa fa-close"></i></button>
							</div>
						</div>
						<div class="cart-summary">
							<small>2 Item(s) Dipilih</small>
							<h5>SUBTOTAL: RP. 90.000,00</h5>
						</div>
						<div class="cart-btns">
							<a href="#">View Cart</a>
							<a href="#">Checkout  <i class="fa fa-arrow-circle-right"></i></a>
						</div>
					</div>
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
						<li class="active"><a href="<?= base_url('shop') ?>">Home</a></li>
						<li><a href="<?= base_url('kategori') ?>">Hot Deals</a></li>
						<li><a href="<?= base_url('kategori') ?>">Pakaian</a></li>
						<li><a href="<?= base_url('kategori') ?>">Elektronik</a></li>
						<li><a href="<?= base_url('kategori') ?>">Makanan Ringan</a></li>
						<li><a href="<?= base_url('kategori') ?>">Accessories</a></li>
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->