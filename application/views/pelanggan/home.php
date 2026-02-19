<div class="msg" style="display:none;">
  <?php echo @$this->session->flashdata('msg'); ?>
</div>

<div class="box">
  <div class="box-header">

    <?php if($userdata->level == 'admin') { ?>
    <div class="col-md-6" style="padding: 0;">
        <button class="form-control btn btn-primary" data-toggle="modal" data-target="#tambah-pelanggan"><i class="glyphicon glyphicon-plus-sign"></i> Tambah Data</button>
    </div>
    <div class="col-md-3" style="display: none;">
        <a href="<?php echo base_url('Pelanggan/export'); ?>" class="form-control btn btn-default"><i class="glyphicon glyphicon glyphicon-floppy-save"></i> Export Data Excel</a>
    </div>
    <div class="col-md-3" style="display: none;">
        <button class="form-control btn btn-default" data-toggle="modal" data-target="#import-pelanggan"><i class="glyphicon glyphicon glyphicon-floppy-open"></i> Import Data Excel</button>
    </div>
     <?php } ?>

  </div>
  <!-- /.box-header -->
  <div class="box-body">
    <table id="list-data" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nama</th>
          <th>No Kontak</th>
          <th>Alamat</th>
          <th>Tanggal</th>
          <th>Deskripsi Pekerjaan</th>
           <?php if($userdata->level == 'admin') { ?>
          <th style="text-align: center;">Aksi</th>
          <?php } ?>
        </tr>
      </thead>
      <tbody id="data-pelanggan">
        
      </tbody>
    </table>
  </div>
</div>

<?php echo $modal_tambah_pelanggan; ?>

<div id="tempat-modal"></div>

<?php show_my_confirm('konfirmasiHapus', 'hapus-dataPelanggan', 'Hapus Data Ini?', 'Ya, Hapus Data Ini'); ?>
<?php
  $data['judul'] = 'Pelanggan';
  $data['url'] = 'Pelanggan/import';
  echo show_my_modal('modals/modal_import', 'import-pelanggan', $data);
?>