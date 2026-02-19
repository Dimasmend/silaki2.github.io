<?php
// Cek apakah variabel $userdata tersedia dan dalam bentuk objek
$username = isset($userdata->username) ? $userdata->username : null;

if ($username !== 'admin') {
  // Display teknisi-specific dashboard
?>

<div class="row">
  <!-- Jumlah Pelanggan yang Ditangani -->
  <div class="col-lg-4 col-xs-12">
    <div class="small-box bg-green">
      <div class="inner">
        <h3><?= $jml_pelanggan ?? 0; ?></h3>
        <p>Pelanggan yang Ditangani</p>
      </div>
      <div class="icon">
        <i class="ion ion-ios-people"></i>
      </div>
      <a href="<?= base_url('Pelanggan'); ?>" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- Jumlah Tim yang Diikuti -->
  <div class="col-lg-4 col-xs-12">
    <div class="small-box bg-blue">
      <div class="inner">
        <h3><?= $jml_tim_teknisi ?? 0; ?></h3>
        <p>Tim yang Diikuti</p>
      </div>
      <div class="icon">
        <i class="ion ion-ios-contact"></i>
      </div>
      <a href="<?= base_url('Tim_Teknisi'); ?>" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- Jumlah Aktivitas -->
  <div class="col-lg-4 col-xs-12">
    <div class="small-box bg-yellow">
      <div class="inner">
        <h3><?= $jml_aktivitas ?? 0; ?></h3>
        <p>Aktivitas</p>
      </div>
      <div class="icon">
        <i class="fa fa-tasks"></i>
      </div>
      <a href="<?= base_url('Aktivitas'); ?>" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

</div>



<?php
} else {
  // Display admin dashboard
?>

<div class="row">
    <!-- Jumlah Pelanggan -->
  <div class="col-lg-3 col-xs-6">
    <div class="small-box bg-yellow">
      <div class="inner">
        <h3><?= $jml_pelanggan ?? 0; ?></h3>
        <p>Jumlah Pelanggan</p>
      </div>
      <div class="icon">
        <i class="ion ion-person-stalker"></i>
      </div>
      <a href="<?= base_url('Pelanggan'); ?>" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- Tim Teknisi -->
  <div class="col-lg-3 col-xs-6">
    <div class="small-box bg-purple">
      <div class="inner">
        <h3><?= $jml_tim_teknisi ?? 0; ?></h3>
        <p>Tim Teknisi</p>
      </div>
      <div class="icon">
        <i class="ion ion-ios-people"></i>
      </div>
      <a href="<?= base_url('Tim_Teknisi'); ?>" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- Jumlah Teknisi -->
  <div class="col-lg-3 col-xs-6">
    <div class="small-box bg-aqua">
      <div class="inner">
        <h3><?= $jml_teknisi ?? 0; ?></h3>
        <p>Jumlah Teknisi</p>
      </div>
      <div class="icon">
        <i class="ion ion-ios-contact"></i>
      </div>
      <a href="<?= base_url('Teknisi'); ?>" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  


  <!-- Jumlah Aktivitas -->
  <div class="col-lg-3 col-xs-6">
    <div class="small-box bg-green">
      <div class="inner">
        <h3><?= $jml_aktivitas ?? 0; ?></h3>
        <p>Jumlah Aktivitas</p>
      </div>
      <div class="icon">
        <i class="fa fa-tasks"></i>
      </div>
      <a href="<?= base_url('Aktivitas'); ?>" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>


</div>

<?php } ?>
