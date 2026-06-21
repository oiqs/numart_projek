<!DOCTYPE html>
<!-- beautify ignore:start -->
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="<?= base_url("assets/template_admin/") ?>assets/" data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>

    <title>Daftar</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url("assets/shop/") ?>img/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="180x180" href="<?= base_url("assets/shop/") ?>img/favicon-32x32.png">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="<?= base_url("assets/template_admin/") ?>assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url("assets/template_admin/") ?>assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?= base_url("assets/template_admin/") ?>assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?= base_url("assets/template_admin/") ?>assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?= base_url("assets/template_admin/") ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->
    <link rel="manifest" href="/site.webmanifest">

    <!-- Page -->
    <link rel="stylesheet" href="<?= base_url("assets/template_admin/") ?>assets/vendor/css/pages/page-auth.css" />
    <!-- Helpers -->
    <script src="<?= base_url("assets/template_admin/") ?>assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?= base_url("assets/template_admin/") ?>assets/js/config.js"></script>
  </head>

  <body>
    <!-- Content -->

    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="<?= base_url('home') ?>" class="app-brand-link gap-2">
                    <img src="<?= base_url('assets/') ?>shop/img/NU.png" style="width: 150px; padding-right: 10px;">
                  <span class="app-brand-text demo text-body fw-bolder"></span>
                </a>
              </div>
               <?php 

                echo validation_errors('<div class="alert alert-warning" role="alert">', '</div>');

                if ($this->session->flashdata('error')) {
                  echo '<div class="alert alert-danger" role="alert">';
                  echo $this->session->flashdata('error');
                  echo '</div>';
                }

                if ($this->session->flashdata('pesan')) {
                  echo '<div class="alert alert-success" role="alert">';
                  echo $this->session->flashdata('pesan');
                  echo '</div>';
                } ?>
              <!-- /Logo -->
              <h4 class="mb-2">Welcome to NU mart</h4>
              <p class="mb-4">Silahkan Daftar Terlebih Dahulu!</p>

              <?php echo form_open('pelanggan/register') ?>
                <div class="mb-3">
                  <label class="form-label">Nama Lengkap</label>
                  <input type="text" name="nama_pelanggan" value="<?= set_value('nama_pelanggan') ?>" class="form-control" placeholder="Nama Lengkap" autofocus/>
                </div>
                <div class="mb-3">
                  <label class="form-label">E-mail</label>
                  <input type="email" name="email" value="<?= set_value('email') ?>" class="form-control" placeholder="E-mail" autofocus/>
                </div>
                <div class="mb-3 form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" name="password">Password</label>
                  </div>
                  <div class="input-group input-group-merge">
                    <input type="password" value="<?= set_value('password') ?>" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password"/>
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>
                <div class="mb-3 form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" name="password">Ulangi Password</label>
                  </div>
                  <div class="input-group input-group-merge">
                    <input type="password" value="<?= set_value('ulangi_password') ?>" id="password" class="form-control" name="ulangi_password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="ulangi_password"/>
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>
                <div class="mb-3">
                  <button class="btn btn-primary d-grid w-100" type="submit">Register</button>
                </div>
              <?php echo form_close() ?>

              <p class="text-center">
                <span>Sudah Punya Akun?</span>
                <a href="<?= base_url('pelanggan/login') ?>">
                  <span>Login</span>
                </a>
              </p>
            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:assets/vendor/js/core.js -->
    <script>
      window.setTimeout(function() {
        $(".alert").fadeTo(500.0).slideUp(500, function() {
          $(this).remove();
        });
      }, 1000)
    </script>
    <script src="<?= base_url("assets/template_admin/") ?>assets/vendor/libs/jquery/jquery.js"></script>
    <script src="<?= base_url("assets/template_admin/") ?>assets/vendor/libs/popper/popper.js"></script>
    <script src="<?= base_url("assets/template_admin/") ?>assets/vendor/js/bootstrap.js"></script>
    <script src="<?= base_url("assets/template_admin/") ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="<?= base_url("assets/template_admin/") ?>assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="<?= base_url("assets/template_admin/") ?>assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
