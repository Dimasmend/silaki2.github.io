<!DOCTYPE html>
<html>
  <head>
    <title>Admin SI-LAKi | Dashboard</title>
    <!-- meta -->
    <?php echo @$_meta; ?>

    <!-- css -->
    <?php echo @$_css; ?>

    <!-- jQuery 2.2.3 -->
    <script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
  </head>

  <body class="hold-transition skin-yellow sidebar-mini">
    <div class="wrapper">
      <!-- header -->
      <?php echo @$_header; ?> <!-- nav -->

      <!-- sidebar -->
      <?php echo @$_sidebar; ?>
      

      <!-- content -->
      <?php echo @$_content; ?> <!-- headerContent --><!-- mainContent -->

      <!-- footer -->
      <?php echo @$_footer; ?>

      <div class="control-sidebar-bg"></div>
    </div>

    <!-- js -->
    <?php echo @$_js; ?>
    <!-- AdminLTE App JS WAJIB untuk sidebar -->
    <script src="<?php echo base_url(); ?>assets/dist/js/app.min.js"></script>

    <!-- Tambahan script agar sidebar bisa toggle/collapse -->
    <script>
      $(function () {
        $('.sidebar-toggle').on('click', function (e) {
          e.preventDefault();
          $('body').toggleClass('sidebar-collapse');
        });
      });
    </script>

  </body>
</html>
