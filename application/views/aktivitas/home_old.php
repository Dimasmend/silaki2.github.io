<div class="msg" style="display:none;">
  <?php echo @$this->session->flashdata('msg'); ?>
</div>

<?php if (strtolower($userdata->level) !== 'admin'): ?>
<div class="box-header">
  <div class="col-md-6" style="padding: 0;">
    <button class="form-control btn btn-primary" data-toggle="modal" data-target="#tambah-aktivitas">
      <i class="fa fa-tasks"></i> Tambah Data
    </button>
  </div>
  <div class="col-md-3">
    <a href="<?php echo base_url('aktivitas/export'); ?>" class="form-control btn btn-default">
      <i class="fa fa-file-excel-o"></i> Export Data Excel
    </a>
  </div>
  <div class="col-md-3">
    <button class="form-control btn btn-default" data-toggle="modal" data-target="#import-aktivitas">
      <i class="fa fa-file-import"></i> Import Data Excel
    </button>
  </div>
</div>
<?php endif; ?>

<?php if (strtolower($userdata->level) === 'admin'): ?>
  <a href="<?= base_url('Aktivitas/laporan_admin'); ?>" class="btn btn-success">
      <i class="fa fa-file-alt"></i> Laporan Admin
  </a>
<?php else: ?>
  <a href="<?= base_url('Aktivitas/laporan'); ?>" class="btn btn-success" target="_blank">
      <i class="fa fa-file-alt"></i> Laporan Aktivitas
  </a>
<?php endif; ?>

<?php if (strtolower($userdata->level) !== 'admin'): ?>
<div class="box-body">
  <table id="list-data" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Teknisi</th>
        <th>Bidang</th>
        <th>Tugas</th>
        <th>Nama Pelanggan</th>
        <th>Kontak Pelanggan</th>
        <th>Alamat Pengerjaan</th>
        <th>Tanggal Pengerjaan</th>
        <th>Tim Teknisi</th>
        <th>Deskripsi</th>
        <th style="text-align: center;">Aksi</th>
      </tr>
    </thead>
    <tbody id="data-aktivitas">
      <!-- Data akan dimuat via AJAX -->
    </tbody>
  </table>
</div>
<?php endif; ?>

<!-- Cek apakah variabel modal tersedia sebelum ditampilkan -->
<?php if (isset($modal_tambah_aktivitas) && strtolower($userdata->level) !== 'admin') echo $modal_tambah_aktivitas; ?>

<!-- Modal untuk edit, detail, dll -->
<div id="tempat-modal"></div>

<?php
  show_my_confirm('konfirmasiHapus', 'hapus-dataAktivitas', 'Hapus Data Ini?', 'Ya, Hapus Data Ini');

  $data['judul'] = 'Aktivitas';
  $data['url'] = 'Instalasi/import';
  if (strtolower($userdata->level) !== 'admin') {
    echo show_my_modal('modals/modal_import', 'import-aktivitas', $data);
  }
?>
