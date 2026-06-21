<!-- FOOTER -->
		<footer id="footer">
			<!-- top footer -->
			<div class="section">
				<!-- container -->
				<div class="container">
					<!-- row -->
						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Kategori</h3>
								<?php foreach ($kategori as $key => $value) { ?>
								<ul class="footer-links">
									<li><a href="<?= base_url('home/kategori/' . $value->id_kategori)?>"><?= $value->nama_kategori ?></a> <br><br></li>
								</ul>
								<?php } ?>

							</div>
						</div>

						<div class="clearfix visible-xs"></div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Informasi</h3>
								<ul class="footer-links">
									<li><a href="<?= base_url('pesanan_saya') ?>">Pesanan saya</a></li>
									<li><a href="<?= base_url('belanja') ?>">Lihat Keranjang</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /top footer -->

			<!-- bottom footer -->
			<div id="bottom-footer" class="section">
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-12 text-center">
							<span class="copyright">
								Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved by <a href="<?= base_url('home') ?>" class="web">NUmart</a>
							</span>
						</div>
					</div>
						<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /bottom footer -->
		</footer>
		<!-- /FOOTER -->

		<!-- jQuery Plugins -->
		<script>
		  window.setTimeout(function() {
		    $(".alert").fadeTo(500.0).slideUp(500, function() {
		      $(this).remove();
		    });
		  }, 1000)
		</script>
		<script src="<?=base_url('assets/shop/')?>js/jquery.min.js"></script>
		<script src="<?=base_url('assets/shop/')?>js/bootstrap.min.js"></script>
		<script src="<?=base_url('assets/shop/')?>js/slick.min.js"></script>
		<script src="<?=base_url('assets/shop/')?>js/nouislider.min.js"></script>
		<script src="<?=base_url('assets/shop/')?>js/jquery.zoom.min.js"></script>
		<script src="<?=base_url('assets/shop/')?>js/main.js"></script>

	</body>
</html>