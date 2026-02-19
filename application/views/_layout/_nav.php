<nav class="navbar navbar-static-top" role="navigation" style="background-color: #00c0ef;">
  <!-- Sidebar toggle button-->
  <a href="<?php echo base_url(); ?>assets/#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
    <span class="sr-only">Toggle navigation</span>
  </a>

  <!-- Nama Aplikasi -->
  <span class="navbar-text" style="color: white; font-size: 18px; padding-left: 5px; line-height: 15px;">
    PT. AYUB PRI TOWER KREASI - Sistem Informasi Laporan Aktivitas Kerja Individu (SI-LAKI) 
  </span>
  
  <!-- Navbar Right Menu -->
  <div class="navbar-custom-menu">
    <ul class="nav navbar-nav">
      <!-- User Account Menu -->
      <li class="dropdown user user-menu">
        <!-- Menu Toggle Button -->
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
          <!-- The user image in the navbar-->
          <img src="<?= base_url('assets/img/' . (!empty($userdata->foto) ? $userdata->foto : 'default.png')) ?>" class="user-image" alt="User Image">
          <!-- hidden-xs hides the username on small devices so only the image appears. -->
          <span class="hidden-xs"><?= !empty($userdata->nama) ? $userdata->nama : 'User' ?></span>
         
        </a>
        <ul class="dropdown-menu">
          <!-- The user image in the menu -->
          <li class="user-header" style="background-color: #00add7;">
            <img src="<?= base_url('assets/img/' . (!empty($userdata->foto) ? $userdata->foto : 'default.png')) ?>" class="img-circle" alt="User Image">

            <p>
              <?= !empty($userdata->nama) ? $userdata->nama : 'User' ?> - SIMLAK
              <small>Member dari. 20<?= date('y') ?></small>
            </p>
          </li>
          <!-- Menu Footer-->
          <li class="user-footer">
            <div class="pull-left">
              <a href="<?= base_url('Profile'); ?>" class="btn btn-default btn-flat">Profile</a>
            </div>
            <div class="pull-right">
              <a href="<?= base_url('Auth/logout'); ?>" class="btn btn-default btn-flat">Logout</a>
            </div>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
