<div class="msg" style="display:none;">
  <?php echo @$this->session->flashdata('msg'); ?>
</div>

<div class="box">
<div class="box-header">
  <?php if($userdata->level == 'admin') { ?>
  <div class="col-md-6" style="padding: 0;">
    <button class="form-control btn btn-primary" data-toggle="modal" data-target="#tambah-kegiatan">
      <i class="fa fa-tasks"></i> Tambah Data
    </button>
  </div>
  <?php } ?>
  
</div>

<div class="box-body">
  <table id="list-data" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Penugasan</th>
        <th>Tim</th>
        <th>Teknisi</th>
        <th>Tanggal</th>
        <th>Kegiatan</th>
        <th>Dokumentasi</th>
        <th>Catatan</th>
        <th>Status</th>
        <th style="text-align: center;">Aksi</th>
      </tr>
    </thead>
    <tbody id="data-kegiatan">
      <!-- Data akan dimuat via AJAX -->
    </tbody>
  </table>
</div>

<?php echo $modal_tambah_kegiatan; ?>

<div id="tempat-modal"></div>

<?php show_my_confirm('konfirmasiHapus', 'hapus-dataKegiatan', 'Hapus Data Ini?', 'Ya, Hapus Data Ini'); ?>
<?php

