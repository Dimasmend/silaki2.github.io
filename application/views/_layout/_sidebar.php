<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">

    <!-- Sidebar user panel (optional) -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo base_url(); ?>assets/img/<?php echo $userdata->foto; ?>" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p><?php echo $userdata->nama; ?></p>
        
        <!-- Status -->
        <a href="<?php echo base_url(); ?>assets/#"><i class="fa fa-circle text-success"></i> Online</a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <ul class="sidebar-menu">

      <li class="header">Menu</li>
      <!-- Optionally, you can add icons to the links -->

      <?php if($userdata->level == 'karyawan' OR $userdata->level == 'admin') { ?>
        <li <?php if ($page == 'home') {echo 'class="active"';} ?>>
          <a href="<?php echo base_url('Home'); ?>">
            <i class="fa fa-home"></i>
            <span>Beranda</span>
          </a>
        </li>

      <li <?php if ($page == 'pelanggan') {echo 'class="active"';} ?>>
        <a href="<?php echo base_url('Pelanggan'); ?>">
          <i class="fa fa-book"></i>
          <span>Pelanggan</span>
        </a>
      </li>

      <li <?php if ($page == 'tim_teknisi') {echo 'class="active"';} ?>>
        <a href="<?php echo base_url('Tim_Teknisi'); ?>">
          <i class="fa fa-user-plus"></i>
          <span>Tim Teknisi</span>
        </a>
      </li>


        <?php } ?>

      <?php if($userdata->username == 'admin') { ?>
    

      <li <?php if ($page == 'teknisi') {echo 'class="active"';} ?>>
        <a href="<?php echo base_url('Teknisi'); ?>">
          <i class="fa fa-male"></i>
          <span>Teknisi</span>
        </a>
      </li>


       <li <?php if ($page == 'timpelanggan') {echo 'class="active"';} ?>>
        <a href="<?php echo base_url('Timpelanggan'); ?>">
            <i class="fa fa-briefcase"></i>
          <span>Penugasan</span>
        </a>
      </li>

      <li <?php if ($page == 'data_user' || $page == 'detail_data_user') {echo 'class="active"';} ?>>
        <a href="<?php echo base_url('Home/list_user'); ?>">
          <i class="fa fa-user"></i>
          <span>Data User</span>
        </a>
      </li>

      

      <?php } ?>

      <?php if($userdata->level == 'karyawan' OR $userdata->level == 'admin') { ?>
      <li <?php if ($page == 'aktivitas') {echo 'class="active"';} ?>>
        <a href="<?php echo base_url('Aktivitas'); ?>">
          <i class="fa fa-tasks"></i>
          <span>Aktivitas</span>
        </a>
      </li>
      <?php } ?>
       
      <!-- Laporan Rekapitulasi untuk admin -->
      <li <?php if ($page == 'laporan') echo 'class="active"'; ?>>
        <a href="<?php echo base_url('Aktivitas/laporan'); ?>">
          <i class="fa fa-file"></i>
          <span>Laporan</span>
        </a>
      </li>

      <!-- Logout menu untuk semua user -->
      <li <?php if ($page == 'logout') {echo 'class="active"';} ?>>
        <a href="<?php echo base_url('Auth/logout'); ?>">
          <i class="fa fa-sign-out"></i>
          <span>Logout</span>
        </a>
      </li>

    </ul>
    <!-- /.sidebar-menu -->
  </section>
  <!-- /.sidebar -->
</aside>
